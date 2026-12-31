<?php

namespace App\Services\Analytics;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;

class GoogleAnalyticsService
{
    private Ga4DataClient $client;

    public function __construct(?Ga4DataClient $client = null)
    {
        $this->client = $client ?? new Ga4DataClient;
    }

    public function isServiceAccountReady(): bool
    {
        return $this->client->isServiceAccountReady();
    }

    public function getServiceAccountEmail(): ?string
    {
        return $this->client->getServiceAccountEmail();
    }

    /**
     * @return array<string, mixed>
     */
    public function saveCredentialsFile(UploadedFile $file): array
    {
        return $this->client->saveCredentialsFile($file);
    }

    public function getPropertyId(): ?string
    {
        return $this->client->getPropertyId();
    }

    public function isConfigured(): bool
    {
        return $this->client->isConfigured();
    }

    public function getAccessToken(): ?string
    {
        return $this->client->getAccessToken();
    }

    /**
     * @param  array<string, mixed>  $body
     * @return array<string, mixed>
     */
    public function runReport(array $body): array
    {
        return $this->client->runReport($body);
    }

    /**
     * @param  array<int, array<string, mixed>>  $requests
     * @return array<string, mixed>
     */
    public function batchRunReports(array $requests): array
    {
        return $this->client->batchRunReports($requests);
    }

    /**
     * Get aggregated overview dashboard data (cached for 20 minutes).
     *
     * @return array<string, mixed>
     */
    public function getDashboardSummary(bool $forceRefresh = false, int $days = 30): array
    {
        if (! $this->isServiceAccountReady()) {
            return [
                'status' => 'unconfigured',
                'message' => 'File kredensial Service Account belum terpasang di storage/app/analytics/service-account.json',
                'regions' => [],
                'top_pages' => [],
                'top_products' => [],
                'sources' => [],
                'devices' => [],
                'trends' => [],
                'total_users' => 0,
                'total_views' => 0,
            ];
        }

        if (! $this->getPropertyId()) {
            return [
                'status' => 'needs_property_id',
                'message' => 'GA4 Property ID belum dikonfigurasi. Masukkan GA4 Property ID di Pengaturan Web atau .env.',
                'regions' => [],
                'top_pages' => [],
                'top_products' => [],
                'sources' => [],
                'devices' => [],
                'trends' => [],
                'total_users' => 0,
                'total_views' => 0,
            ];
        }

        $days = in_array($days, [7, 30, 90], true) ? $days : 30;
        $cacheKey = 'ga4_admin_summary_'.$this->getPropertyId().'_'.$days;
        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        if (! $forceRefresh) {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && ($cached['status'] ?? '') === 'success') {
                return $cached;
            }
        }

        $result = (function () use ($days) {
            // Fetch all 5 GA4 reports in a single batchRunReports HTTP call
            $batch = $this->batchRunReports([
                [
                    'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
                    'dimensions' => [['name' => 'region']],
                    'metrics' => [
                        ['name' => 'activeUsers'],
                        ['name' => 'screenPageViews'],
                    ],
                    'orderBys' => [
                        ['metric' => ['metricName' => 'activeUsers'], 'desc' => true],
                    ],
                    'limit' => 12,
                ],
                [
                    'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
                    'dimensions' => [['name' => 'pagePath']],
                    'metrics' => [
                        ['name' => 'screenPageViews'],
                        ['name' => 'activeUsers'],
                    ],
                    'orderBys' => [
                        ['metric' => ['metricName' => 'screenPageViews'], 'desc' => true],
                    ],
                    'limit' => 15,
                ],
                [
                    'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
                    'dimensions' => [['name' => 'sessionSourceMedium']],
                    'metrics' => [
                        ['name' => 'activeUsers'],
                        ['name' => 'sessions'],
                    ],
                    'orderBys' => [
                        ['metric' => ['metricName' => 'activeUsers'], 'desc' => true],
                    ],
                    'limit' => 10,
                ],
                [
                    'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
                    'dimensions' => [['name' => 'deviceCategory']],
                    'metrics' => [
                        ['name' => 'activeUsers'],
                        ['name' => 'screenPageViews'],
                    ],
                    'orderBys' => [
                        ['metric' => ['metricName' => 'activeUsers'], 'desc' => true],
                    ],
                    'limit' => 5,
                ],
                [
                    'dateRanges' => [['startDate' => "{$days}daysAgo", 'endDate' => 'today']],
                    'dimensions' => [['name' => 'date']],
                    'metrics' => [
                        ['name' => 'activeUsers'],
                        ['name' => 'screenPageViews'],
                    ],
                    'orderBys' => [
                        ['dimension' => ['dimensionName' => 'date'], 'desc' => false],
                    ],
                    'limit' => 100,
                ],
            ]);

            if (($batch['status'] ?? '') !== 'success') {
                return [
                    'status' => 'error',
                    'message' => $batch['message'] ?? 'Gagal mengambil data dari Google Analytics Data API (Status: '.($batch['status'] ?? 'unknown').')',
                    'regions' => [],
                    'top_pages' => [],
                    'top_products' => [],
                    'sources' => [],
                    'devices' => [],
                    'trends' => [],
                    'total_users' => 0,
                    'total_views' => 0,
                ];
            }

            $reports = $batch['reports'] ?? [];
            $regionsReport = $reports[0] ?? [];
            $pagesReport = $reports[1] ?? [];
            $sourcesReport = $reports[2] ?? [];
            $devicesReport = $reports[3] ?? [];
            $trendReport = $reports[4] ?? [];

            // Process Regions (merge duplicate names such as '' and '(not set)')
            $regionsMap = [];
            $totalUsers = 0;
            foreach ($regionsReport['rows'] ?? [] as $row) {
                $regionName = trim((string) ($row['dimensionValues'][0]['value'] ?? ''));
                if ($regionName === '' || $regionName === '(not set)') {
                    $regionName = 'Lainnya / Tidak Terdeteksi';
                }
                $users = (int) ($row['metricValues'][0]['value'] ?? 0);
                $views = (int) ($row['metricValues'][1]['value'] ?? 0);
                $totalUsers += $users;
                if (! isset($regionsMap[$regionName])) {
                    $regionsMap[$regionName] = [
                        'name' => $regionName,
                        'users' => 0,
                        'views' => 0,
                    ];
                }
                $regionsMap[$regionName]['users'] += $users;
                $regionsMap[$regionName]['views'] += $views;
            }
            $regions = array_values($regionsMap);
            usort($regions, fn ($a, $b) => $b['users'] <=> $a['users']);
            $maxUsers = max(1, ...array_map(fn ($r) => $r['users'], $regions ?: [['users' => 1]]));

            // Process Pages & Separate Products
            $topPages = [];
            $topProducts = [];
            $totalViews = 0;
            foreach ($pagesReport['rows'] ?? [] as $row) {
                $path = $row['dimensionValues'][0]['value'] ?? '/';
                $views = (int) ($row['metricValues'][0]['value'] ?? 0);
                $users = (int) ($row['metricValues'][1]['value'] ?? 0);
                $totalViews += $views;

                // Determine if it's a specific product detail page
                $isProduct = str_starts_with($path, '/produk/') && strlen($path) > 8;

                // Format friendly title
                $label = $path;
                if ($path === '/') {
                    $label = 'Beranda (Homepage)';
                } elseif ($isProduct) {
                    $slug = substr($path, 8);
                    $label = ucwords(str_replace('-', ' ', $slug));
                } elseif ($path === '/produk') {
                    $label = 'Katalog Semua Produk';
                } elseif (str_starts_with($path, '/informasi/')) {
                    $slug = substr($path, 11);
                    $label = 'Artikel: '.ucwords(str_replace('-', ' ', $slug));
                } elseif (str_starts_with($path, '/artikel/')) {
                    $slug = substr($path, 9);
                    $label = 'Artikel: '.ucwords(str_replace('-', ' ', $slug));
                } elseif ($path === '/layanan') {
                    $label = 'Layanan & Kalibrasi';
                } elseif ($path === '/profil') {
                    $label = 'Profil Perusahaan';
                } elseif ($path === '/kontak') {
                    $label = 'Kontak Kami';
                } elseif ($path === '/cart') {
                    $label = 'Keranjang RFQ';
                } elseif (str_starts_with($path, '/sektor')) {
                    $label = 'Sektor Industri';
                }

                $item = [
                    'path' => $path,
                    'label' => $label,
                    'is_product' => $isProduct,
                    'views' => $views,
                    'users' => $users,
                ];

                if ($isProduct) {
                    $topProducts[] = $item;
                } else {
                    $topPages[] = $item;
                }
            }

            // Process Traffic Sources
            $sources = [];
            foreach ($sourcesReport['rows'] ?? [] as $row) {
                $rawSource = trim((string) ($row['dimensionValues'][0]['value'] ?? ''));
                if ($rawSource === '' || $rawSource === '(not set)') {
                    $rawSource = 'Direct / Tidak Terlacak';
                }
                $users = (int) ($row['metricValues'][0]['value'] ?? 0);
                $sessions = (int) ($row['metricValues'][1]['value'] ?? 0);

                // Format friendly source label
                $friendlyName = $rawSource;
                if ($rawSource === '(direct) / (none)') {
                    $friendlyName = 'Direct (URL Langsung / Bookmark)';
                } elseif (str_contains(strtolower($rawSource), 'google / organic')) {
                    $friendlyName = 'Google Search (Organik)';
                } elseif (str_contains(strtolower($rawSource), 'bing / organic')) {
                    $friendlyName = 'Bing Search (Organik)';
                } elseif (str_contains(strtolower($rawSource), 'whatsapp')) {
                    $friendlyName = 'WhatsApp Chat / Proposal';
                }

                $sources[] = [
                    'source' => $rawSource,
                    'label' => $friendlyName,
                    'users' => $users,
                    'sessions' => $sessions,
                ];
            }

            // Process Device Categories
            $devices = [];
            foreach ($devicesReport['rows'] ?? [] as $row) {
                $category = strtolower(trim((string) ($row['dimensionValues'][0]['value'] ?? 'desktop')));
                $users = (int) ($row['metricValues'][0]['value'] ?? 0);
                $views = (int) ($row['metricValues'][1]['value'] ?? 0);

                $label = match ($category) {
                    'desktop' => 'Komputer / Laptop (Desktop)',
                    'mobile' => 'Ponsel Pintar (Mobile)',
                    'tablet' => 'Tablet',
                    default => ucfirst($category),
                };

                $devices[] = [
                    'category' => $category,
                    'label' => $label,
                    'users' => $users,
                    'views' => $views,
                ];
            }

            // Process Daily Trends
            $trends = [];
            foreach ($trendReport['rows'] ?? [] as $row) {
                $rawDate = (string) ($row['dimensionValues'][0]['value'] ?? '');
                $users = (int) ($row['metricValues'][0]['value'] ?? 0);
                $views = (int) ($row['metricValues'][1]['value'] ?? 0);

                // Format YYYYMMDD -> DD Mon (e.g. 20261014 -> 14 Okt)
                $label = $rawDate;
                if (strlen($rawDate) === 8) {
                    $month = substr($rawDate, 4, 2);
                    $day = substr($rawDate, 6, 2);
                    $months = [
                        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
                        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
                        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
                    ];
                    $label = ltrim($day, '0').' '.($months[$month] ?? $month);
                }

                $trends[] = [
                    'date' => $rawDate,
                    'label' => $label,
                    'users' => $users,
                    'views' => $views,
                ];
            }

            return [
                'status' => 'success',
                'message' => 'OK',
                'regions' => $regions,
                'top_pages' => $topPages,
                'top_products' => $topProducts,
                'sources' => $sources,
                'devices' => $devices,
                'trends' => $trends,
                'total_users' => $totalUsers,
                'total_views' => $totalViews,
                'max_users' => $maxUsers,
                'updated_at' => now()->format('H:i:s'),
            ];
        })();

        if (($result['status'] ?? '') === 'success') {
            Cache::put($cacheKey, $result, 1200);
        }

        return $result;
    }
}
