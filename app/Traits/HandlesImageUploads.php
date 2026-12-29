<?php

namespace App\Traits;

use App\Services\System\ImageWatermarkService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait HandlesImageUploads
{
    protected function handleImageUpload(
        Request $request,
        string $fileKey = 'image_file',
        string $urlKey = 'image_url',
        ?string $fallback = null,
        string $folder = 'uploads',
        int $maxSizeBytes = 5242880,
        bool $watermark = false
    ): ?string {
        $folder = trim($folder, '/');
        $rawFile = $request->file($fileKey);

        if ($rawFile !== null) {
            if (! $rawFile->isValid()) {
                Log::warning("HandlesImageUploads::handleImageUpload - File [{$fileKey}] tidak valid menurut PHP upload", [
                    'error_code' => $rawFile->getError(),
                    'error_message' => $rawFile->getErrorMessage(),
                    'upload_max_filesize' => ini_get('upload_max_filesize'),
                    'post_max_size' => ini_get('post_max_size'),
                ]);

                throw ValidationException::withMessages([
                    $fileKey => ['File gambar gagal diunggah: '.$rawFile->getErrorMessage()],
                ]);
            }
        }

        if ($request->hasFile($fileKey)) {
            $file = $request->file($fileKey);

            if ($file->isValid()) {
                if ($file->getSize() > $maxSizeBytes) {
                    throw ValidationException::withMessages([
                        $fileKey => ['Ukuran file gambar terlalu besar (maksimal '.round($maxSizeBytes / 1024 / 1024).'MB).'],
                    ]);
                }

                $extension = strtolower($file->getClientOriginalExtension());
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                if ($extension === 'svg') {
                    throw ValidationException::withMessages([
                        $fileKey => ['File format SVG tidak diizinkan demi alasan keamanan. Gunakan format JPG, PNG, atau WebP.'],
                    ]);
                }

                if (! in_array($extension, $allowedExtensions, true)) {
                    throw ValidationException::withMessages([
                        $fileKey => ['Format gambar tidak valid. Gunakan format JPG, JPEG, PNG, WEBP, atau GIF.'],
                    ]);
                }

                $mimeType = $file->getMimeType();
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                if (! in_array($mimeType, $allowedMimes, true)) {
                    throw ValidationException::withMessages([
                        $fileKey => ['Tipe file yang diunggah bukan file gambar yang sah.'],
                    ]);
                }

                try {
                    $webpPath = $this->encodeToWebp($file, $folder, $watermark);
                    if ($webpPath !== null) {
                        return $webpPath;
                    }
                } catch (\Throwable $e) {
                    Log::error("HandlesImageUploads::handleImageUpload - Exception saat encodeToWebp pada key [{$fileKey}]", [
                        'message' => $e->getMessage(),
                    ]);
                }

                try {
                    $filename = time().'_'.Str::random(16).'.'.$extension;
                    $relativePath = $folder.'/'.$filename;
                    $stored = Storage::disk('public')->putFileAs($folder, $file, $filename);
                    $exists = Storage::disk('public')->exists($relativePath);

                    if (! $stored || ! $exists) {
                        throw ValidationException::withMessages([
                            $fileKey => ['Gagal menyimpan file gambar ke storage server.'],
                        ]);
                    }

                    if ($watermark) {
                        $wmOk = ImageWatermarkService::applyToFile(Storage::disk('public')->path($relativePath)); if (! $wmOk) { Log::warning('Watermark fallback failed', ['path' => Storage::disk('public')->path($relativePath)]); }
                    }

                    return '/storage/'.$relativePath;
                } catch (\Throwable $e) {
                    if ($e instanceof ValidationException) {
                        throw $e;
                    }

                    throw ValidationException::withMessages([
                        $fileKey => ['Terjadi kesalahan saat memproses penyimpanan gambar: '.$e->getMessage()],
                    ]);
                }
            }
        }

        $url = trim((string) $request->input($urlKey, ''));
        if ($url !== '') {
            if (str_contains($url, '..') || str_contains($url, "\0")) {
                return $fallback;
            }

            if (
                str_starts_with($url, '/uploads/')
                || str_starts_with($url, 'uploads/')
                || str_starts_with($url, '/storage/')
                || str_starts_with($url, 'storage/')
                || str_starts_with($url, '/images/')
                || str_starts_with($url, 'images/')
            ) {
                return str_starts_with($url, '/') ? $url : '/'.$url;
            }

            $valid = $this->validateExternalHttpUrl($url);
            if ($valid !== null) {
                return $valid;
            }

            Log::warning('HandlesImageUploads::handleImageUpload - Input URL tidak valid, memakai fallback', ['input' => $url]);

            return $fallback;
        }

        return $fallback;
    }

    /**
     * @return array<int, string>
     */
    protected function handleMultipleImageUploads(
        Request $request,
        string $fileKey = 'gallery_files',
        string $folder = 'uploads',
        int $maxSizeBytes = 5242880,
        int $maxFiles = 10,
        bool $watermark = false
    ): array {
        $folder = trim($folder, '/');

        if (! $request->hasFile($fileKey)) {
            return [];
        }

        $files = $request->file($fileKey);
        if (! is_array($files)) {
            $files = [$files];
        }

        $files = array_slice($files, 0, $maxFiles);
        $stored = [];

        foreach ($files as $index => $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }

            $extension = strtolower($file->getClientOriginalExtension());
            $videoExtensions = ['mp4', 'webm', 'mov', 'm4v', 'ogv', 'ogg', 'avi', 'mkv', '3gp', 'wmv', 'flv'];
            $isVideo = in_array($extension, $videoExtensions, true);
            $effectiveMaxBytes = $isVideo ? 67108864 : $maxSizeBytes; // 64MB video, 5MB gambar

            if ($file->getSize() > $effectiveMaxBytes) {
                $label = $isVideo ? 'video' : 'gambar';
                throw ValidationException::withMessages([
                    $fileKey => ["Salah satu file {$label} galeri berukuran terlalu besar (maksimal ".round($effectiveMaxBytes / 1024 / 1024).'MB).'],
                ]);
            }

            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm', 'mov', 'm4v', 'ogv', 'ogg', 'avi', 'mkv', '3gp', 'wmv', 'flv'];
            if ($extension === 'svg' || ! in_array($extension, $allowedExtensions, true)) {
                throw ValidationException::withMessages([
                    $fileKey => ['Format file galeri tidak valid. Gunakan gambar (JPG, PNG, WEBP, GIF) atau video.'],
                ]);
            }

            $mimeType = $file->getMimeType();
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'video/mp4', 'video/webm'];
            if (! in_array($mimeType, $allowedMimes, true)) {
                throw ValidationException::withMessages([
                    $fileKey => ['Salah satu file yang diunggah bukan file gambar/video yang sah.'],
                ]);
            }

            if ($isVideo) {
                try {
                    $filename = time().'_'.Str::random(16).'.'.$extension;
                    $relativePath = $folder.'/'.$filename;
                    $storedVideo = Storage::disk('public')->putFileAs($folder, $file, $filename);
                    $storedPath = ($storedVideo && Storage::disk('public')->exists($relativePath))
                        ? '/storage/'.$relativePath
                        : null;
                    if ($storedPath === null) {
                        throw ValidationException::withMessages([
                            $fileKey => ['Video galeri gagal disimpan ke server. Periksa izin folder storage/app/public.'],
                        ]);
                    }
                    $stored[] = $storedPath;
                } catch (ValidationException $e) {
                    throw $e;
                } catch (\Throwable $e) {
                    Log::error("HandlesImageUploads::handleMultipleImageUploads - Upload video galeri index [{$index}] gagal", [
                        'message' => $e->getMessage(),
                    ]);
                    throw ValidationException::withMessages([
                        $fileKey => ['Gagal menyimpan video galeri: '.$e->getMessage()],
                    ]);
                }

                continue;
            }

            try {
                $storedPath = $this->encodeToWebp($file, $folder, $watermark);
            } catch (\Throwable $e) {
                Log::error("HandlesImageUploads::handleMultipleImageUploads - Exception galeri index [{$index}]", [
                    'message' => $e->getMessage(),
                ]);
                $storedPath = null;
            }

            if ($storedPath === null) {
                try {
                    $filename = time().'_'.Str::random(16).'.'.$extension;
                    $relativePath = $folder.'/'.$filename;
                    $storedFallback = Storage::disk('public')->putFileAs($folder, $file, $filename);
                    $exists = Storage::disk('public')->exists($relativePath);

                    if ($storedFallback && $exists) {
                        if ($watermark) {
                            $wmOk = ImageWatermarkService::applyToFile(Storage::disk('public')->path($relativePath)); if (! $wmOk) { Log::warning('Watermark fallback failed', ['path' => Storage::disk('public')->path($relativePath)]); }
                        }
                        $storedPath = '/storage/'.$relativePath;
                    }
                } catch (\Throwable $e) {
                    Log::error("HandlesImageUploads::handleMultipleImageUploads - Fallback galeri index [{$index}] gagal", [
                        'message' => $e->getMessage(),
                    ]);
                }
            }

            if ($storedPath !== null) {
                $stored[] = $storedPath;
            }
        }

        return $stored;
    }

    protected function handlePdfUpload(
        Request $request,
        string $fileKey = 'datasheet_file',
        string $urlKey = 'datasheet_url',
        ?string $current = null,
        string $folder = 'datasheets',
        int $maxSizeBytes = 10485760
    ): ?string {
        $rawFile = $request->file($fileKey);
        if ($rawFile !== null && ! $rawFile->isValid()) {
            throw ValidationException::withMessages([
                $fileKey => ['File PDF gagal diunggah: '.$rawFile->getErrorMessage()],
            ]);
        }

        if ($request->hasFile($fileKey)) {
            $file = $request->file($fileKey);
            if ($file && $file->isValid()) {
                if ($file->getSize() > $maxSizeBytes) {
                    throw ValidationException::withMessages([
                        $fileKey => ['Ukuran file PDF terlalu besar (maksimal '.round($maxSizeBytes / 1024 / 1024).'MB).'],
                    ]);
                }

                $extension = strtolower($file->getClientOriginalExtension());
                if ($extension !== 'pdf' || $file->getMimeType() !== 'application/pdf') {
                    throw ValidationException::withMessages([
                        $fileKey => ['Format dokumen harus berupa file PDF.'],
                    ]);
                }

                try {
                    $prefix = trim($folder, '/') === 'msds' ? 'msds_' : 'datasheet_';
                    $filename = $prefix.time().'_'.Str::random(12).'.pdf';
                    $relativePath = trim($folder, '/').'/'.$filename;
                    $stored = Storage::disk('public')->putFileAs(trim($folder, '/'), $file, $filename);
                    $exists = Storage::disk('public')->exists($relativePath);

                    if (! $stored || ! $exists) {
                        throw ValidationException::withMessages([
                            $fileKey => ['Gagal menyimpan file PDF ke storage server.'],
                        ]);
                    }

                    return '/storage/'.$relativePath;
                } catch (\Throwable $e) {
                    if ($e instanceof ValidationException) {
                        throw $e;
                    }

                    throw ValidationException::withMessages([
                        $fileKey => ['Terjadi kesalahan saat memproses penyimpanan PDF: '.$e->getMessage()],
                    ]);
                }
            }
        }

        $urlInput = trim((string) $request->input($urlKey, ''));

        if ($urlInput !== '') {
            if (str_contains($urlInput, '..') || str_contains($urlInput, "\0")) {
                return $current;
            }

            if (
                str_starts_with($urlInput, '/storage/')
                || str_starts_with($urlInput, 'storage/')
            ) {
                return str_starts_with($urlInput, '/') ? $urlInput : '/'.$urlInput;
            }

            $valid = $this->validateExternalHttpUrl($urlInput);
            if ($valid !== null) {
                return $valid;
            }

            Log::warning('HandlesImageUploads::handlePdfUpload - Input URL PDF tidak valid, memakai current', ['input' => $urlInput]);

            return $current;
        }

        return $current;
    }

    private function validateExternalHttpUrl(string $url): ?string
    {
        $sanitized = filter_var($url, FILTER_SANITIZE_URL);
        $valid = filter_var($sanitized, FILTER_VALIDATE_URL);
        if (! $valid || ! in_array(strtolower((string) parse_url($valid, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower((string) parse_url($valid, PHP_URL_HOST));
        $trimmedHost = trim($host, '[]');

        if (
            $host === '' ||
            $host === 'localhost' ||
            $host === '0.0.0.0' ||
            $trimmedHost === '::1' ||
            str_ends_with($host, '.local') ||
            str_ends_with($host, '.internal') ||
            (filter_var($trimmedHost, FILTER_VALIDATE_IP) !== false && filter_var($trimmedHost, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false)
        ) {
            Log::warning('HandlesImageUploads - Host URL eksternal ditolak oleh SSRF Guard', ['host' => $host]);

            return null;
        }

        return $valid;
    }

    private function encodeToWebp(UploadedFile $file, string $folder, bool $watermark = false): ?string
    {
        try {
            if (! function_exists('imagewebp') || ! function_exists('imagecreatefromstring')) {
                return null;
            }

            $realPath = $file->getRealPath();
            if (! $realPath || ! file_exists($realPath)) {
                return null;
            }

            $imgInfo = @getimagesize($realPath);
            if ($imgInfo === false || $imgInfo[0] > 6000 || $imgInfo[1] > 6000) {
                return null;
            }

            $rawContent = file_get_contents($realPath);
            if ($rawContent === false || $rawContent === '') {
                return null;
            }

            $img = @imagecreatefromstring($rawContent);
            if ($img === false) {
                return null;
            }

            $width = imagesx($img);
            $height = imagesy($img);

            if ($width > 1920) {
                $newWidth = 1920;
                $newHeight = (int) round(($height / $width) * 1920);
                $resized = imagecreatetruecolor($newWidth, $newHeight);

                imagealphablending($resized, false);
                imagesavealpha($resized, true);

                imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                unset($img);
                $img = $resized;
            }

            if ($watermark) {
                ImageWatermarkService::apply($img);
            }

            $webpFilename = time().'_'.Str::random(16).'.webp';
            $relativePath = $folder.'/'.$webpFilename;

            if (! imageistruecolor($img)) {
                imagepalettetotruecolor($img);
            }

            imagealphablending($img, false);
            imagesavealpha($img, true);

            ob_start();
            $encodeOk = imagewebp($img, null, 82);
            $binary = ob_get_clean();
            unset($img);

            if (! $encodeOk || $binary === false || $binary === '') {
                return null;
            }

            $stored = Storage::disk('public')->put($relativePath, $binary);
            $exists = Storage::disk('public')->exists($relativePath);

            if (! $stored || ! $exists) {
                return null;
            }

            return '/storage/'.$relativePath;
        } catch (\Throwable $e) {
            Log::error('HandlesImageUploads::encodeToWebp - Exception tak terduga saat encoding WebP', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    protected function handleMediaUpload(
        Request $request,
        string $fileKey,
        string $urlKey,
        ?string $fallback = null,
        string $folder = 'uploads',
        int $maxVideoSizeBytes = 52428800,
        int $maxImageSizeBytes = 5242880
    ): ?string {
        $folder = trim($folder, '/');
        $rawFile = $request->file($fileKey);

        if ($rawFile !== null) {
            if (! $rawFile->isValid()) {
                throw ValidationException::withMessages([
                    $fileKey => ['File media gagal diunggah: '.$rawFile->getErrorMessage()],
                ]);
            }

            $ext = strtolower($rawFile->getClientOriginalExtension());
            $videoExts = ['mp4', 'mov', 'webm', 'ogg', 'ogv', 'm4v'];
            $videoMimes = ['video/mp4', 'video/quicktime', 'video/webm', 'video/ogg', 'video/x-m4v'];

            if (in_array($ext, $videoExts, true)) {
                if ($rawFile->getSize() > $maxVideoSizeBytes) {
                    throw ValidationException::withMessages([
                        $fileKey => ['Ukuran file video terlalu besar (maksimal '.round($maxVideoSizeBytes / 1024 / 1024).'MB).'],
                    ]);
                }

                $mime = strtolower((string) $rawFile->getMimeType());
                if ($mime !== '' && ! in_array($mime, $videoMimes, true) && ! str_starts_with($mime, 'video/')) {
                    throw ValidationException::withMessages([
                        $fileKey => ['Tipe file yang diunggah bukan format video yang valid.'],
                    ]);
                }

                $filename = time().'_'.Str::random(16).'.'.$ext;
                $relativePath = $folder.'/'.$filename;
                $stored = Storage::disk('public')->putFileAs($folder, $rawFile, $filename);
                if (! $stored || ! Storage::disk('public')->exists($relativePath)) {
                    throw ValidationException::withMessages([
                        $fileKey => ['Gagal menyimpan file video ke storage server.'],
                    ]);
                }

                return '/storage/'.$relativePath;
            }
        }

        return $this->handleImageUpload($request, $fileKey, $urlKey, $fallback, $folder, $maxImageSizeBytes, false);
    }
}
