<?php

namespace App\Services\Content;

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
        $data = Cache::remember('homepage_data_v1', 3600, function () {
            return $this->loadHomepageDataFromDatabase();
        });

        return $this->applyLocaleOverlay($data);
    }

    private function applyLocaleOverlay(array $data): array
    {
        if (app()->getLocale() !== 'en') {
            return $data;
        }

        foreach ($data as $key => $val) {
            if (is_string($key) && str_ends_with($key, '_en')) {
                $baseKey = substr($key, 0, -3);
                if (is_string($val) && trim($val) !== '' && array_key_exists($baseKey, $data)) {
                    $data[$baseKey] = $val;
                }
            }
        }

        if (! empty($data['bento_cards']) && is_array($data['bento_cards'])) {
            foreach ($data['bento_cards'] as $idx => $card) {
                if (! is_array($card)) {
                    continue;
                }
                foreach (['title', 'desc', 'foot_text', 'foot_link_text'] as $field) {
                    $enField = $field.'_en';
                    if (! empty($card[$enField]) && is_string($card[$enField]) && trim($card[$enField]) !== '') {
                        $data['bento_cards'][$idx][$field] = $card[$enField];
                    }
                }
            }
        }

        if (! empty($data['sector_panels']) && is_array($data['sector_panels'])) {
            foreach ($data['sector_panels'] as $sKey => $panel) {
                if (! is_array($panel)) {
                    continue;
                }
                foreach (['tag', 'title', 'desc'] as $field) {
                    $enField = $field.'_en';
                    if (! empty($panel[$enField]) && is_string($panel[$enField]) && trim($panel[$enField]) !== '') {
                        $data['sector_panels'][$sKey][$field] = $panel[$enField];
                    }
                }
            }
        }

        return $data;
    }

    /**
     * Fresh read bypassing cache â€” use before admin updates to avoid stale overwrites.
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
            // Table not yet created (first boot before migrate) â€“ fall back to defaults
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
                    'desc' => 'Seluruh produk dilengkapi izin edar resmi Kemenkes RI (AKL/AKD), kepatuhan regulasi BPOM, serta standar akreditasi ISO 17025 untuk menjamin kelancaran audit.',
                    'foot_text' => 'BATCH COA & Izin Resmi Siap Unduh',
                    'foot_link_text' => 'Minta Dokumen',
                    'foot_link_url' => '/kontak?subjek=request_coa',
                ],
                [
                    'icon' => 'thermometer-snowflake',
                    'title' => 'Logistik Cold-Chain Terpantau',
                    'desc' => 'Pengiriman berinsulasi termal tervalidasi pada suhu 2°C – 8°C untuk menjaga stabilitas reagen, enzim, dan media kultur sensitif suhu hingga tiba di laboratorium.',
                    'foot_text' => 'Temperatur Terjaga â€¢ Packing Farmasi',
                    'foot_link_text' => 'Standar Mutu',
                    'foot_link_url' => '/profil',
                ],
                [
                    'icon' => 'wrench',
                    'title' => 'Purnajual & Kualifikasi Teknis',
                    'desc' => 'Dukungan instalasi, kualifikasi instrumen (IQ/OQ/PQ), kalibrasi berkala, serta pelatihan operasional analis oleh teknisi tersertifikasi.',
                    'foot_text' => 'Teknisi Bersertifikasi â€¢ Garansi Resmi',
                    'foot_link_text' => 'Lihat Layanan',
                    'foot_link_url' => '/layanan',
                ],
                [
                    'icon' => 'package',
                    'title' => 'Katalog Lengkap & Ready Stock',
                    'desc' => 'Ketersediaan lebih dari 1.000 SKU dari prinsipal global terpercaya dengan akses cepat dokumen COA & MSDS per nomor lot untuk pengiriman tepat waktu.',
                    'foot_text' => 'Reagen â€¢ Media Kultur â€¢ Indikator Biologi',
                    'foot_link_text' => 'Lihat Katalog',
                    'foot_link_url' => '/produk',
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
            'cta_banner_sub' => 'Kirim daftar kebutuhan instrumen atau reagen Anda â€” tim sales teknis kami akan menerbitkan penawaran harga resmi dan konfirmasi lot dalam 1â€“2 jam kerja.',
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
            'profil_hero_image' => '/images/sectors/general-purpose.jpg',
            'profil_subtitle' => '<strong>PT. Prolabios Mitra Analitika (PMA)</strong> menyuplai media kultur mikrobiologi, reagen kimia analitik, dan instrumen uji untuk laboratorium industri pangan, farmasi, universitas, dan fasilitas riset di Indonesia.',
            'profil_story_title' => 'Pasokan Reagen & Instrumen Siap Audit',
            'profil_story_body' => "<p>Didirikan untuk menjawab kendala pasokan laboratorium di Indonesia, <strong>PT. Prolabios Mitra Analitika (PMA)</strong> berfokus pada penyediaan media mikrobiologi siap pakai, dehidrasi media, indikator biologi, serta instrumen preparasi analitika.</p>\n<p>Setiap batch produk kami sertakan dengan dokumen ketertelusuran lengkap: <strong>Certificate of Analysis (COA)</strong>, <strong>Material Safety Data Sheet (MSDS)</strong>, dan izin edar resmi dari otoritas terkait. Untuk media kultur sensitif suhu, kami menerapkan sistem penyimpanan dan ekspedisi rantai dingin (<em>cold-chain 2°C – 8°C</em>) dengan pemantau suhu guna menjaga viabilitas media hingga tiba di lab Anda.</p>",
            'profil_commitments_title' => '3 Komitmen Operasional Kami',
            'profil_commitments_sub' => 'Standar kerja harian tim Prolabios dalam mengawal pengadaan material uji Anda.',
            'profil_commit_1_title' => 'Ketertelusuran Batch',
            'profil_commit_1_desc' => 'Seluruh reagen dan media memiliki masa kedaluwarsa panjang serta COA spesifik nomor lot untuk kebutuhan akreditasi ISO 17025.',
            'profil_commit_2_title' => 'Proteksi Pengiriman',
            'profil_commit_2_desc' => 'Pengemasan khusus untuk material cairan, glassware kaca presisi, dan kotak berinsulasi pendingin untuk produk termo-labil.',
            'profil_commit_3_title' => 'Dukungan Aplikasi',
            'profil_commit_3_desc' => 'Pendampingan pemilihan formulasi media yang cocok dengan metode uji SNI, AOAC, atau Farmakope Indonesia.',
            'profil_values_title' => 'Nilai-Nilai P-R-O',
            'profil_values_sub' => 'Tiga pilar karakter kerja yang membentuk budaya pelayanan PT. Prolabios Mitra Analitika.',
            'profil_val_p_desc' => 'Menunjukkan tingkat keahlian teknis yang tinggi, integritas moral, serta standar operasional profesional dalam melayani setiap mitra industri maupun institusi pendidikan.',
            'profil_val_r_desc' => 'Tangguh dan sigap menghadapi tantangan distribusi rantai pasok untuk memastikan ketersediaan barang dan stabilitas kualitas reagen yang kami kirimkan.',
            'profil_val_o_desc' => 'Berkomitmen menghadirkan produk-produk terbaik dari prinsipal berkelas dunia serta solusi menyeluruh demi memajukan kemampuan riset lab Anda.',
            'profil_reg_title' => 'Standar Regulasi & Jaminan Distribusi',
            'profil_reg_desc' => 'Setiap produk instrumen, media kultur, dan reagen diagnostik yang kami distribusikan melewati tahapan verifikasi ketat untuk menjamin kesesuaian dengan ketentuan regulasi di Indonesia:',
            'profil_info_sector' => 'Distributor Alat Lab & Reagen Mikrobiologi',
            'profil_info_slogan' => '"Professional, Robust, Offering the best"',
            'profil_info_coverage' => 'Pengiriman ke Seluruh Indonesia',
            'profil_info_services' => 'Distribusi, Konsultasi, Purna Jual & Kalibrasi',

            'services_s1_title' => 'Perawatan & Perbaikan Instrumen',
            'services_s1_desc' => 'Layanan purna jual teknis untuk menjaga presisi alat analitika dan memperpanjang masa pakai instrumen lab Anda. Didukung teknisi bersertifikat pabrikan dengan suku cadang orisinal.',
            'services_s1_f1_title' => 'Pemeliharaan Preventif',
            'services_s1_f1_desc' => 'Pembersihan, lubrikasi, dan penggantian komponen habis pakai terencana untuk mencegah downtime mendadak.',
            'services_s1_f2_title' => 'Troubleshooting Cepat',
            'services_s1_f2_desc' => 'Diagnosa masalah elektrikal & mekanikal cepat menggunakan 100% suku cadang orisinal prinsipal.',
            'services_s1_f3_title' => 'Verifikasi & Kalibrasi',
            'services_s1_f3_desc' => 'Pengujian akurasi berkala berstandar baku mutu agar hasil analisis pengujian lab Anda selalu valid.',
            'services_s1_cta_title' => 'Jadwalkan Kunjungan Teknisi',
            'services_s1_cta_desc' => 'Mengalami kendala pada instrumen analitika atau alat ukur Anda? Tim servis kami siap melakukan inspeksi langsung ke fasilitas Anda.',

            'services_s2_title' => 'Desain & Pembangunan Laboratorium',
            'services_s2_desc' => 'Kami merancang dan merealisasikan laboratorium modern yang memenuhi standar K3, alur kerja efisien, serta regulasi nasional dan internasional (ISO 17025 / GLP). Tim ahli kami mendampingi dari tahap blueprint hingga commissioning.',
            'services_s2_f1_title' => 'Layout & Ergonomi',
            'services_s2_f1_desc' => 'Penataan meja lab anti-kimia, lemari asam (fume hood), biosafety cabinet, dan sirkulasi udara bertekanan.',
            'services_s2_f2_title' => 'Kepatuhan Regulasi',
            'services_s2_f2_desc' => 'Memastikan rancangan fasilitas lab Anda lolos audit standar K3, ISO 17025, dan regulasi dinas lingkungan.',
            'services_s2_f3_title' => 'Instalasi Utilitas Lab',
            'services_s2_f3_desc' => 'Pemasangan instalasi gas murni (high purity), sistem suplai listrik stabil terisolasi, dan saluran netralisasi limbah.',
            'services_s2_cta_title' => 'Mulai Rencana Pengembangan Lab Anda',
            'services_s2_cta_desc' => 'Konsultasikan kebutuhan ekspansi atau renovasi laboratorium Anda bersama konsultan arsitektur lab kami.',

            'services_s3_title' => 'Konsultasi Metode & Pelatihan Analis',
            'services_s3_desc' => 'Tingkatkan kompetensi analis laboratorium Anda melalui pelatihan pengoperasian instrumen, interpretasi data spektrum/kromatografi, serta optimasi pemilihan metode uji analitika.',
            'services_s3_f1_title' => 'Pelatihan Alat Baru',
            'services_s3_f1_desc' => 'Sesi workshop langsung (hands-on) di lokasi fasilitas Anda dipandu oleh spesialis aplikasi instrumen.',
            'services_s3_f2_title' => 'Optimasi Metode Uji',
            'services_s3_f2_desc' => 'Panduan pemilihan reagen dan parameter pengujian untuk efisiensi biaya serta akurasi hasil analisis.',
            'services_s3_f3_title' => 'Jaminan Mutu (QA/QC)',
            'services_s3_f3_desc' => 'Pendampingan standarisasi SOP, logbook instrumen, dan penyiapan berkas verifikasi harian.',
            'services_s3_cta_title' => 'Butuh Sesi Pelatihan In-House?',
            'services_s3_cta_desc' => 'Ajukan workshop spesifik sesuai jenis instrumen dan modul yang ingin didalami oleh tim laboratorium Anda.',

            'products_empty_title' => 'Produk Tidak Ditemukan',
            'products_empty_desc' => 'Belum ada produk di kategori atau kata kunci pencarian ini. Butuh katalog atau reagen khusus yang belum tercantum di web?',

            'sectors_table_sub' => 'Rangkaian instrumen, reagen, dan perlengkapan khusus untuk operasional sektor ini.',
            'sectors_related_title' => 'Rekomendasi Produk Pilihan',
            'sectors_related_sub' => 'Instrumen dan reagen yang sering digunakan untuk kebutuhan industri ini.',
            'sectors_cta_title' => 'Butuh Solusi Spesifik?',
            'sectors_cta_desc' => 'Diskusikan alur pengujian laboratorium atau spesifikasi instrumen industri Anda dengan tim spesialis kami.',

            'info_newsletter_title' => 'Pembaruan Sesuai Sektor',
            'info_newsletter_desc' => 'Dapatkan notifikasi email langsung saat ada rilis metode ISO, regulasi BPOM, atau katalog produk baru yang sesuai spesialisasi lab Anda.',
            'info_detail_cta_title' => 'Dukungan Pengadaan & Instrumen Laboratorium',
            'info_detail_cta_desc' => 'PT. Prolabios Mitra Analitika melayani suplai media mikrobiologi siap pakai, reagen analitika (USP/EP), indikator sterilisasi, serta instrumen preparasi lab bergaransi resmi prinsipal dengan fasilitas cold-chain di Indonesia.',

            'contact_form_title' => 'Kirim Pesan & Pertanyaan',
            'contact_rfq_notice' => 'Untuk permintaan penawaran harga resmi institusi (RFQ), ajukan langsung melalui Katalog Produk.',
            'contact_success_title' => 'Pesan Berhasil Terkirim',
            'contact_success_desc' => 'Terima kasih. Pesan Anda sudah diteruskan ke tim representatif kami dan akan direspons via Email/WhatsApp hari ini.',

            'products_title' => 'Produk & Instrumen Laboratorium',
            'products_subtitle' => 'Katalog lengkap instrumen analitika, media kultur mikrobiologi, dan perlengkapan pengujian bersertifikasi resmi Prolabios.',
            'products_banner_image' => 'https://images.unsplash.com/photo-1579154204601-01588f351e67?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',

            'sectors_title' => 'Solusi Pengujian & Analisis Lintas Sektor',
            'sectors_subtitle' => 'Mendukung akurasi kendali mutu (QC/QA), riset aplikasi, dan kepatuhan regulasi di industri farmasi, makanan & minuman, agrikultur, hingga pengolahan air di seluruh Indonesia.',
            'sectors_banner_image' => 'https://images.unsplash.com/photo-1574585141047-92e105e4d9eb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',

            'services_s1_image' => 'https://images.unsplash.com/photo-1581093588401-fbb62a02f120?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            'services_s2_image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
            'services_s3_image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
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

    /**
     * Resolve a homepage setting key with automatic fallback to ID when EN is empty.
     */
    public static function resolveSetting(array $settings, string $key, mixed $default = '', ?string $locale = null): mixed
    {
        $locale = $locale ?: app()->getLocale();
        $idValue = $settings[$key] ?? $default;

        if ($locale === 'en') {
            $enValue = $settings[$key.'_en'] ?? null;
            if (is_string($enValue) && trim($enValue) !== '') {
                return $enValue;
            }
            if (! is_string($enValue) && $enValue !== null && $enValue !== []) {
                return $enValue;
            }
        }

        return $idValue;
    }

    /**
     * Resolve a localized sub-field (e.g. 'title' -> 'title_en') inside an associative item array.
     */
    public static function resolveArrayField(array $item, string $field, mixed $default = '', ?string $locale = null): mixed
    {
        $locale = $locale ?: app()->getLocale();
        $idValue = $item[$field] ?? $default;

        if ($locale === 'en') {
            $enValue = $item[$field.'_en'] ?? null;
            if (is_string($enValue) && trim($enValue) !== '') {
                return $enValue;
            }
            if (! is_string($enValue) && $enValue !== null && $enValue !== []) {
                return $enValue;
            }
        }

        return $idValue;
    }
}
