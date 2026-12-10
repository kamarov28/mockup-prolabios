@extends('layouts.app')

@section('title', 'Syarat & Ketentuan - PT. Prolabios Mitra Analitika')
@section('meta_description', 'Syarat & Ketentuan Penggunaan dan Pengajuan Penawaran Pengadaan Alat Laboratorium PT. Prolabios Mitra Analitika.')

@section('content')
  <x-subpage-hero
    badge='<i data-lucide="file-text" class="me-1"></i> LEGAL &amp; KEPATUHAN'
    title="{{ __('Syarat & Ketentuan') }}"
    subtitle="Ketentuan penggunaan platform dan prosedur permohonan penawaran pengadaan resmi alat laboratorium PT Prolabios Mitra Analitika."
  />

  <!-- Content Section -->
  <section class="section-spacious nb-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">

          <div class="card p-4 p-md-5">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 pb-3 border-bottom" style="border-color: #E5E7EB !important;">
              <span class="nb-badge mb-0" style="font-size: 0.7rem; padding: 3px 8px;">
                <i data-lucide="badge-check" class="me-1"></i> STANDAR PENGADAAN B2B
              </span>
              <span class="text-muted small" style="font-family: var(--font-mono); font-weight: 600;">
                <i data-lucide="calendar" class="me-1"></i> Berlaku Efektif: {{ date('d F Y') }}
              </span>
            </div>

            <h2 class="fs-5 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">{{ __('1. Ketentuan Umum') }}</h2>
            <p class="mb-4 lh-lg" style="color: var(--nb-ink); font-size: 0.95rem;">
              Syarat dan Ketentuan ini mengatur akses dan penggunaan situs web <strong>PT. Prolabios Mitra Analitika</strong> ("kami") yang ditujukan untuk memfasilitasi informasi katalog teknis, spesifikasi instrumen laboratorium, serta permohonan pengajuan penawaran harga resmi (<em>Request for Quotation / RFQ</em>) bagi pelanggan korporat, institusi pendidikan, industri farmasi, pangan, riset, dan lembaga pemerintah.
            </p>

            <h2 class="fs-5 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">{{ __('2. Katalog Produk & Informasi Teknis') }}</h2>
            <p class="mb-4 lh-lg" style="color: var(--nb-ink); font-size: 0.95rem;">
              {{ __('Seluruh spesifikasi produk, foto, brosur katalog, nomor katalog, dan deskripsi aplikasi yang tercantum pada situs web ini disajikan dengan tingkat akurasi sebaik mungkin berdasarkan data prinsipal manufaktur. Kami berhak memperbarui atau merevisi spesifikasi teknis sewaktu-waktu tanpa pemberitahuan sebelumnya guna mencerminkan pembaruan produk dari pabrikan.') }}
            </p>

            <h2 class="fs-5 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">{{ __('3. Pengajuan Permohonan Penawaran') }}</h2>
            <p class="mb-2 lh-lg" style="color: var(--nb-ink); font-size: 0.95rem;">
              Pengiriman daftar produk melalui fitur keranjang (<em>Cart</em>) dan formulir pengajuan penawaran di situs ini merupakan <strong>permohonan penawaran harga non-mengikat</strong>, bukan transaksi pembayaran langsung secara daring:
            </p>
            <ul class="mb-4 lh-lg ps-3" style="color: var(--nb-ink); font-size: 0.95rem;">
              <li>Harga yang tertera pada situs (jika ada) merupakan estimasi referensi dan belum mengikat sebelum diterbitkan Surat Penawaran Resmi (<em>Quotation Letter</em>) oleh staf penjualan resmi kami.</li>
              <li>Status ketersediaan stok dapat berubah sewaktu-waktu. Produk yang berstatus <em>pesanan khusus (indent)</em> memerlukan estimasi waktu pabrikasi dan importasi resmi.</li>
              <li>Perjanjian jual beli yang mengikat baru terjadi setelah pihak pembeli menerbitkan <em>Purchase Order</em> (PO) resmi yang telah disetujui bersama sesuai kesepakatan tertulis.</li>
            </ul>

            <h2 class="fs-5 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">{{ __('4. Garansi & Layanan Purna Jual') }}</h2>
            <p class="mb-4 lh-lg" style="color: var(--nb-ink); font-size: 0.95rem;">
              {{ __('Semua instrumen laboratorium yang didistribusikan oleh PT. Prolabios Mitra Analitika dilindungi oleh garansi resmi prinsipal sesuai syarat masa garansi masing-masing merek. Tim teknisi ahli kami siap memberikan dukungan instalasi, kalibrasi, kualifikasi (IQ/OQ/PQ), dan pelatihan operasional bagi pengguna instrumen.') }}
            </p>

            <h2 class="fs-5 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">{{ __('5. Hak Kekayaan Intelektual') }}</h2>
            <p class="mb-4 lh-lg" style="color: var(--nb-ink); font-size: 0.95rem;">
              {{ __('Seluruh merek dagang, logo prinsipal, konten gambar, teks, dan tata letak grafis pada platform ini adalah hak milik sah PT. Prolabios Mitra Analitika atau masing-masing prinsipal mitra kami. Dilarang menggandakan, menyalin, atau mendistribusikan materi ini untuk tujuan komersial tanpa izin tertulis.') }}
            </p>

            <h2 class="fs-5 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">{{ __('6. Batasan Tanggung Jawab') }}</h2>
            <p class="mb-4 lh-lg" style="color: var(--nb-ink); font-size: 0.95rem;">
              {{ __('Kami tidak bertanggung jawab atas kerugian tidak langsung atau konsekuensial yang timbul dari kesalahan penanganan reagen/instrumen di luar prosedur standar operasional (SOP) atau penggunaan tanpa tenaga ahli yang bersertifikat.') }}
            </p>

            <h2 class="fs-5 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">{{ __('7. Hukum yang Berlaku') }}</h2>
            <p class="mb-4 lh-lg" style="color: var(--nb-ink); font-size: 0.95rem;">
              {{ __('Syarat & Ketentuan ini tunduk pada dan ditafsirkan berdasarkan hukum Negara Kesatuan Republik Indonesia. Setiap perselisihan yang timbul akan diselesaikan secara musyawarah untuk mencapai mufakat.') }}
            </p>

            <h2 class="fs-5 fw-bold mb-3" style="color: var(--nb-ink); font-family: var(--font-display);">{{ __('8. Hubungi Kami') }}</h2>
            <p class="mb-0 lh-lg" style="color: var(--nb-ink); font-size: 0.95rem;">
              Jika Anda memerlukan informasi lebih lanjut mengenai ketentuan pengadaan, silakan hubungi tim legal &amp; operasional kami:<br>
              <strong>PT. PROLABIOS MITRA ANALITIKA</strong><br>
              GRGC+V7V, Jl. KSR Dadi Kusmayadi, Tengah, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16914<br>
              Email: <a href="mailto:marketing@prolabios.com" style="color: var(--nb-primary); font-weight: 600;">marketing@prolabios.com</a><br>
              Telepon: (021) 3874-1447 / (021) 8792-9433
            </p>

          </div>

        </div>
      </div>
    </div>
  </section>
@endsection
