<?php

namespace App\Services;

use App\Models\HomepageSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HomepageService
{
    /**
     * Clear all website settings and homepage cache entries.
     */
    public static function clearSettingsCache(): void
    {
        Cache::forget('homepage_data_v1');
        Cache::forget('homepage_settings_v3');
        Cache::forget('site_settings_global');
    }

    /**
     * Cached homepage settings (public reads).
     */
    public function getHomepageData(): array
    {
        return Cache::remember('homepage_data_v1', 3600, function () {
            return $this->loadHomepageDataFromDatabase();
        });
    }

    /**
     * Fresh read bypassing cache — use before admin updates to avoid stale overwrites.
     */
    public function getHomepageDataFresh(): array
    {
        return $this->loadHomepageDataFromDatabase();
    }

    private function loadHomepageDataFromDatabase(): array
    {
        $default = $this->getDefaultHomepageData();

        try {
            $rows = HomepageSetting::query()->pluck('value', 'key')->toArray();
        } catch (\Exception $e) {
            // Table not yet created (first boot before migrate) – fall back to defaults
            return $default;
        }

        if (empty($rows)) {
            return $default;
        }

        $decoded = [];
        foreach ($rows as $key => $val) {
            $decoded[$key] = $this->decodeSettingValue($val);
        }

        return array_merge($default, $decoded);
    }

    /**
     * Upsert only the provided keys (partial update). Wrapped in a transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function saveHomepageData(array $data): bool
    {
        if ($data === []) {
            return true;
        }

        DB::transaction(function () use ($data) {
            $now = now();
            foreach ($data as $key => $val) {
                if (! is_string($key) || $key === '') {
                    continue;
                }

                $encoded = is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : $val;

                HomepageSetting::query()->upsert(
                    [
                        'key' => $key,
                        'value' => $encoded,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ],
                    ['key'],
                    ['value', 'updated_at']
                );
            }
        });

        self::clearSettingsCache();

        return true;
    }

    private function decodeSettingValue(mixed $val): mixed
    {
        if (! is_string($val)) {
            return $val;
        }
        $decoded = json_decode($val, true);

        return (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : $val;
    }

    public function getDefaultHomepageData(): array
    {
        return [
            // 1. Hero Section
            'hero_badge' => 'Distributor Resmi & Penjaminan Mutu Laboratorium',
            'hero_title' => 'Solusi Analitika &amp; Mikrobiologi <span class="text-accent">Terpercaya</span>',
            'hero_subtitle' => 'Distributor resmi media kultur mikrobiologi, instrumen presisi, dan reagen laboratorium berstandar regulasi ISO 17025 & BPOM di Indonesia.',
            'hero_cta_text' => 'Jelajahi Katalog Produk',
            'hero_cta_link' => '/produk',
            'hero_images' => [
                'https://images.unsplash.com/photo-1579154204601-01588f351e67?ixlib=rb-4.0.3&fm=webp&q=75&fit=crop&w=1200',
                'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?ixlib=rb-4.0.3&fm=webp&q=75&fit=crop&w=1200',
                'https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&fm=webp&q=75&fit=crop&w=1200',
            ],

            // 2. Bento Grid
            'bento_title' => 'Standar Keandalan & Kepatuhan Uji Lab',
            'bento_subtitle' => 'Dirancang untuk memastikan kelancaran audit regulasi BPOM & ISO serta keandalan hasil pengujian di laboratorium Anda.',
            'bento_cards' => [
                [
                    'icon' => 'badge-check',
                    'title' => 'Produk Bersertifikat ISO & AKL',
                    'desc' => 'Didukung legalitas izin edar Kemenkes RI (AKL/AKD) serta kepatuhan standar BPOM dan akreditasi ISO 17025.',
                ],
                [
                    'icon' => 'file-check',
                    'title' => 'Akses Cepat COA & MSDS',
                    'desc' => 'Setiap nomor lot reagen dan media kultur disertai Certificate of Analysis (COA) resmi yang siap diunduh untuk audit.',
                ],
                [
                    'icon' => 'thermometer-snowflake',
                    'title' => 'Logistik Cold-Chain Terpantau',
                    'desc' => 'Distribusi berinsulasi termal khusus menjaga kestabilan enzim, media siap pakai, dan reagen sensitif suhu (2°C–8°C).',
                ],
                [
                    'icon' => 'wrench',
                    'title' => 'Purnajual & Kualifikasi Teknis',
                    'desc' => 'Dukungan instalasi, kualifikasi instrumen (IQ/OQ/PQ), kalibrasi berkala, serta pelatihan operasional oleh teknisi tersertifikasi.',
                ],
            ],

            // 3. Interactive Sector Finder
            'sector_title' => 'Temukan Sektor Industri',
            'sector_subtitle' => 'Solusi laboratorium, instrumen analitik, dan reagen pendukung pengujian untuk berbagai sektor industri.',
            'sector_panels' => [
                'pharma' => [
                    'tag' => 'SEKTOR FARMASI & KOSMETIK',
                    'title' => 'Solusi Pengujian & Kendali Mutu Farmasi',
                    'desc' => 'Mendukung pengujian mikrobiologi dan kendali mutu industri farmasi serta kosmetik. Kami menyediakan media kultur standar farmakope, reagen pengujian sterilitas, dan instrumen analitik untuk memastikan kepatuhan regulasi CPOB dan farmakope internasional.',
                    'link' => '/sektor?s=pharmaceutical#sektor-nav',
                ],
                'fnb' => [
                    'tag' => 'SEKTOR FOOD & BEVERAGE',
                    'title' => 'Keamanan Pangan & Pengujian Mikrobiologi',
                    'desc' => 'Mendukung pengawasan mutu seluruh rantai produksi industri makanan dan minuman. Kami menyediakan media kultur deteksi patogen, sistem monitoring higiene sanitasi, serta reagen uji analitik untuk kepatuhan standar BPOM dan HACCP.',
                    'link' => '/sektor?s=food#sektor-nav',
                ],
                'healthcare' => [
                    'tag' => 'SEKTOR KESEHATAN & KLINIS',
                    'title' => 'Dukungan Diagnostik & Pemantauan Sterilisasi',
                    'desc' => 'Menyediakan media kultur mikrobiologi klinis, reagen identifikasi patogen, serta indikator sterilisasi instalasi CSSD rumah sakit dengan dukungan sertifikasi dan izin edar resmi Kemenkes RI.',
                    'link' => '/sektor?s=hospital-clinic#sektor-nav',
                ],
                'brewing' => [
                    'tag' => 'SEKTOR BREWING & FERMENTASI',
                    'title' => 'Kendali Mutu Fermentasi & Riset Biologi',
                    'desc' => 'Solusi deteksi mikroorganisme pembusuk dan pemantauan aktivitas fermentasi untuk industri minuman dan riset mikrobiologi guna menjaga kemurnian kultur dan stabilitas kualitas produk.',
                    'link' => '/sektor?s=brewing#sektor-nav',
                ],
            ],

            // 4. CTA Banner
            'cta_banner_badge' => 'PENGAJUAN PENAWARAN (RFQ)',
            'cta_banner_title' => 'Butuh Surat Penawaran Harga (SPH) Resmi untuk Pengadaan?',
            'cta_banner_sub' => 'Kirim daftar kebutuhan instrumen atau reagen Anda — tim sales teknis kami akan menerbitkan penawaran harga resmi dan konfirmasi lot dalam 1–2 jam kerja.',
            'cta_banner_btn_text' => 'Konsultasi Kebutuhan Pengadaan',
            'cta_banner_btn_url' => '/kontak',

            'focus_title' => 'Interactive Sector Finder',
            'focus_cards' => [],

            // Official Corporate Contacts
            'contact_phone_marketing' => '021-3874-1447',
            'contact_phone_finance' => '021-8792-9433',
            'contact_phone' => '021-3874-1447',
            'contact_phone_technician' => '021-3874-1447',
            'contact_email' => 'marketing@prolabios.com',
            'contact_address' => 'GRGC+V7V, Jl. KSR Dadi Kusmayadi, Tengah, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16914',
            'catalog_pdf_url' => 'https://drive.google.com/open?id=1ijNKezGnKAa8JlQs2L8NFJjeHDjfd3YC&usp=drive_fs',
            'google_maps_embed_url' => 'https://maps.google.com/maps?q=PT.+Prolabios+Mitra+Analitika&t=&z=17&ie=UTF8&iwloc=&output=embed',

            // General / SEO / social
            'company_name' => 'PT. Prolabios Mitra Analitika',
            'site_logo' => '',
            'site_favicon' => '',
            'meta_default_description' => 'PROLABIOS Mitra Analitika : Professional, Robust, Offering the best. Distributor alat laboratorium, media kultur mikrobiologi, dan instrumen ilmiah di Indonesia.',
            'meta_default_keywords' => 'prolabios, alat laboratorium, mikrobiologi, instrumen lab, media kultur, bioendo, terragene',
            'google_analytics_id' => '',
            'ga4_property_id' => '',
            'google_search_console_id' => '',
            'operational_hours' => 'Senin - Jumat: 08.00 - 17.00',
            'social_instagram' => 'https://instagram.com/prolabios',
            'social_facebook' => 'https://facebook.com/prolabios',
            'social_linkedin' => 'https://linkedin.com/company/prolabios',

            // Sub-page Headers & Editorial Copy
            'profil_title' => 'Distribusi Reagen & Alat Laboratorium Bergaransi Resmi',
            'profil_subtitle' => '<strong>PT. Prolabios Mitra Analitika (PMA)</strong> menyuplai media kultur mikrobiologi, reagen kimia analitik, dan instrumen uji untuk laboratorium industri pangan, farmasi, universitas, dan fasilitas riset di Indonesia.',
            'profil_story_title' => 'Pasokan Reagen & Instrumen Siap Audit',
            'profil_story_body' => "<p>Didirikan untuk menjawab kendala pasokan laboratorium di Indonesia, <strong>PT. Prolabios Mitra Analitika (PMA)</strong> berfokus pada penyediaan media mikrobiologi siap pakai, dehidrasi media, indikator biologi, serta instrumen preparasi analitika.</p>\n<p>Setiap batch produk kami sertakan dengan dokumen ketertelusuran lengkap: <strong>Certificate of Analysis (COA)</strong>, <strong>Material Safety Data Sheet (MSDS)</strong>, dan izin edar resmi dari otoritas terkait. Untuk media kultur sensitif suhu, kami menerapkan sistem penyimpanan dan ekspedisi rantai dingin (<em>cold-chain 2°C – 8°C</em>) dengan pemantau suhu guna menjaga viabilitas media hingga tiba di lab Anda.</p>",

            'products_title' => 'Produk & Instrumen Laboratorium',
            'products_subtitle' => 'Katalog lengkap instrumen analitika, media kultur mikrobiologi, dan perlengkapan pengujian bersertifikasi resmi Prolabios.',
            'products_banner_image' => 'https://images.unsplash.com/photo-1579154204601-01588f351e67?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',

            'sectors_title' => 'Solusi Pengujian & Analisis Lintas Sektor',
            'sectors_subtitle' => 'Mendukung akurasi kendali mutu (QC/QA), riset aplikasi, dan kepatuhan regulasi di industri farmasi, makanan & minuman, agrikultur, hingga pengolahan air di seluruh Indonesia.',
            'sectors_banner_image' => 'https://images.unsplash.com/photo-1574585141047-92e105e4d9eb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',

            'services_title' => 'Layanan Purna Jual & Rekayasa Laboratorium',
            'services_subtitle' => 'Solusi komprehensif mulai dari pemeliharaan instrumen, kalibrasi internal, perancangan layout lab berstandar ISO/GLP, hingga pelatihan terakreditasi prinsipal.',
            'services_banner_image' => 'https://images.unsplash.com/photo-1581093588401-fbb62a02f120?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',

            'info_title' => 'Pusat Informasi & Wawasan Industri',
            'info_subtitle' => 'Update rilis regulasi laboratorium, wawasan analitika pengujian, inovasi teknologi instrumen, dan agenda kegiatan PT Prolabios Mitra Analitika.',
            'info_banner_image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',

            'contact_title' => 'Kontak & Layanan Pelanggan',
            'contact_subtitle' => 'Hubungi tim Prolabios untuk pertanyaan umum, konsultasi teknis pengujian laboratorium, atau permintaan perbaikan dan kalibrasi instrumen.',
            'contact_banner_image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',
        ];
    }
}
