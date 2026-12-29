<?php

namespace App\Services\Analytics;

use App\Services\Content\HomepageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class Ga4DataClient
{
    private string $credentialsPath;

    private ?string $propertyId;

    public function __construct()
    {
        $this->credentialsPath = (string) config(
            'services.google_analytics.credentials_path',
            storage_path('app/analytics/service-account.json')
        );
        $this->propertyId = config('services.google_analytics.property_id')
            ? (string) config('services.google_analytics.property_id')
            : null;
    }

    public function isServiceAccountReady(): bool
    {
        return file_exists($this->credentialsPath) && is_readable($this->credentialsPath);
    }

    public function getServiceAccountEmail(): ?string
    {
        if (! $this->isServiceAccountReady()) {
            return null;
        }

        $raw = @file_get_contents($this->credentialsPath);
        if (! $raw) {
            return null;
        }

        $data = json_decode($raw, true);

        return is_array($data) ? ($data['client_email'] ?? null) : null;
    }

    /**
     * @return array<string, mixed>
     */
    public function saveCredentialsFile(UploadedFile $file): array
    {
        if (! $file->isValid()) {
            return ['success' => false, 'message' => 'File tidak valid atau rusak saat diunggah.'];
        }

        $raw = file_get_contents($file->getRealPath());
        if (! $raw) {
            return ['success' => false, 'message' => 'Gagal membaca isi file yang diunggah.'];
        }

        $data = json_decode($raw, true);
        if (! is_array($data) || empty($data['client_email']) || empty($data['private_key'])) {
            return [
                'success' => false,
                'message' => 'Format file JSON tidak valid. Pastikan file ini adalah kunci kredensial Service Account Google Cloud asli yang berisi client_email dan private_key.',
            ];
        }

        $dir = dirname($this->credentialsPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0750, true);
        }

        if (file_put_contents($this->credentialsPath, $raw) === false) {
            return ['success' => false, 'message' => 'Gagal menyimpan file ke direktori storage/app/analytics. Periksa permission server.'];
        }

        @chmod($this->credentialsPath, 0600);

        Cache::forget('ga4_service_access_token');

        return [
            'success' => true,
            'client_email' => $data['client_email'],
            'project_id' => $data['project_id'] ?? null,
        ];
    }

    public function getPropertyId(): ?string
    {
        if (! empty($this->propertyId)) {
            return $this->propertyId;
        }

        try {
            $homepageData = app(HomepageService::class)->getHomepageData();
            if (! empty($homepageData['ga4_property_id'])) {
                return (string) $homepageData['ga4_property_id'];
            }
        } catch (\Throwable) {
            // Ignored during early bootstrap or test mocks
        }

        $fallback = config('services.google_analytics.property_id');

        return $fallback ? (string) $fallback : null;
    }

    public function isConfigured(): bool
    {
        return $this->isServiceAccountReady() && ! empty($this->getPropertyId());
    }

    /**
     * Get OAuth2 Access Token using Google Service Account JWT (RS256).
     * Cached for 50 minutes only when a valid token is retrieved.
     */
    public function getAccessToken(): ?string
    {
        if (! $this->isServiceAccountReady()) {
            return null;
        }

        $cached = Cache::get('ga4_service_access_token');
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $raw = @file_get_contents($this->credentialsPath);
        if (! $raw) {
            return null;
        }

        $creds = json_decode($raw, true);
        if (! is_array($creds) || empty($creds['client_email']) || empty($creds['private_key'])) {
            return null;
        }

        $now = time();
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        $payload = [
            'iss' => $creds['client_email'],
            'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now,
        ];

        $base64UrlHeader = rtrim(strtr(base64_encode((string) json_encode($header)), '+/', '-_'), '=');
        $base64UrlPayload = rtrim(strtr(base64_encode((string) json_encode($payload)), '+/', '-_'), '=');
        $dataToSign = $base64UrlHeader.'.'.$base64UrlPayload;

        $privateKey = openssl_pkey_get_private($creds['private_key']);
        if (! $privateKey) {
            Log::warning('GA4 Service Account: Private key invalid.');

            return null;
        }

        $signature = '';
        if (! openssl_sign($dataToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            Log::warning('GA4 Service Account: Failed to sign JWT assertion.');

            return null;
        }

        $jwt = $dataToSign.'.'.rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false || $httpCode !== 200) {
            Log::warning('GA4 Service Account: Token exchange failed ('.$httpCode.'): '.$response);

            return null;
        }

        $tokenData = json_decode((string) $response, true);
        $token = $tokenData['access_token'] ?? null;

        if (is_string($token) && $token !== '') {
            Cache::put('ga4_service_access_token', $token, 3000);

            return $token;
        }

        return null;
    }

    /**
     * Run a Google Analytics Data API v1beta report.
     *
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    public function runReport(array $body): array
    {
        $propertyId = $this->getPropertyId();
        if (! $propertyId) {
            return ['status' => 'missing_property_id', 'rows' => []];
        }

        $token = $this->getAccessToken();
        if (! $token) {
            return ['status' => 'auth_failed', 'rows' => []];
        }

        $cleanPropId = preg_replace('/[^0-9]/', '', $propertyId);
        $url = "https://analyticsdata.googleapis.com/v1beta/properties/{$cleanPropId}:runReport";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer '.$token,
            'Content-Type: application/json',
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false || $httpCode !== 200) {
            Log::warning("GA4 Report query failed ({$httpCode}): ".$response);
            $err = json_decode((string) $response, true);

            return [
                'status' => 'error',
                'http_code' => $httpCode,
                'message' => $err['error']['message'] ?? 'Gagal mengambil data dari Google Analytics API',
                'rows' => [],
            ];
        }

        $data = json_decode((string) $response, true);

        return [
            'status' => 'success',
            'data' => $data,
            'rows' => $data['rows'] ?? [],
            'rowCount' => $data['rowCount'] ?? 0,
        ];
    }

    /**
     * Run multiple Google Analytics Data API v1beta reports in a single HTTP request.
     *
     * @param  array<int, array<string, mixed>>  $requests
     * @return array<string, mixed>
     */
    public function batchRunReports(array $requests): array
    {
        $propertyId = $this->getPropertyId();
        if (! $propertyId) {
            return ['status' => 'missing_property_id', 'reports' => []];
        }

        $token = $this->getAccessToken();
        if (! $token) {
            return ['status' => 'auth_failed', 'reports' => []];
        }

        $cleanPropId = preg_replace('/[^0-9]/', '', $propertyId);
        $url = "https://analyticsdata.googleapis.com/v1beta/properties/{$cleanPropId}:batchRunReports";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer '.$token,
            'Content-Type: application/json',
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['requests' => $requests]));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false || $httpCode !== 200) {
            Log::warning("GA4 BatchReport query failed ({$httpCode}): ".$response);
            $err = json_decode((string) $response, true);

            return [
                'status' => 'error',
                'http_code' => $httpCode,
                'message' => $err['error']['message'] ?? 'Gagal mengambil data dari Google Analytics API',
                'reports' => [],
            ];
        }

        $data = json_decode((string) $response, true);

        return [
            'status' => 'success',
            'reports' => $data['reports'] ?? [],
        ];
    }
}