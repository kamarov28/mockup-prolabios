@extends('admin.layout')

@section('title', 'Kirim Siaran Email Baru')
@section('page_title', 'Buletin & Siaran Sektor')

@section('admin_content')
<div class="admin-content-wrap">

  <x-admin.page-header
    title="Buat Siaran Email Baru"
    subtitle="Kirimkan pengumuman produk baru, rilis regulasi ISO/BPOM, atau buletin teknis ke akun pelanggan sesuai sektor industri."
    badge="Email Broadcast">
    <x-slot:actions>
      <a href="{{ route('admin.newsletter.index') }}" class="admin-btn admin-btn-outline">
        <i data-lucide="arrow-left"></i> Kembali ke Daftar
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="admin-card" style="max-width: 860px;">
    <div class="admin-card-body">

    @if(!empty($prefill['source_post']))
      <div class="alert alert-info d-flex align-items-center justify-content-between gap-2 mb-4" style="font-size: 0.85rem;">
        <div>
          <strong>Sumber Artikel:</strong> Konten otomatis disiapkan dari artikel <em>"{{ $prefill['source_post']->title }}"</em>. Anda tetap dapat menyunting teks sebelum dikirim.
        </div>
        <a href="{{ route('admin.newsletter.create') }}" class="admin-btn admin-btn-outline admin-btn-sm">Reset</a>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger mb-4" style="font-size: 0.85rem;">
        <ul class="mb-0 ps-3">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form id="broadcastForm" action="{{ route('admin.newsletter.send') }}" method="POST">
      @csrf
      <input type="hidden" name="action_mode" id="broadcastActionMode" value="send">

      <div class="mb-3">
        <label for="subject" class="admin-form-label">Subjek Email <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="subject" name="subject" value="{{ old('subject', $prefill['subject'] ?? '') }}" required placeholder="Contoh: [Pembaruan Regulasi ISO 4833:2026] Metode Pengujian Mikrobiologi Terbaru">
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="target_sector_id" class="admin-form-label">Target Sektor Penerima</label>
          <select class="form-select" id="target_sector_id" name="target_sector_id">
            <option value="" data-count="{{ $totalActiveSubscribers ?? 0 }}">-- Seluruh Sektor ({{ $totalActiveSubscribers ?? 0 }} Pelanggan Aktif) --</option>
            @foreach($sectors as $sec)
              <option value="{{ $sec->id }}" data-count="{{ $sec->active_subscribers_count ?? 0 }}" {{ old('target_sector_id') === $sec->id ? 'selected' : '' }}>
                Sektor: {{ $sec->name }} ({{ $sec->active_subscribers_count ?? 0 }} aktif)
              </option>
            @endforeach
          </select>
          <div id="recipientEstimateHint" class="form-text small fw-semibold" style="font-size: 0.78rem; color: var(--color-accent);">
            Estimasi penerima: {{ $totalActiveSubscribers ?? 0 }} pelanggan aktif.
          </div>
        </div>

        <div class="col-md-6">
          @php $selectedType = old('type', $prefill['type'] ?? 'announcement'); @endphp
          <label for="type" class="admin-form-label">Tipe Pesan <span class="text-danger">*</span></label>
          <select class="form-select" id="type" name="type" required>
            <option value="announcement" {{ $selectedType === 'announcement' ? 'selected' : '' }}>Pengumuman Umum</option>
            <option value="product_release" {{ $selectedType === 'product_release' ? 'selected' : '' }}>Rilis Produk / Reagen Baru</option>
            <option value="regulatory_update" {{ $selectedType === 'regulatory_update' ? 'selected' : '' }}>Pembaruan Regulasi / Standar ISO & BPOM</option>
            <option value="event" {{ $selectedType === 'event' ? 'selected' : '' }}>Undangan Webinar / Event Ilmiah</option>
          </select>
        </div>
      </div>

      <div class="mb-4">
        <label for="content" class="admin-form-label">Isi Pesan Email <span class="text-danger">*</span></label>
        <textarea class="form-control" id="content" name="content" rows="10" required placeholder="Tuliskan isi informasi buletin resmi di sini. Tag HTML sederhana seperti <p>, <strong>, <ul>, <li>, dan <a> didukung secara otomatis.">{{ old('content', $prefill['content'] ?? '') }}</textarea>
        <div class="form-text small" style="font-size: 0.78rem;">
          Pesan akan otomatis dibungkus dengan kop resmi PT. Prolabios Mitra Analitika dan tombol unsubscribe bertanda tangan aman.
        </div>
      </div>

      <div class="p-3 rounded mb-4" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
        <label for="test_email" class="admin-form-label mb-1">Uji Coba Kirim ke Email Tertentu (Opsional)</label>
        <div class="d-flex flex-wrap gap-2">
          <input type="email" class="form-control" id="test_email" name="test_email" value="{{ old('test_email', auth()->user()?->email) }}" placeholder="alamat@email.com" style="max-width: 320px;">
          <button type="button" id="btnSendTestEmail" class="admin-btn admin-btn-outline">
            <i data-lucide="mail-check"></i> Kirim Test Email
          </button>
        </div>
        <div class="form-text small" style="font-size: 0.76rem;">Kirim preview email ke alamat di atas terlebih dahulu sebelum menyiarkan ke seluruh pelanggan sektor.</div>
      </div>

      <div class="d-flex align-items-center justify-content-between pt-3 border-top" style="border-color: var(--color-border) !important;">
        <span class="small text-muted">Email akan dikirim secara asinkronus via sistem queue background.</span>
        <button type="submit" id="btnSubmitBroadcast" class="admin-btn admin-btn-primary px-4 py-2">
          <i data-lucide="send"></i> Siarkan Email Sekarang
        </button>
      </div>

    </form>

    </div>
  </div>

</div>
@endsection

@section('admin_scripts')
<script @nonce>
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('broadcastForm');
    const modeInput = document.getElementById('broadcastActionMode');
    const testBtn = document.getElementById('btnSendTestEmail');
    const submitBtn = document.getElementById('btnSubmitBroadcast');
    const sectorSelect = document.getElementById('target_sector_id');
    const estimateHint = document.getElementById('recipientEstimateHint');
    let confirmedSend = false;

    const updateEstimate = () => {
      if (!sectorSelect || !estimateHint) return;
      const opt = sectorSelect.options[sectorSelect.selectedIndex];
      const count = opt ? (opt.getAttribute('data-count') || '0') : '0';
      estimateHint.textContent = `Estimasi penerima: ${count} pelanggan aktif.`;
    };

    if (sectorSelect) {
      sectorSelect.addEventListener('change', updateEstimate);
      updateEstimate();
    }

    if (testBtn && form && modeInput) {
      testBtn.addEventListener('click', function() {
        modeInput.value = 'test';
        confirmedSend = true;
        if (typeof window.__resetAdminFormDirty === 'function') {
          window.__resetAdminFormDirty();
        }
        form.submit();
      });
    }

    if (form && modeInput && submitBtn) {
      form.addEventListener('submit', function(e) {
        if (modeInput.value === 'test' || confirmedSend) {
          return;
        }
        e.preventDefault();
        const proceed = () => {
          modeInput.value = 'send';
          confirmedSend = true;
          if (typeof window.__resetAdminFormDirty === 'function') {
            window.__resetAdminFormDirty();
          }
          form.submit();
        };

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Siarkan Email Buletin?',
            text: 'Email akan dikirim ke seluruh pelanggan aktif sesuai target sektor terpilih.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Siarkan',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
              confirmButton: 'admin-btn admin-btn-primary mx-2',
              cancelButton: 'admin-btn admin-btn-ghost mx-2'
            },
            buttonsStyling: false
          }).then((res) => {
            if (res.isConfirmed) proceed();
          });
        } else if (confirm('Apakah Anda yakin ingin menyiarkan email ini ke seluruh pelanggan pada sektor terpilih?')) {
          proceed();
        }
      });
    }
  });
</script>
@endsection