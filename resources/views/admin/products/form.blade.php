@extends('admin.layout')

@php
  $isEdit = isset($product) && !empty($product['id']);
  $titleText = $isEdit ? 'Edit Produk' : 'Tambah Produk';
  $actionUrl = $isEdit
    ? route('admin.products.update', ['id' => $product['id']])
    : route('admin.products.store');
@endphp

@section('title', $isEdit ? 'Edit Produk: ' . ($product['title'] ?? '') : 'Tambah Produk Baru')
@section('page_title', $titleText)

@section('admin_content')

<x-admin.page-header 
  label="Katalog"
  :title="$titleText"
  :backUrl="route('admin.products')"
  :editing="$isEdit ? ($product['title'] ?? '') : null"
  description="Tambah produk baru ke katalog publik." />

<x-admin.form-card 
  title="Data Produk" 
  :action="$actionUrl" 
  :is-edit="$isEdit" 
  max-width="900px"
  has-files>

    <div class="d-flex flex-column gap-4">

      <div class="row g-3">
        <div class="col-md-6">
          <div class="admin-form-group mb-0">
            <label for="title" class="admin-form-label">Nama Produk <span style="color: var(--color-accent);">*</span></label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $product['title'] ?? '') }}" required placeholder="Contoh: Brewing Specific Media 1" autofocus>
          </div>
        </div>
        <div class="col-md-6">
          <div class="admin-form-group mb-0">
            <label for="catalog" class="admin-form-label">Nomor Katalog</label>
            <input type="text" class="form-control" id="catalog" name="catalog" value="{{ old('catalog', $product['catalog'] ?? '') }}" placeholder="Contoh: 610152">
          </div>
        </div>
        <div class="col-md-6">
          <div class="admin-form-group mb-0">
            <label for="price" class="admin-form-label">Harga Produk (Rp)</label>
            <div class="input-group">
              <span class="input-group-text">Rp</span>
              <input type="text" inputmode="numeric" class="form-control" id="price" name="price" value="{{ old('price') !== null ? number_format((float) str_replace(['.', ' '], '', old('price')), 0, ',', '.') : (!empty($product['price']) ? number_format((float) $product['price'], 0, ',', '.') : '') }}" placeholder="Contoh: 1.500.000">
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="admin-form-group mb-0">
            <label for="principal_id" class="admin-form-label">Prinsipal / Manufaktur Asal</label>
            <select class="form-select" id="principal_id" name="principal_id">
              <option value="">-- Tanpa Prinsipal Khusus --</option>
              @foreach($principals as $pr)
                <option value="{{ $pr->id }}" {{ (string) old('principal_id', $product['principal_id'] ?? '') === (string) $pr->id ? 'selected' : '' }}>
                  {{ $pr->name }} @if(!empty($pr->address)) ({{ $pr->address }}) @endif
                </option>
              @endforeach
            </select>
            <p class="form-text mb-0 mt-2">
              <a href="{{ route('admin.principals') }}" target="_blank" style="color: var(--color-text-muted);">
                <i data-lucide="building" class="me-1"></i>Kelola data prinsipal
              </a>
            </p>
          </div>
        </div>
        <div class="col-12">
          <div class="p-3 rounded" style="background: #F8FAFC; border: 1px solid var(--color-border);">
            <div class="form-check form-switch m-0 d-flex align-items-center gap-2">
              <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $product['is_featured'] ?? false) ? 'checked' : '' }} style="cursor: pointer; width: 2.25rem; height: 1.25rem;">
              <div>
                <label class="form-check-label fw-bold mb-0" for="is_featured" style="cursor: pointer; color: var(--color-text-main); font-size: 0.88rem;">
                  <i data-lucide="star" class="me-1" style="width: 15px; height: 15px; color: #D97706; fill: #D97706;"></i>
                  Tampilkan sebagai Produk Unggulan di Beranda
                </label>
                <div class="text-muted small" style="font-size: 0.78rem;">Produk unggulan akan diprioritaskan tampil pada bagian katalog di halaman utama web.</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="p-3 rounded" style="background: #F8FAFC; border: 1px solid var(--color-border);">
            <input type="hidden" name="variants_present" value="1">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
              <div>
                <div class="fw-bold" style="color: var(--color-text-main); font-size: 0.88rem;">
                  <i data-lucide="layers" class="me-1" style="width: 15px; height: 15px;"></i>
                  Varian Produk (Opsional)
                </div>
                <div class="text-muted small" style="font-size: 0.78rem;">
                  Foto, video galeri, deskripsi, kategori, sektor, prinsipal, dan dokumen PDF otomatis disalin dari produk utama ini. Setiap varian cukup diatur <strong>Label Varian</strong>, <strong>No. Katalog</strong>, dan <strong>Harga</strong>-nya.
                </div>
              </div>
              <button type="button" id="btn_add_variant_row" class="admin-btn admin-btn-outline btn-sm text-nowrap" style="height: 32px; font-size: 0.78rem;">
                + Tambah Varian
              </button>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-md-6">
                <label for="group_title" class="admin-form-label mb-1" style="font-size: 0.78rem;">Nama Grup Induk (Opsional)</label>
                <input type="text" class="form-control form-control-sm" id="group_title" name="group_title"
                       value="{{ old('group_title', $product['group_title'] ?? '') }}"
                       placeholder="Kosongkan untuk pakai Nama Produk di atas">
              </div>
              <div class="col-md-6">
                <label for="variant_label" class="admin-form-label mb-1" style="font-size: 0.78rem;">Label Varian Utama (Produk Ini)</label>
                <input type="text" class="form-control form-control-sm" id="variant_label" name="variant_label"
                       value="{{ old('variant_label', $product['variant_label'] ?? '') }}"
                       placeholder="Contoh: 0.001–10 EU/ml">
              </div>
            </div>

            @php
              $initialVariants = old('variants');
              if (!is_array($initialVariants)) {
                  $initialVariants = isset($childVariants)
                      ? $childVariants->map(fn ($v) => [
                          'id' => $v->id,
                          'label' => $v->variant_label ?? '',
                          'catalog' => $v->catalog ?? '',
                          'price' => $v->price ?? 0,
                      ])->values()->all()
                      : [];
              }
            @endphp

            <div id="variants_empty_hint" class="text-muted small py-2 {{ count($initialVariants) > 0 ? 'd-none' : '' }}" style="font-size: 0.78rem;">
              Belum ada varian tambahan. Klik <strong>+ Tambah Varian</strong> untuk menambahkan.
            </div>

            <div class="table-responsive {{ count($initialVariants) > 0 ? '' : 'd-none' }}" id="variants_table_wrap">
              <table class="table table-sm align-middle mb-0" style="background: #fff; border: 1px solid var(--color-border); border-radius: 6px;">
                <thead style="background: #F1F5F9; font-size: 0.75rem;">
                  <tr>
                    <th style="width: 30%;">Label Varian</th>
                    <th style="width: 22%;">No. Katalog</th>
                    <th style="width: 24%;">Harga (Rp)</th>
                    <th style="width: 10%;" class="text-center">Hapus</th>
                  </tr>
                </thead>
                <tbody id="variants_repeater_body">
                  @foreach($initialVariants as $vi => $vRow)
                    <tr class="variant-row">
                      <td>
                        <input type="hidden" name="variants[{{ $vi }}][id]" value="{{ $vRow['id'] ?? '' }}">
                        <input type="text" class="form-control form-control-sm" name="variants[{{ $vi }}][label]" value="{{ $vRow['label'] ?? '' }}" placeholder="Contoh: 400 tests/kit">
                      </td>
                      <td>
                        <input type="text" class="form-control form-control-sm" name="variants[{{ $vi }}][catalog]" value="{{ $vRow['catalog'] ?? '' }}" placeholder="Contoh: KT0852">
                      </td>
                      <td>
                        <input type="number" min="0" step="1" class="form-control form-control-sm" name="variants[{{ $vi }}][price]" value="{{ $vRow['price'] ?? 0 }}" placeholder="0">
                      </td>
                      <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-variant" title="Hapus varian" style="padding: 2px 8px;">&times;</button>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <script @nonce>
          document.addEventListener('DOMContentLoaded', function () {
            var addBtn = document.getElementById('btn_add_variant_row');
            var tbody = document.getElementById('variants_repeater_body');
            var tableWrap = document.getElementById('variants_table_wrap');
            var emptyHint = document.getElementById('variants_empty_hint');
            if (!addBtn || !tbody) return;

            var nextIdx = tbody.querySelectorAll('.variant-row').length;

            function refreshState() {
              var hasRows = tbody.querySelectorAll('.variant-row').length > 0;
              if (tableWrap) tableWrap.classList.toggle('d-none', !hasRows);
              if (emptyHint) emptyHint.classList.toggle('d-none', hasRows);
            }

            addBtn.addEventListener('click', function () {
              var i = nextIdx++;
              var tr = document.createElement('tr');
              tr.className = 'variant-row';
              tr.innerHTML =
                '<td><input type="hidden" name="variants[' + i + '][id]" value="">' +
                '<input type="text" class="form-control form-control-sm" name="variants[' + i + '][label]" placeholder="Contoh: 400 tests/kit"></td>' +
                '<td><input type="text" class="form-control form-control-sm" name="variants[' + i + '][catalog]" placeholder="Contoh: KT0852"></td>' +
                '<td><input type="number" min="0" step="1" class="form-control form-control-sm" name="variants[' + i + '][price]" value="0" placeholder="0"></td>' +
                '<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-variant" title="Hapus varian" style="padding: 2px 8px;">&times;</button></td>';
              tbody.appendChild(tr);
              refreshState();
            });

            tbody.addEventListener('click', function (e) {
              if (e.target && e.target.classList.contains('btn-remove-variant')) {
                e.target.closest('.variant-row').remove();
                refreshState();
              }
            });
          });
    // Instant delete gallery item (tanpa tunggu tombol Simpan) memakai Swal
    (function() {
      if (window.gallery_instant_delete_bound) return;
      window.gallery_instant_delete_bound = true;

      function showNotice(icon, title, text) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: icon,
            title: title,
            text: text,
            confirmButtonColor: '#b91c1c'
          });
        } else {
          alert(text || title);
        }
      }

      function executeDelete(url, path, btn, card) {
        btn.disabled = true;
        var tokenMeta = document.querySelector('meta[name="csrf-token"]');
        var tokenInput = document.querySelector('input[name="_token"]');
        var csrf = tokenMeta ? tokenMeta.getAttribute('content') : (tokenInput ? tokenInput.value : '');

        fetch(url, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ path: path })
        })
        .then(function(res) { return res.json().then(function(data) { return { ok: res.ok, data: data }; }); })
        .then(function(result) {
          if (result.ok && result.data.success) {
            if (card) card.remove();
            var titleEl = document.querySelector('.gallery-saved-count');
            if (titleEl && typeof result.data.remaining !== 'undefined') {
              titleEl.textContent = result.data.remaining;
            }
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'Terhapus',
                text: result.data.message || 'Media galeri berhasil dihapus.',
                timer: 1400,
                showConfirmButton: false
              });
            }
          } else {
            showNotice('error', 'Gagal Menghapus', (result.data && result.data.message) ? result.data.message : 'Gagal menghapus media.');
            btn.disabled = false;
          }
        })
        .catch(function() {
          showNotice('error', 'Kesalahan Jaringan', 'Terjadi kesalahan jaringan saat menghapus media.');
          btn.disabled = false;
        });
      }

      document.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-delete-gallery-item');
        if (!btn) return;
        e.preventDefault();

        var url = btn.getAttribute('data-url');
        var path = btn.getAttribute('data-path');
        var card = btn.closest('.col-4, .col-sm-3, .col-md-2');
        if (!url || !path) return;

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Hapus media ini?',
            text: 'Media akan langsung dihapus dari galeri produk sekarang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
          }).then(function(res) {
            if (res.isConfirmed) {
              executeDelete(url, path, btn, card);
            }
          });
        } else if (confirm('Hapus media ini dari galeri sekarang?')) {
          executeDelete(url, path, btn, card);
        }
      });
    })();

    // Sistem kartu Galeri Produk (sama dengan Background Carousel Hero)
    (function() {
      if (window.product_gallery_cards_bound) return;
      window.product_gallery_cards_bound = true;

      var container = document.getElementById('product-gallery-container');
      var addBtn = document.getElementById('btn-add-product-media');
      var countLabel = document.getElementById('product-gallery-count-label');
      var galleryFilesInput = document.getElementById('gallery_files');
      var galleryUrlsInput = document.getElementById('gallery_urls');
      var maxItems = 10;

      if (!container) return;

      function isVideoUrl(url) {
        var clean = String(url || '').split('?')[0].split('#')[0].toLowerCase();
        return /\.(mp4|webm|mov|m4v|ogv|ogg|avi|mkv|3gp|wmv|flv)$/.test(clean);
      }

      function refreshBadges() {
        var items = container.querySelectorAll('.product-gallery-item');
        items.forEach(function(item, idx) {
          var badge = item.querySelector('.product-gallery-badge');
          if (badge) badge.textContent = 'Media #' + (idx + 1);
        });
        if (countLabel) countLabel.textContent = items.length;
      }

      function setPreview(item, src, isVid) {
        var box = item.querySelector('.product-gallery-preview-box');
        var status = item.querySelector('.product-gallery-status');
        if (!box) return;
        if (!src) {
          box.innerHTML = '<img src="{{ asset("images/placeholder.svg") }}" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">';
          if (status) {
            status.className = 'admin-badge admin-badge-muted product-gallery-status';
            status.textContent = 'Kosong';
          }
          return;
        }
        if (isVid) {
          box.innerHTML = '<video src="' + src + '" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;" muted loop playsinline preload="metadata"></video>';
          if (status) {
            status.className = 'admin-badge admin-badge-success product-gallery-status';
            status.textContent = 'Video';
          }
        } else {
          box.innerHTML = '<img src="' + src + '" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">';
          if (status) {
            status.className = 'admin-badge admin-badge-success product-gallery-status';
            status.textContent = 'Terisi';
          }
        }
      }

      if (addBtn) {
        addBtn.addEventListener('click', function() {
          var count = container.querySelectorAll('.product-gallery-item').length;
          if (count >= maxItems) {
            if (typeof Swal !== 'undefined') {
              Swal.fire({ icon: 'warning', title: 'Batas Tercapai', text: 'Maksimal ' + maxItems + ' media galeri per produk.', confirmButtonColor: '#b91c1c' });
            } else {
              alert('Maksimal ' + maxItems + ' media galeri per produk.');
            }
            return;
          }
          var uid = Date.now() + '_' + count;
          var col = document.createElement('div');
          col.className = 'col-md-6 col-lg-3 product-gallery-item';
          col.setAttribute('data-existing', '0');
          col.innerHTML = ''
            + '<div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 8px;">'
            + '  <div>'
            + '    <div class="d-flex align-items-center justify-content-between mb-2 gap-1">'
            + '      <span class="admin-badge admin-badge-accent product-gallery-badge">Media #' + (count + 1) + '</span>'
            + '      <div class="d-flex align-items-center gap-1">'
            + '        <span class="admin-badge admin-badge-muted product-gallery-status">Kosong</span>'
            + '        <button type="button" class="admin-action-link delete btn-remove-new-gallery-item" title="Hapus Media" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">'
            + '          <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>'
            + '        </button>'
            + '      </div>'
            + '    </div>'
            + '    <div class="overflow-hidden mb-3 product-gallery-preview-box" style="aspect-ratio: 16/9; background: #111827; border: 1px solid var(--color-border); border-radius: 6px; position: relative;">'
            + '      <img src="{{ asset("images/placeholder.svg") }}" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">'
            + '    </div>'
            + '    <div class="mb-2">'
            + '      <label for="product_media_file_' + uid + '" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Upload Gambar / Video</label>'
            + '      <input type="file" id="product_media_file_' + uid + '" class="form-control form-control-sm product-gallery-file" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg,.mp4,.mov,.webm,.m4v,.avi,.mkv">'
            + '    </div>'
            + '    <div>'
            + '      <label for="product_media_url_' + uid + '" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Atau URL Gambar / Video</label>'
            + '      <input type="text" id="product_media_url_' + uid + '" class="form-control form-control-sm product-gallery-url" value="" placeholder="https://... (.jpg, .png, .mp4, .mov)">'
            + '    </div>'
            + '  </div>'
            + '</div>';
          container.appendChild(col);
          refreshBadges();
          if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
          }
        });
      }

      container.addEventListener('click', function(e) {
        var rmBtn = e.target.closest('.btn-remove-new-gallery-item');
        if (!rmBtn) return;
        var card = rmBtn.closest('.product-gallery-item');
        if (card) {
          card.remove();
          refreshBadges();
        }
      });

      container.addEventListener('change', function(e) {
        if (!e.target.classList.contains('product-gallery-file')) return;
        var file = e.target.files && e.target.files[0];
        var item = e.target.closest('.product-gallery-item');
        if (!file || !item) return;
        var objUrl = URL.createObjectURL(file);
        setPreview(item, objUrl, (file.type || '').startsWith('video/') || isVideoUrl(file.name));
      });

      container.addEventListener('input', function(e) {
        if (!e.target.classList.contains('product-gallery-url')) return;
        var item = e.target.closest('.product-gallery-item');
        var val = (e.target.value || '').trim();
        if (!item) return;
        setPreview(item, val, isVideoUrl(val));
      });

      var formEl = container.closest('form');
      if (formEl) {
        formEl.addEventListener('submit', function() {
          if (galleryFilesInput && typeof DataTransfer !== 'undefined') {
            var dt = new DataTransfer();
            container.querySelectorAll('.product-gallery-file').forEach(function(inp) {
              if (inp.files && inp.files[0]) {
                dt.items.add(inp.files[0]);
              }
            });
            galleryFilesInput.files = dt.files;
          }
          if (galleryUrlsInput) {
            var newUrls = [];
            container.querySelectorAll('.product-gallery-item').forEach(function(item) {
              var fileInp = item.querySelector('.product-gallery-file');
              if (fileInp && fileInp.files && fileInp.files[0]) return;
              var urlInp = item.querySelector('.product-gallery-url');
              if (!urlInp) return;
              var orig = (urlInp.getAttribute('data-original-path') || '').trim();
              var val = (urlInp.value || '').trim();
              if (val !== '' && val !== orig) {
                newUrls.push(val);
              }
            });
            galleryUrlsInput.value = newUrls.join(',');
          }
        });
      }
    })();
  </script>
        <div class="col-md-6">
          <div class="admin-form-group mb-0">
            <label class="admin-form-label">Dokumen Spesifikasi Teknis (Datasheet PDF)</label>
            <x-admin.section-box>
              <div class="mb-2">
                <label for="datasheet_file" class="form-label small mb-1 d-flex align-items-center justify-content-between" style="font-weight: 600; color: var(--color-text-secondary);">
                  <span><i data-lucide="upload" class="me-1"></i>Upload File PDF (Maks. 10MB)</span>
                  <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem; font-weight: 600;">Direkomendasikan</span>
                </label>
                <input class="form-control" type="file" id="datasheet_file" name="datasheet_file" accept=".pdf,application/pdf">
                <div class="form-text mt-1" style="font-size: 0.78rem; color: var(--color-text-muted);">
                  Unggah file PDF langsung ke server lokal agar dokumen selalu aktif.
                </div>
              </div>
              <div class="mb-2">
                <label for="datasheet_url" class="form-label small mb-1" style="font-weight: 600; color: var(--color-text-secondary);">
                  <i data-lucide="link" class="me-1"></i>Atau Masukkan URL PDF Eksternal
                </label>
                <input type="text" class="form-control" id="datasheet_url" name="datasheet_url" value="{{ old('datasheet_url', $product['datasheet_url'] ?? '') }}" placeholder="https://principal.com/datasheet.pdf">
              </div>
              @if(!empty($product['datasheet_url']))
                <div class="d-flex align-items-center gap-2 pt-2 border-top" style="border-color: var(--color-border) !important;">
                  <i data-lucide="file-text" class="text-danger"></i>
                  <a href="{{ $product['datasheet_url'] }}" target="_blank" rel="noopener noreferrer" class="small fw-bold text-decoration-underline" style="color: var(--color-accent, #A6171C);">
                    Lihat Dokumen Terpasang <i data-lucide="external-link" class="ms-1"></i>
                  </a>
                </div>
              @endif
            </x-admin.section-box>
          </div>
        </div>

        <div class="col-md-6">
          <div class="admin-form-group mb-0">
            <label class="admin-form-label">Dokumen Keselamatan Kerja (MSDS / SDS PDF)</label>
            <x-admin.section-box>
              <div class="mb-2">
                <label for="msds_file" class="form-label small mb-1 d-flex align-items-center justify-content-between" style="font-weight: 600; color: var(--color-text-secondary);">
                  <span><i data-lucide="upload" class="me-1"></i>Upload File MSDS (Maks. 10MB)</span>
                  <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem; font-weight: 600;">Direkomendasikan</span>
                </label>
                <input class="form-control" type="file" id="msds_file" name="msds_file" accept=".pdf,application/pdf">
                <div class="form-text mt-1" style="font-size: 0.78rem; color: var(--color-text-muted);">
                  Lembar data keselamatan bahan kimia/biologis untuk standar K3 laboratorium.
                </div>
              </div>
              <div class="mb-2">
                <label for="msds_url" class="form-label small mb-1" style="font-weight: 600; color: var(--color-text-secondary);">
                  <i data-lucide="link" class="me-1"></i>Atau Masukkan URL MSDS Eksternal
                </label>
                <input type="text" class="form-control" id="msds_url" name="msds_url" value="{{ old('msds_url', $product['msds_url'] ?? '') }}" placeholder="https://principal.com/msds.pdf">
              </div>
              @if(!empty($product['msds_url']))
                <div class="d-flex align-items-center gap-2 pt-2 border-top" style="border-color: var(--color-border) !important;">
                  <i data-lucide="shield-alert" class="text-warning"></i>
                  <a href="{{ $product['msds_url'] }}" target="_blank" rel="noopener noreferrer" class="small fw-bold text-decoration-underline" style="color: var(--color-accent, #A6171C);">
                    Lihat Dokumen MSDS Terpasang <i data-lucide="external-link" class="ms-1"></i>
                  </a>
                </div>
              @endif
            </x-admin.section-box>
          </div>
        </div>
      </div>

      {{-- Card 2: Spesifikasi & Klasifikasi Produk (Tabel Halaman Detail) --}}
      <x-admin.section-box
        title="Spesifikasi & Klasifikasi Produk (Tabel Halaman Detail)"
        icon="table-properties"
        :required="true"
        description="Atribut teknis yang tampil pada tabel 2 kolom dan 6 baris di halaman detail produk (Kemasan, Kategori, Sub-kategori, Sektor, Fungsi, Metode Referensi).">

        <div class="row g-3">
          {{-- Row 1: Kemasan, Kategori, Sub-kategori --}}
          <div class="col-md-4">
            <div class="admin-form-group mb-0">
              <label for="packaging" class="admin-form-label">1. Kemasan / Satuan</label>
              <input type="text" class="form-control" id="packaging" name="packaging" value="{{ old('packaging', $product['packaging'] ?? '') }}" placeholder="Contoh: 500 g, 100 test/kit, 1 Unit">
              <p class="form-text mb-0 mt-2 text-muted" style="font-size: 0.78rem;">Tampil pada baris 1 tabel spesifikasi.</p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="admin-form-group mb-0">
              <label for="admin-category-select" class="admin-form-label">2. Kategori <span style="color: var(--color-accent);">*</span></label>
              <select class="form-select" id="admin-category-select" name="category" required
                      data-api-url="{{ route('admin.api.subcategories') }}">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                  @php
                    $selectedCat = strtolower(trim((string) old('category', $product['category'] ?? '')));
                    $isCatSelected = $selectedCat === strtolower(trim((string) $cat->key))
                                  || $selectedCat === strtolower(trim((string) $cat->name))
                                  || $selectedCat === (string) $cat->id;
                  @endphp
                  <option value="{{ $cat->key }}" data-principal="{{ $cat->principal_id ?? '' }}"
                          data-id="{{ $cat->id }}"
                          {{ $isCatSelected ? 'selected' : '' }}>
                    {{ $cat->name }}
                  </option>
                @endforeach
              </select>
              <p class="form-text mb-0 mt-2">
                <a href="{{ route('admin.principals') }}" target="_blank" style="color: var(--color-text-muted); font-size: 0.78rem;">
                  <i data-lucide="folder-tree" class="me-1"></i>Kelola kategori di menu Prinsipal
                </a>
              </p>
            </div>
          </div>

          <div class="col-md-4" id="sub-category-block" style="display: none;">
            <div class="admin-form-group mb-0">
              <label for="admin-subcategory-select" class="admin-form-label">3. Sub-kategori</label>
              <select class="form-select" id="admin-subcategory-select" name="sub_category"
                      data-saved="{{ old('sub_category', $product['sub_category'] ?? '') }}">
                <option value="">-- Pilih Subkategori --</option>
              </select>
              <p class="form-text mb-0 mt-2 text-muted" style="font-size: 0.78rem;">Tampil pada baris 3 tabel spesifikasi.</p>
            </div>
          </div>

          {{-- Row 2: Fungsi & Metode Referensi --}}
          <div class="col-md-6">
            <div class="admin-form-group mb-0">
              <label for="function" class="admin-form-label">5. Fungsi / Aplikasi Produk</label>
              <input type="text" class="form-control" id="function" name="function" value="{{ old('function', $product['function'] ?? '') }}" placeholder="Contoh: Media selektif kultivasi Lactobacillus dari spesimen klinis">
              <p class="form-text mb-0 mt-2 text-muted" style="font-size: 0.78rem;">Tampil pada baris 5 tabel spesifikasi.</p>
            </div>
          </div>

          <div class="col-md-6">
            <div class="admin-form-group mb-0">
              <label for="reference_method" class="admin-form-label">6. Metode Referensi / Kompendia</label>
              <input type="text" class="form-control" id="reference_method" name="reference_method" value="{{ old('reference_method', $product['reference_method'] ?? '') }}" placeholder="Contoh: ISO 11133, BAM Ch. 5, EP, USP, SNI">
              <p class="form-text mb-0 mt-2 text-muted" style="font-size: 0.78rem;">Tampil pada baris 6 tabel spesifikasi.</p>
            </div>
          </div>

          {{-- Row 3: Sektor Industri Terkait (Baris 4 Tabel) --}}
          <div class="col-12">
            <div class="admin-form-group mb-0">
              <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <label class="admin-form-label mb-0">
                  <i data-lucide="layers" class="me-1" style="color: var(--color-accent);"></i>4. Sektor Industri Terkait
                </label>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.75rem;" onclick="toggleAllSectors(true)">Pilih Semua</button>
                  <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.75rem;" onclick="toggleAllSectors(false)">Hapus Semua</button>
                </div>
              </div>

              @php
                $currentSectors = [];
                if (old('sectors')) {
                    $currentSectors = (array) old('sectors');
                } elseif (old('sector')) {
                    $currentSectors = is_array(old('sector')) ? old('sector') : array_map('trim', explode(',', old('sector')));
                } elseif (!empty($product)) {
                    if (!empty($product['sector'])) {
                        $currentSectors = array_map('trim', explode(',', $product['sector']));
                    } elseif (isset($product->sectors) && is_iterable($product->sectors)) {
                        $currentSectors = $product->sectors->pluck('id')->toArray();
                    }
                }
                $normalizedCurrentSectors = array_map(function($s) {
                    return strtolower(trim(str_replace([' ', '_'], '-', (string) $s)));
                }, $currentSectors);
              @endphp

              <div class="p-3 rounded" style="background: var(--color-surface-2); border: 1px solid var(--color-border);">
                <div class="row g-2">
                  @foreach($sectors as $sec)
                    @php
                      $normId = strtolower(trim(str_replace([' ', '_'], '-', (string) ($sec['id'] ?? ''))));
                      $normName = strtolower(trim(str_replace([' ', '_'], '-', (string) ($sec['name'] ?? ''))));
                      $isChecked = in_array($normId, $normalizedCurrentSectors, true) 
                                || in_array($normName, $normalizedCurrentSectors, true);
                    @endphp
                    <div class="col-6 col-sm-4 col-md-3">
                      <div class="form-check m-0 d-flex align-items-center gap-2">
                        <input class="form-check-input sector-checkbox" 
                               type="checkbox" 
                               name="sectors[]" 
                               value="{{ $sec['id'] }}" 
                               id="sec_{{ $sec['id'] }}" 
                               {{ $isChecked ? 'checked' : '' }}>
                        <label class="form-check-label small mb-0" for="sec_{{ $sec['id'] }}" style="cursor: pointer; user-select: none; color: var(--color-text-secondary);">
                          {{ $sec['name'] }}
                        </label>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            </div>
          </div>

        </div>
      </x-admin.section-box>

      <div class="pt-3" style="border-top: 1px solid var(--color-border);">
        <x-admin.image-upload
          label="Gambar Utama / Cover"
          helpText="Thumbnail katalog, kartu, dan PDF penawaran."
          nameFile="image_file"
          nameUrl="image_url"
          :valueUrl="old('image_url', $product['image'] ?? '')"
          previewId="image-preview"
          placeholderImage="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=400&q=80"
        />
      </div>

      <div class="admin-form-group mb-0 p-3" style="background: var(--color-surface-subtle, #F8FAFC); border: 1px solid var(--color-border); border-radius: 10px;">
        @php
          $productGalleryList = array_values(array_filter(
              (array) ($product['gallery_images'] ?? []),
              fn ($v) => is_string($v) && trim($v) !== ''
          ));
          $isGalVideoMedia = function ($url) {
              $ext = strtolower(pathinfo(parse_url((string) $url, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
              return in_array($ext, ['mp4', 'webm', 'mov', 'm4v', 'ogv', 'ogg', 'avi', 'mkv', '3gp', 'wmv', 'flv'], true);
          };
        @endphp

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2">
            <div class="d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; border-radius: 8px; background: #FEE2E2; color: var(--color-accent);">
              <i data-lucide="images" style="width: 17px; height: 17px;"></i>
            </div>
            <div>
              <strong class="d-block" style="font-size: 0.9rem; color: var(--color-text-main);">Galeri Foto &amp; Video Produk</strong>
              <span class="text-muted small">Kelola <span id="product-gallery-count-label" class="gallery-saved-count">{{ count($productGalleryList) }}</span> media (maks. 10 — gambar &amp; video MP4/MOV/WebM tanpa suara)</span>
            </div>
          </div>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" id="btn-add-product-media" class="admin-btn admin-btn-primary admin-btn-sm">
              <i data-lucide="plus" class="me-1"></i> Tambah Media
            </button>
            <button class="admin-btn admin-btn-outline admin-btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#productGalleryCollapse" aria-expanded="true" aria-controls="productGalleryCollapse">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1" style="vertical-align: -2px;"><line x1="21" x2="14" y1="4" y2="4"/><line x1="10" x2="3" y1="4" y2="4"/><line x1="21" x2="12" y1="12" y2="12"/><line x1="8" x2="3" y1="12" y2="12"/><line x1="21" x2="16" y1="20" y2="20"/><line x1="12" x2="3" y1="20" y2="20"/><line x1="14" x2="14" y1="2" y2="6"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="16" x2="16" y1="18" y2="22"/></svg> Atur Media
            </button>
          </div>
        </div>

        <div class="collapse show mt-3 pt-3" id="productGalleryCollapse" style="border-top: 1px solid var(--color-border);">
          <div class="row g-3" id="product-gallery-container">
            @foreach($productGalleryList as $galIdx => $galleryPath)
              @php $hasVid = $isGalVideoMedia($galleryPath); @endphp
              <div class="col-md-6 col-lg-3 product-gallery-item" data-existing="1" data-path="{{ $galleryPath }}">
                <div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 8px;">
                  <div>
                    <div class="d-flex align-items-center justify-content-between mb-2 gap-1">
                      <span class="admin-badge admin-badge-accent product-gallery-badge">Media #{{ $galIdx + 1 }}</span>
                      <div class="d-flex align-items-center gap-1">
                        <span class="admin-badge admin-badge-success product-gallery-status">{{ $hasVid ? 'Video' : 'Terisi' }}</span>
                        <button type="button"
                          class="admin-action-link delete btn-delete-gallery-item"
                          data-path="{{ $galleryPath }}"
                          data-url="{{ !empty($product['id']) ? route('admin.products.gallery.destroy', $product['id']) : '' }}"
                          title="Hapus Media"
                          style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">
                          <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                        </button>
                      </div>
                    </div>
                    <div class="overflow-hidden mb-3 product-gallery-preview-box" style="aspect-ratio: 16/9; background: #111827; border: 1px solid var(--color-border); border-radius: 6px; position: relative;">
                      @if($hasVid)
                        <video src="{{ $galleryPath }}" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;" muted loop playsinline preload="metadata"></video>
                      @else
                        <img src="{{ $galleryPath }}" alt="Media {{ $galIdx + 1 }}" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">
                      @endif
                    </div>
                    <div class="mb-2">
                      <label for="product_media_file_{{ $galIdx }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Upload Gambar / Video</label>
                      <input type="file" id="product_media_file_{{ $galIdx }}" class="form-control form-control-sm product-gallery-file" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg,.mp4,.mov,.webm,.m4v,.avi,.mkv">
                    </div>
                    <div>
                      <label for="product_media_url_{{ $galIdx }}" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Atau URL Gambar / Video</label>
                      <input type="text" id="product_media_url_{{ $galIdx }}" class="form-control form-control-sm product-gallery-url" data-original-path="{{ $galleryPath }}" value="{{ $galleryPath }}" placeholder="https://... (.jpg, .png, .mp4, .mov)">
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        {{-- Hidden synced inputs for backend ProductFormService --}}
        <input type="file" id="gallery_files" name="gallery_files[]" accept="image/*,video/*,.mp4,.webm,.mov,.m4v,.ogv,.ogg,.avi,.mkv,.3gp,.wmv,.flv" multiple style="display: none;">
        <input type="hidden" id="gallery_urls" name="gallery_urls" value="{{ old('gallery_urls') }}">
      </div>

      {{-- Terjemahan Bahasa Inggris (Opsional) --}}
      <div class="p-3 rounded" style="background: #F8FAFC; border: 1px dashed #CBD5E1;">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="fw-bold small d-flex align-items-center gap-2" style="color: var(--color-text-main);">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">🇬🇧 English Version (Opsional)</span>
            Terjemahan Konten Produk (Otomatis fallback ke Bahasa Indonesia jika dikosongkan)
          </span>
        </div>
        @php
          $prodEn = is_array($product['translations']['en'] ?? ($product->translations['en'] ?? null))
              ? ($product['translations']['en'] ?? $product->translations['en'])
              : [];
        @endphp
        <div class="row g-3 mt-1">
          <div class="col-md-6">
            <label class="form-label small fw-semibold mb-1">Product Name (EN)</label>
            <input type="text" class="form-control form-control-sm" name="translations[en][title]"
                   value="{{ old('translations.en.title', $prodEn['title'] ?? '') }}"
                   placeholder="English product title (optional)">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold mb-1">Packaging / Unit (EN)</label>
            <input type="text" class="form-control form-control-sm" name="translations[en][packaging]"
                   value="{{ old('translations.en.packaging', $prodEn['packaging'] ?? '') }}"
                   placeholder="e.g. 500 g, 100 tests/kit, 1 Unit">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold mb-1">Function / Application (EN)</label>
            <input type="text" class="form-control form-control-sm" name="translations[en][function]"
                   value="{{ old('translations.en.function', $prodEn['function'] ?? '') }}"
                   placeholder="English application description">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold mb-1">Reference Method (EN)</label>
            <input type="text" class="form-control form-control-sm" name="translations[en][reference_method]"
                   value="{{ old('translations.en.reference_method', $prodEn['reference_method'] ?? '') }}"
                   placeholder="e.g. ISO 11133, BAM Ch. 5">
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold mb-1">Product Description (EN)</label>
            <textarea class="form-control form-control-sm" name="translations[en][description]" rows="4"
                      placeholder="English product description & technical overview...">{{ old('translations.en.description', $prodEn['description'] ?? '') }}</textarea>
          </div>
        </div>
      </div>

      <div class="admin-form-group mb-0">
        <label for="description" class="admin-form-label">Deskripsi Produk (🇮🇩 Indonesia)</label>
        <textarea class="form-control" id="description" name="description" rows="6" placeholder="Deskripsi, aplikasi, spesifikasi...">{{ old('description', $product['description'] ?? '') }}</textarea>
      </div>

    </div>

    <div class="d-flex justify-content-between align-items-center gap-3 mt-5 pt-4" style="border-top: 1px solid var(--color-border);">
      <a href="{{ route('admin.products') }}" class="admin-btn admin-btn-outline">
        <i data-lucide="arrow-left"></i> Batal
      </a>
      <button type="submit" class="admin-btn admin-btn-primary">
        <i data-lucide="check"></i> Simpan Data
      </button>
    </div>
</x-admin.form-card>

@endsection

@section('admin_styles')
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
@endsection

@section('admin_scripts')
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js" @nonce>
    // Instant delete gallery item (tanpa tunggu tombol Simpan) memakai Swal
    (function() {
      if (window.gallery_instant_delete_bound) return;
      window.gallery_instant_delete_bound = true;

      function showNotice(icon, title, text) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: icon,
            title: title,
            text: text,
            confirmButtonColor: '#b91c1c'
          });
        } else {
          alert(text || title);
        }
      }

      function executeDelete(url, path, btn, card) {
        btn.disabled = true;
        var tokenMeta = document.querySelector('meta[name="csrf-token"]');
        var tokenInput = document.querySelector('input[name="_token"]');
        var csrf = tokenMeta ? tokenMeta.getAttribute('content') : (tokenInput ? tokenInput.value : '');

        fetch(url, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ path: path })
        })
        .then(function(res) { return res.json().then(function(data) { return { ok: res.ok, data: data }; }); })
        .then(function(result) {
          if (result.ok && result.data.success) {
            if (card) card.remove();
            var titleEl = document.querySelector('.gallery-saved-count');
            if (titleEl && typeof result.data.remaining !== 'undefined') {
              titleEl.textContent = result.data.remaining;
            }
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'Terhapus',
                text: result.data.message || 'Media galeri berhasil dihapus.',
                timer: 1400,
                showConfirmButton: false
              });
            }
          } else {
            showNotice('error', 'Gagal Menghapus', (result.data && result.data.message) ? result.data.message : 'Gagal menghapus media.');
            btn.disabled = false;
          }
        })
        .catch(function() {
          showNotice('error', 'Kesalahan Jaringan', 'Terjadi kesalahan jaringan saat menghapus media.');
          btn.disabled = false;
        });
      }

      document.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-delete-gallery-item');
        if (!btn) return;
        e.preventDefault();

        var url = btn.getAttribute('data-url');
        var path = btn.getAttribute('data-path');
        var card = btn.closest('.col-4, .col-sm-3, .col-md-2');
        if (!url || !path) return;

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Hapus media ini?',
            text: 'Media akan langsung dihapus dari galeri produk sekarang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
          }).then(function(res) {
            if (res.isConfirmed) {
              executeDelete(url, path, btn, card);
            }
          });
        } else if (confirm('Hapus media ini dari galeri sekarang?')) {
          executeDelete(url, path, btn, card);
        }
      });
    })();

    // Sistem kartu Galeri Produk (sama dengan Background Carousel Hero)
    (function() {
      if (window.product_gallery_cards_bound) return;
      window.product_gallery_cards_bound = true;

      var container = document.getElementById('product-gallery-container');
      var addBtn = document.getElementById('btn-add-product-media');
      var countLabel = document.getElementById('product-gallery-count-label');
      var galleryFilesInput = document.getElementById('gallery_files');
      var galleryUrlsInput = document.getElementById('gallery_urls');
      var maxItems = 10;

      if (!container) return;

      function isVideoUrl(url) {
        var clean = String(url || '').split('?')[0].split('#')[0].toLowerCase();
        return /\.(mp4|webm|mov|m4v|ogv|ogg|avi|mkv|3gp|wmv|flv)$/.test(clean);
      }

      function refreshBadges() {
        var items = container.querySelectorAll('.product-gallery-item');
        items.forEach(function(item, idx) {
          var badge = item.querySelector('.product-gallery-badge');
          if (badge) badge.textContent = 'Media #' + (idx + 1);
        });
        if (countLabel) countLabel.textContent = items.length;
      }

      function setPreview(item, src, isVid) {
        var box = item.querySelector('.product-gallery-preview-box');
        var status = item.querySelector('.product-gallery-status');
        if (!box) return;
        if (!src) {
          box.innerHTML = '<img src="{{ asset("images/placeholder.svg") }}" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">';
          if (status) {
            status.className = 'admin-badge admin-badge-muted product-gallery-status';
            status.textContent = 'Kosong';
          }
          return;
        }
        if (isVid) {
          box.innerHTML = '<video src="' + src + '" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;" muted loop playsinline preload="metadata"></video>';
          if (status) {
            status.className = 'admin-badge admin-badge-success product-gallery-status';
            status.textContent = 'Video';
          }
        } else {
          box.innerHTML = '<img src="' + src + '" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">';
          if (status) {
            status.className = 'admin-badge admin-badge-success product-gallery-status';
            status.textContent = 'Terisi';
          }
        }
      }

      if (addBtn) {
        addBtn.addEventListener('click', function() {
          var count = container.querySelectorAll('.product-gallery-item').length;
          if (count >= maxItems) {
            if (typeof Swal !== 'undefined') {
              Swal.fire({ icon: 'warning', title: 'Batas Tercapai', text: 'Maksimal ' + maxItems + ' media galeri per produk.', confirmButtonColor: '#b91c1c' });
            } else {
              alert('Maksimal ' + maxItems + ' media galeri per produk.');
            }
            return;
          }
          var uid = Date.now() + '_' + count;
          var col = document.createElement('div');
          col.className = 'col-md-6 col-lg-3 product-gallery-item';
          col.setAttribute('data-existing', '0');
          col.innerHTML = ''
            + '<div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 8px;">'
            + '  <div>'
            + '    <div class="d-flex align-items-center justify-content-between mb-2 gap-1">'
            + '      <span class="admin-badge admin-badge-accent product-gallery-badge">Media #' + (count + 1) + '</span>'
            + '      <div class="d-flex align-items-center gap-1">'
            + '        <span class="admin-badge admin-badge-muted product-gallery-status">Kosong</span>'
            + '        <button type="button" class="admin-action-link delete btn-remove-new-gallery-item" title="Hapus Media" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">'
            + '          <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>'
            + '        </button>'
            + '      </div>'
            + '    </div>'
            + '    <div class="overflow-hidden mb-3 product-gallery-preview-box" style="aspect-ratio: 16/9; background: #111827; border: 1px solid var(--color-border); border-radius: 6px; position: relative;">'
            + '      <img src="{{ asset("images/placeholder.svg") }}" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">'
            + '    </div>'
            + '    <div class="mb-2">'
            + '      <label for="product_media_file_' + uid + '" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Upload Gambar / Video</label>'
            + '      <input type="file" id="product_media_file_' + uid + '" class="form-control form-control-sm product-gallery-file" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg,.mp4,.mov,.webm,.m4v,.avi,.mkv">'
            + '    </div>'
            + '    <div>'
            + '      <label for="product_media_url_' + uid + '" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Atau URL Gambar / Video</label>'
            + '      <input type="text" id="product_media_url_' + uid + '" class="form-control form-control-sm product-gallery-url" value="" placeholder="https://... (.jpg, .png, .mp4, .mov)">'
            + '    </div>'
            + '  </div>'
            + '</div>';
          container.appendChild(col);
          refreshBadges();
          if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
          }
        });
      }

      container.addEventListener('click', function(e) {
        var rmBtn = e.target.closest('.btn-remove-new-gallery-item');
        if (!rmBtn) return;
        var card = rmBtn.closest('.product-gallery-item');
        if (card) {
          card.remove();
          refreshBadges();
        }
      });

      container.addEventListener('change', function(e) {
        if (!e.target.classList.contains('product-gallery-file')) return;
        var file = e.target.files && e.target.files[0];
        var item = e.target.closest('.product-gallery-item');
        if (!file || !item) return;
        var objUrl = URL.createObjectURL(file);
        setPreview(item, objUrl, (file.type || '').startsWith('video/') || isVideoUrl(file.name));
      });

      container.addEventListener('input', function(e) {
        if (!e.target.classList.contains('product-gallery-url')) return;
        var item = e.target.closest('.product-gallery-item');
        var val = (e.target.value || '').trim();
        if (!item) return;
        setPreview(item, val, isVideoUrl(val));
      });

      var formEl = container.closest('form');
      if (formEl) {
        formEl.addEventListener('submit', function() {
          if (galleryFilesInput && typeof DataTransfer !== 'undefined') {
            var dt = new DataTransfer();
            container.querySelectorAll('.product-gallery-file').forEach(function(inp) {
              if (inp.files && inp.files[0]) {
                dt.items.add(inp.files[0]);
              }
            });
            galleryFilesInput.files = dt.files;
          }
          if (galleryUrlsInput) {
            var newUrls = [];
            container.querySelectorAll('.product-gallery-item').forEach(function(item) {
              var fileInp = item.querySelector('.product-gallery-file');
              if (fileInp && fileInp.files && fileInp.files[0]) return;
              var urlInp = item.querySelector('.product-gallery-url');
              if (!urlInp) return;
              var orig = (urlInp.getAttribute('data-original-path') || '').trim();
              var val = (urlInp.value || '').trim();
              if (val !== '' && val !== orig) {
                newUrls.push(val);
              }
            });
            galleryUrlsInput.value = newUrls.join(',');
          }
        });
      }
    })();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js" @nonce>
    // Instant delete gallery item (tanpa tunggu tombol Simpan) memakai Swal
    (function() {
      if (window.gallery_instant_delete_bound) return;
      window.gallery_instant_delete_bound = true;

      function showNotice(icon, title, text) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: icon,
            title: title,
            text: text,
            confirmButtonColor: '#b91c1c'
          });
        } else {
          alert(text || title);
        }
      }

      function executeDelete(url, path, btn, card) {
        btn.disabled = true;
        var tokenMeta = document.querySelector('meta[name="csrf-token"]');
        var tokenInput = document.querySelector('input[name="_token"]');
        var csrf = tokenMeta ? tokenMeta.getAttribute('content') : (tokenInput ? tokenInput.value : '');

        fetch(url, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ path: path })
        })
        .then(function(res) { return res.json().then(function(data) { return { ok: res.ok, data: data }; }); })
        .then(function(result) {
          if (result.ok && result.data.success) {
            if (card) card.remove();
            var titleEl = document.querySelector('.gallery-saved-count');
            if (titleEl && typeof result.data.remaining !== 'undefined') {
              titleEl.textContent = result.data.remaining;
            }
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'Terhapus',
                text: result.data.message || 'Media galeri berhasil dihapus.',
                timer: 1400,
                showConfirmButton: false
              });
            }
          } else {
            showNotice('error', 'Gagal Menghapus', (result.data && result.data.message) ? result.data.message : 'Gagal menghapus media.');
            btn.disabled = false;
          }
        })
        .catch(function() {
          showNotice('error', 'Kesalahan Jaringan', 'Terjadi kesalahan jaringan saat menghapus media.');
          btn.disabled = false;
        });
      }

      document.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-delete-gallery-item');
        if (!btn) return;
        e.preventDefault();

        var url = btn.getAttribute('data-url');
        var path = btn.getAttribute('data-path');
        var card = btn.closest('.col-4, .col-sm-3, .col-md-2');
        if (!url || !path) return;

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Hapus media ini?',
            text: 'Media akan langsung dihapus dari galeri produk sekarang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
          }).then(function(res) {
            if (res.isConfirmed) {
              executeDelete(url, path, btn, card);
            }
          });
        } else if (confirm('Hapus media ini dari galeri sekarang?')) {
          executeDelete(url, path, btn, card);
        }
      });
    })();

    // Sistem kartu Galeri Produk (sama dengan Background Carousel Hero)
    (function() {
      if (window.product_gallery_cards_bound) return;
      window.product_gallery_cards_bound = true;

      var container = document.getElementById('product-gallery-container');
      var addBtn = document.getElementById('btn-add-product-media');
      var countLabel = document.getElementById('product-gallery-count-label');
      var galleryFilesInput = document.getElementById('gallery_files');
      var galleryUrlsInput = document.getElementById('gallery_urls');
      var maxItems = 10;

      if (!container) return;

      function isVideoUrl(url) {
        var clean = String(url || '').split('?')[0].split('#')[0].toLowerCase();
        return /\.(mp4|webm|mov|m4v|ogv|ogg|avi|mkv|3gp|wmv|flv)$/.test(clean);
      }

      function refreshBadges() {
        var items = container.querySelectorAll('.product-gallery-item');
        items.forEach(function(item, idx) {
          var badge = item.querySelector('.product-gallery-badge');
          if (badge) badge.textContent = 'Media #' + (idx + 1);
        });
        if (countLabel) countLabel.textContent = items.length;
      }

      function setPreview(item, src, isVid) {
        var box = item.querySelector('.product-gallery-preview-box');
        var status = item.querySelector('.product-gallery-status');
        if (!box) return;
        if (!src) {
          box.innerHTML = '<img src="{{ asset("images/placeholder.svg") }}" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">';
          if (status) {
            status.className = 'admin-badge admin-badge-muted product-gallery-status';
            status.textContent = 'Kosong';
          }
          return;
        }
        if (isVid) {
          box.innerHTML = '<video src="' + src + '" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;" muted loop playsinline preload="metadata"></video>';
          if (status) {
            status.className = 'admin-badge admin-badge-success product-gallery-status';
            status.textContent = 'Video';
          }
        } else {
          box.innerHTML = '<img src="' + src + '" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">';
          if (status) {
            status.className = 'admin-badge admin-badge-success product-gallery-status';
            status.textContent = 'Terisi';
          }
        }
      }

      if (addBtn) {
        addBtn.addEventListener('click', function() {
          var count = container.querySelectorAll('.product-gallery-item').length;
          if (count >= maxItems) {
            if (typeof Swal !== 'undefined') {
              Swal.fire({ icon: 'warning', title: 'Batas Tercapai', text: 'Maksimal ' + maxItems + ' media galeri per produk.', confirmButtonColor: '#b91c1c' });
            } else {
              alert('Maksimal ' + maxItems + ' media galeri per produk.');
            }
            return;
          }
          var uid = Date.now() + '_' + count;
          var col = document.createElement('div');
          col.className = 'col-md-6 col-lg-3 product-gallery-item';
          col.setAttribute('data-existing', '0');
          col.innerHTML = ''
            + '<div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 8px;">'
            + '  <div>'
            + '    <div class="d-flex align-items-center justify-content-between mb-2 gap-1">'
            + '      <span class="admin-badge admin-badge-accent product-gallery-badge">Media #' + (count + 1) + '</span>'
            + '      <div class="d-flex align-items-center gap-1">'
            + '        <span class="admin-badge admin-badge-muted product-gallery-status">Kosong</span>'
            + '        <button type="button" class="admin-action-link delete btn-remove-new-gallery-item" title="Hapus Media" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">'
            + '          <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>'
            + '        </button>'
            + '      </div>'
            + '    </div>'
            + '    <div class="overflow-hidden mb-3 product-gallery-preview-box" style="aspect-ratio: 16/9; background: #111827; border: 1px solid var(--color-border); border-radius: 6px; position: relative;">'
            + '      <img src="{{ asset("images/placeholder.svg") }}" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">'
            + '    </div>'
            + '    <div class="mb-2">'
            + '      <label for="product_media_file_' + uid + '" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Upload Gambar / Video</label>'
            + '      <input type="file" id="product_media_file_' + uid + '" class="form-control form-control-sm product-gallery-file" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg,.mp4,.mov,.webm,.m4v,.avi,.mkv">'
            + '    </div>'
            + '    <div>'
            + '      <label for="product_media_url_' + uid + '" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Atau URL Gambar / Video</label>'
            + '      <input type="text" id="product_media_url_' + uid + '" class="form-control form-control-sm product-gallery-url" value="" placeholder="https://... (.jpg, .png, .mp4, .mov)">'
            + '    </div>'
            + '  </div>'
            + '</div>';
          container.appendChild(col);
          refreshBadges();
          if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
          }
        });
      }

      container.addEventListener('click', function(e) {
        var rmBtn = e.target.closest('.btn-remove-new-gallery-item');
        if (!rmBtn) return;
        var card = rmBtn.closest('.product-gallery-item');
        if (card) {
          card.remove();
          refreshBadges();
        }
      });

      container.addEventListener('change', function(e) {
        if (!e.target.classList.contains('product-gallery-file')) return;
        var file = e.target.files && e.target.files[0];
        var item = e.target.closest('.product-gallery-item');
        if (!file || !item) return;
        var objUrl = URL.createObjectURL(file);
        setPreview(item, objUrl, (file.type || '').startsWith('video/') || isVideoUrl(file.name));
      });

      container.addEventListener('input', function(e) {
        if (!e.target.classList.contains('product-gallery-url')) return;
        var item = e.target.closest('.product-gallery-item');
        var val = (e.target.value || '').trim();
        if (!item) return;
        setPreview(item, val, isVideoUrl(val));
      });

      var formEl = container.closest('form');
      if (formEl) {
        formEl.addEventListener('submit', function() {
          if (galleryFilesInput && typeof DataTransfer !== 'undefined') {
            var dt = new DataTransfer();
            container.querySelectorAll('.product-gallery-file').forEach(function(inp) {
              if (inp.files && inp.files[0]) {
                dt.items.add(inp.files[0]);
              }
            });
            galleryFilesInput.files = dt.files;
          }
          if (galleryUrlsInput) {
            var newUrls = [];
            container.querySelectorAll('.product-gallery-item').forEach(function(item) {
              var fileInp = item.querySelector('.product-gallery-file');
              if (fileInp && fileInp.files && fileInp.files[0]) return;
              var urlInp = item.querySelector('.product-gallery-url');
              if (!urlInp) return;
              var orig = (urlInp.getAttribute('data-original-path') || '').trim();
              var val = (urlInp.value || '').trim();
              if (val !== '' && val !== orig) {
                newUrls.push(val);
              }
            });
            galleryUrlsInput.value = newUrls.join(',');
          }
        });
      }
    })();
  </script>

  <script @nonce>
    function previewLocalImage(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('image-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
      }
    }

    function previewUrlImage(url) {
      if (url.trim() !== '') {
        document.getElementById('image-preview').src = url;
      }
    }

    var principalSelect = document.getElementById('principal_id');
    var categorySelect    = document.getElementById('admin-category-select');
    var subcategorySelect = document.getElementById('admin-subcategory-select');
    var block             = document.getElementById('sub-category-block');
    var apiUrl            = categorySelect ? categorySelect.getAttribute('data-api-url') : '';

    function filterCategoriesByPrincipal(resetSelection) {
      if (!principalSelect || !categorySelect) return;
      var pid = principalSelect.value;
      var hasVisibleMatch = false;

      Array.from(categorySelect.options).forEach(function(opt) {
        if (!opt.value) return;
        var optPid = opt.getAttribute('data-principal') || '';
        var show = pid ? (optPid === pid) : (optPid === '');
        opt.hidden = !show;
        opt.disabled = !show;
        if (show) hasVisibleMatch = true;
      });

      var currentOpt = categorySelect.options[categorySelect.selectedIndex];
      if (resetSelection || (currentOpt && currentOpt.hidden)) {
        categorySelect.value = '';
        if (subcategorySelect) subcategorySelect.removeAttribute('data-saved');
        updateSubCategories(null);
      }
    }

    if (principalSelect && categorySelect) {
      principalSelect.addEventListener('change', function() {
        filterCategoriesByPrincipal(true);
      });
      filterCategoriesByPrincipal(false);
    }

    function updateSubCategories(selectedOption) {
      if (!subcategorySelect || !block) return;

      var categoryId  = selectedOption ? selectedOption.getAttribute('data-id') : null;
      var savedSubKey = subcategorySelect.getAttribute('data-saved') || '';

      subcategorySelect.innerHTML = '<option value="">-- Pilih Subkategori --</option>';

      if (!categoryId) {
        block.style.display   = 'none';
        subcategorySelect.required = false;
        return;
      }

      block.style.display = 'block';
      subcategorySelect.disabled = true;
      subcategorySelect.innerHTML = '<option value="">Memuat sub-kategori...</option>';

      fetch(apiUrl + '?parent_id=' + encodeURIComponent(categoryId))
        .then(function(r) { return r.json(); })
        .then(function(subs) {
          subcategorySelect.innerHTML = '<option value="">-- Pilih Subkategori --</option>';

          if (subs.length === 0) {
            block.style.display = 'none';
            subcategorySelect.required = false;
          } else {
            subs.forEach(function(sub) {
              var opt = document.createElement('option');
              opt.value       = sub.key;
              opt.textContent = sub.name;
              var normSaved = (savedSubKey || '').toLowerCase().replace(/[^a-z0-9]/g, '');
              var normKey   = (sub.key || '').toLowerCase().replace(/[^a-z0-9]/g, '');
              var normName  = (sub.name || '').toLowerCase().replace(/[^a-z0-9]/g, '');
              if (savedSubKey === sub.key || savedSubKey === sub.name || (normSaved && (normSaved === normKey || normSaved === normName))) {
                opt.selected = true;
              }
              subcategorySelect.appendChild(opt);
            });
            block.style.display        = 'block';
            subcategorySelect.required = false;
          }
          subcategorySelect.disabled = false;
        })
        .catch(function() {
          subcategorySelect.innerHTML = '<option value="">Gagal memuat sub-kategori</option>';
          subcategorySelect.disabled  = false;
          block.style.display = 'none';
        });
    }

    window.toggleAllSectors = function(check) {
      document.querySelectorAll('.sector-checkbox').forEach(function(cb) {
        cb.checked = !!check;
      });
    };

    if (categorySelect) {
      categorySelect.addEventListener('change', function() {
        subcategorySelect.removeAttribute('data-saved');
        updateSubCategories(this.options[this.selectedIndex]);
      });

      if (categorySelect.value) {
        updateSubCategories(categorySelect.options[categorySelect.selectedIndex]);
      }
    }

    // Format ribuan otomatis (titik) untuk input harga
    var priceInput = document.getElementById('price');
    if (priceInput) {
      function formatRupiahInput(val) {
        var clean = val.replace(/\D/g, '');
        return clean ? new Intl.NumberFormat('id-ID').format(clean) : '';
      }

      priceInput.addEventListener('input', function() {
        var cursor = this.selectionStart;
        var prevLen = this.value.length;
        this.value = formatRupiahInput(this.value);
        var diff = this.value.length - prevLen;
        this.setSelectionRange(cursor + diff, cursor + diff);
      });
    }

    // Multi-photo gallery uploader with cumulative selection & instant previews
    (function() {
      var galleryInput = document.getElementById('gallery_files');
      var dropZone = document.getElementById('gallery_dropzone');
      var wrapper = document.getElementById('gallery_previews_wrapper');
      var previewContainer = document.getElementById('gallery_previews');
      var addMoreBtn = document.getElementById('btn_add_more_photos');
      var countBadge = document.getElementById('gallery_count_badge');
      if (!galleryInput || !previewContainer) return;

      var dt = new DataTransfer();
      var maxAllowed = 10;
      var existingCount = {{ !empty($product['gallery_images']) ? count($product['gallery_images']) : 0 }};

      function isVideoFile(file) {
        if (file.type && file.type.startsWith('video/')) return true;
        var ext = (file.name || '').split('.').pop().toLowerCase();
        return ['mp4', 'webm', 'mov', 'm4v', 'ogv', 'ogg', 'avi', 'mkv', '3gp', 'wmv', 'flv'].indexOf(ext) !== -1;
      }

      function updateUI() {
        var totalStaged = dt.files.length;
        var totalCombined = existingCount + totalStaged;

        if (countBadge) {
          countBadge.textContent = totalStaged + ' media baru dipilih (Total: ' + totalCombined + '/' + maxAllowed + ')';
          countBadge.style.display = totalStaged > 0 ? 'inline-block' : 'none';
        }

        if (addMoreBtn) {
          addMoreBtn.style.display = (totalCombined < maxAllowed) ? 'inline-flex' : 'none';
        }

        previewContainer.innerHTML = '';
        if (totalStaged === 0) {
          if (wrapper) wrapper.style.display = 'none';
          return;
        }

        if (wrapper) wrapper.style.display = 'block';

        Array.from(dt.files).forEach(function(file, index) {
          var col = document.createElement('div');
          col.className = 'col-4 col-sm-3 col-md-2';

          var card = document.createElement('div');
          card.className = 'position-relative';
          card.style.cssText = 'aspect-ratio: 1/1; overflow: hidden; border: 1px solid var(--color-border); border-radius: 8px; background: #FFFFFF; box-shadow: var(--shadow-xs);';

          var isVid = isVideoFile(file);
          var mediaEl;
          if (isVid) {
            mediaEl = document.createElement('video');
            mediaEl.src = URL.createObjectURL(file);
            mediaEl.muted = true;
            mediaEl.playsInline = true;
            mediaEl.preload = 'metadata';
            mediaEl.style.cssText = 'width: 100%; height: 100%; object-fit: cover; background: #000;';
          } else {
            mediaEl = document.createElement('img');
            mediaEl.src = URL.createObjectURL(file);
            mediaEl.alt = file.name;
            mediaEl.style.cssText = 'width: 100%; height: 100%; object-fit: cover;';
          }

          var delBtn = document.createElement('button');
          delBtn.type = 'button';
          delBtn.className = 'btn btn-sm position-absolute top-0 end-0 m-1 d-flex align-items-center justify-content-center';
          delBtn.style.cssText = 'width: 22px; height: 22px; padding: 0; background: var(--color-accent); color: #FFFFFF; border: none; border-radius: 4px; box-shadow: var(--shadow-xs); cursor: pointer; line-height: 1;';
          delBtn.title = 'Hapus dari daftar unggah';
          delBtn.innerHTML = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="pointer-events: none; display: block;"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
          delBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            removeStagedPhoto(index);
          });

          var sizeBadge = document.createElement('div');
          sizeBadge.className = 'position-absolute bottom-0 start-0 end-0 p-1 text-truncate';
          sizeBadge.style.cssText = 'background: rgba(17,24,39,0.75); color: #fff; font-size: 0.65rem; font-family: var(--font-mono); font-weight: 600;';
          sizeBadge.textContent = file.size > 1048576 ? (file.size / 1048576).toFixed(1) + 'MB' : Math.round(file.size / 1024) + 'KB';

          card.appendChild(mediaEl);
          card.appendChild(delBtn);
          if (isVid) {
            var vidTag = document.createElement('span');
            vidTag.textContent = 'VIDEO';
            vidTag.style.cssText = 'position: absolute; top: 4px; left: 4px; background: rgba(15,20,25,0.78); color: #fff; font-size: 0.6rem; font-weight: 700; padding: 1px 5px; border-radius: 4px;';
            card.appendChild(vidTag);
          }
          card.appendChild(sizeBadge);
          col.appendChild(card);
          previewContainer.appendChild(col);
        });
      }

      function removeStagedPhoto(index) {
        var newDt = new DataTransfer();
        Array.from(dt.files).forEach(function(f, i) {
          if (i !== index) newDt.items.add(f);
        });
        dt = newDt;
        galleryInput.files = dt.files;
        updateUI();
      }

      function handleFiles(files) {
        var currentCombined = existingCount + dt.files.length;
        var availableSlots = maxAllowed - currentCombined;
        if (availableSlots <= 0) {
          alert('Maksimal ' + maxAllowed + ' media galeri tercapai.');
          return;
        }

        var toAdd = Array.from(files).slice(0, availableSlots);
        toAdd.forEach(function(file) {
          if (file.type.startsWith('image/') || isVideoFile(file)) {
            dt.items.add(file);
          }
        });

        galleryInput.files = dt.files;
        updateUI();
      }

      var tempPicker = document.createElement('input');
      tempPicker.type = 'file';
      tempPicker.accept = 'image/*,video/*,.mp4,.webm,.mov,.m4v,.ogv,.ogg,.avi,.mkv,.3gp,.wmv,.flv';
      tempPicker.multiple = true;
      tempPicker.style.display = 'none';
      document.body.appendChild(tempPicker);

      tempPicker.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
          handleFiles(this.files);
          this.value = '';
        }
      });

      if (dropZone) {
        dropZone.addEventListener('click', function() {
          tempPicker.click();
        });
        dropZone.addEventListener('dragover', function(e) {
          e.preventDefault();
          this.style.background = '#F3F4F6';
          this.style.borderColor = 'var(--color-accent)';
        });
        dropZone.addEventListener('dragleave', function() {
          this.style.background = 'var(--color-surface-subtle)';
          this.style.borderColor = 'var(--color-border)';
        });
        dropZone.addEventListener('drop', function(e) {
          e.preventDefault();
          this.style.background = 'var(--color-surface-subtle)';
          this.style.borderColor = 'var(--color-border)';
          if (e.dataTransfer && e.dataTransfer.files) {
            handleFiles(e.dataTransfer.files);
          }
        });
      }

      if (addMoreBtn) {
        addMoreBtn.addEventListener('click', function() {
          tempPicker.click();
        });
      }
    })();

    $(document).ready(function() {
      $('#description').summernote({
        placeholder: 'Tulis rincian deskripsi produk, aplikasi, spesifikasi detail, tabel pendukung, dll...',
        tabsize: 2,
        height: 280,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['insert', ['link', 'picture', 'video']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
          onImageUpload: function(files) {
            for (let i = 0; i < files.length; i++) {
              window.uploadSummernoteImage(files[i], this);
            }
          }
        }
      });
    });
    // Instant delete gallery item (tanpa tunggu tombol Simpan) memakai Swal
    (function() {
      if (window.gallery_instant_delete_bound) return;
      window.gallery_instant_delete_bound = true;

      function showNotice(icon, title, text) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            icon: icon,
            title: title,
            text: text,
            confirmButtonColor: '#b91c1c'
          });
        } else {
          alert(text || title);
        }
      }

      function executeDelete(url, path, btn, card) {
        btn.disabled = true;
        var tokenMeta = document.querySelector('meta[name="csrf-token"]');
        var tokenInput = document.querySelector('input[name="_token"]');
        var csrf = tokenMeta ? tokenMeta.getAttribute('content') : (tokenInput ? tokenInput.value : '');

        fetch(url, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ path: path })
        })
        .then(function(res) { return res.json().then(function(data) { return { ok: res.ok, data: data }; }); })
        .then(function(result) {
          if (result.ok && result.data.success) {
            if (card) card.remove();
            var titleEl = document.querySelector('.gallery-saved-count');
            if (titleEl && typeof result.data.remaining !== 'undefined') {
              titleEl.textContent = result.data.remaining;
            }
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'Terhapus',
                text: result.data.message || 'Media galeri berhasil dihapus.',
                timer: 1400,
                showConfirmButton: false
              });
            }
          } else {
            showNotice('error', 'Gagal Menghapus', (result.data && result.data.message) ? result.data.message : 'Gagal menghapus media.');
            btn.disabled = false;
          }
        })
        .catch(function() {
          showNotice('error', 'Kesalahan Jaringan', 'Terjadi kesalahan jaringan saat menghapus media.');
          btn.disabled = false;
        });
      }

      document.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-delete-gallery-item');
        if (!btn) return;
        e.preventDefault();

        var url = btn.getAttribute('data-url');
        var path = btn.getAttribute('data-path');
        var card = btn.closest('.col-4, .col-sm-3, .col-md-2');
        if (!url || !path) return;

        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Hapus media ini?',
            text: 'Media akan langsung dihapus dari galeri produk sekarang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b91c1c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
          }).then(function(res) {
            if (res.isConfirmed) {
              executeDelete(url, path, btn, card);
            }
          });
        } else if (confirm('Hapus media ini dari galeri sekarang?')) {
          executeDelete(url, path, btn, card);
        }
      });
    })();

    // Sistem kartu Galeri Produk (sama dengan Background Carousel Hero)
    (function() {
      if (window.product_gallery_cards_bound) return;
      window.product_gallery_cards_bound = true;

      var container = document.getElementById('product-gallery-container');
      var addBtn = document.getElementById('btn-add-product-media');
      var countLabel = document.getElementById('product-gallery-count-label');
      var galleryFilesInput = document.getElementById('gallery_files');
      var galleryUrlsInput = document.getElementById('gallery_urls');
      var maxItems = 10;

      if (!container) return;

      function isVideoUrl(url) {
        var clean = String(url || '').split('?')[0].split('#')[0].toLowerCase();
        return /\.(mp4|webm|mov|m4v|ogv|ogg|avi|mkv|3gp|wmv|flv)$/.test(clean);
      }

      function refreshBadges() {
        var items = container.querySelectorAll('.product-gallery-item');
        items.forEach(function(item, idx) {
          var badge = item.querySelector('.product-gallery-badge');
          if (badge) badge.textContent = 'Media #' + (idx + 1);
        });
        if (countLabel) countLabel.textContent = items.length;
      }

      function setPreview(item, src, isVid) {
        var box = item.querySelector('.product-gallery-preview-box');
        var status = item.querySelector('.product-gallery-status');
        if (!box) return;
        if (!src) {
          box.innerHTML = '<img src="{{ asset("images/placeholder.svg") }}" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">';
          if (status) {
            status.className = 'admin-badge admin-badge-muted product-gallery-status';
            status.textContent = 'Kosong';
          }
          return;
        }
        if (isVid) {
          box.innerHTML = '<video src="' + src + '" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;" muted loop playsinline preload="metadata"></video>';
          if (status) {
            status.className = 'admin-badge admin-badge-success product-gallery-status';
            status.textContent = 'Video';
          }
        } else {
          box.innerHTML = '<img src="' + src + '" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">';
          if (status) {
            status.className = 'admin-badge admin-badge-success product-gallery-status';
            status.textContent = 'Terisi';
          }
        }
      }

      if (addBtn) {
        addBtn.addEventListener('click', function() {
          var count = container.querySelectorAll('.product-gallery-item').length;
          if (count >= maxItems) {
            if (typeof Swal !== 'undefined') {
              Swal.fire({ icon: 'warning', title: 'Batas Tercapai', text: 'Maksimal ' + maxItems + ' media galeri per produk.', confirmButtonColor: '#b91c1c' });
            } else {
              alert('Maksimal ' + maxItems + ' media galeri per produk.');
            }
            return;
          }
          var uid = Date.now() + '_' + count;
          var col = document.createElement('div');
          col.className = 'col-md-6 col-lg-3 product-gallery-item';
          col.setAttribute('data-existing', '0');
          col.innerHTML = ''
            + '<div class="p-3 h-100 d-flex flex-column justify-content-between" style="background: var(--color-surface); border: 1px solid var(--color-border); border-radius: 8px;">'
            + '  <div>'
            + '    <div class="d-flex align-items-center justify-content-between mb-2 gap-1">'
            + '      <span class="admin-badge admin-badge-accent product-gallery-badge">Media #' + (count + 1) + '</span>'
            + '      <div class="d-flex align-items-center gap-1">'
            + '        <span class="admin-badge admin-badge-muted product-gallery-status">Kosong</span>'
            + '        <button type="button" class="admin-action-link delete btn-remove-new-gallery-item" title="Hapus Media" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px;">'
            + '          <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>'
            + '        </button>'
            + '      </div>'
            + '    </div>'
            + '    <div class="overflow-hidden mb-3 product-gallery-preview-box" style="aspect-ratio: 16/9; background: #111827; border: 1px solid var(--color-border); border-radius: 6px; position: relative;">'
            + '      <img src="{{ asset("images/placeholder.svg") }}" alt="Preview" class="w-100 h-100 product-gallery-preview" style="object-fit: cover;">'
            + '    </div>'
            + '    <div class="mb-2">'
            + '      <label for="product_media_file_' + uid + '" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Upload Gambar / Video</label>'
            + '      <input type="file" id="product_media_file_' + uid + '" class="form-control form-control-sm product-gallery-file" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg,.mp4,.mov,.webm,.m4v,.avi,.mkv">'
            + '    </div>'
            + '    <div>'
            + '      <label for="product_media_url_' + uid + '" class="form-label small fw-bold mb-1" style="color: var(--color-text-main);">Atau URL Gambar / Video</label>'
            + '      <input type="text" id="product_media_url_' + uid + '" class="form-control form-control-sm product-gallery-url" value="" placeholder="https://... (.jpg, .png, .mp4, .mov)">'
            + '    </div>'
            + '  </div>'
            + '</div>';
          container.appendChild(col);
          refreshBadges();
          if (typeof lucide !== 'undefined' && lucide.createIcons) {
            lucide.createIcons();
          }
        });
      }

      container.addEventListener('click', function(e) {
        var rmBtn = e.target.closest('.btn-remove-new-gallery-item');
        if (!rmBtn) return;
        var card = rmBtn.closest('.product-gallery-item');
        if (card) {
          card.remove();
          refreshBadges();
        }
      });

      container.addEventListener('change', function(e) {
        if (!e.target.classList.contains('product-gallery-file')) return;
        var file = e.target.files && e.target.files[0];
        var item = e.target.closest('.product-gallery-item');
        if (!file || !item) return;
        var objUrl = URL.createObjectURL(file);
        setPreview(item, objUrl, (file.type || '').startsWith('video/') || isVideoUrl(file.name));
      });

      container.addEventListener('input', function(e) {
        if (!e.target.classList.contains('product-gallery-url')) return;
        var item = e.target.closest('.product-gallery-item');
        var val = (e.target.value || '').trim();
        if (!item) return;
        setPreview(item, val, isVideoUrl(val));
      });

      var formEl = container.closest('form');
      if (formEl) {
        formEl.addEventListener('submit', function() {
          if (galleryFilesInput && typeof DataTransfer !== 'undefined') {
            var dt = new DataTransfer();
            container.querySelectorAll('.product-gallery-file').forEach(function(inp) {
              if (inp.files && inp.files[0]) {
                dt.items.add(inp.files[0]);
              }
            });
            galleryFilesInput.files = dt.files;
          }
          if (galleryUrlsInput) {
            var newUrls = [];
            container.querySelectorAll('.product-gallery-item').forEach(function(item) {
              var fileInp = item.querySelector('.product-gallery-file');
              if (fileInp && fileInp.files && fileInp.files[0]) return;
              var urlInp = item.querySelector('.product-gallery-url');
              if (!urlInp) return;
              var orig = (urlInp.getAttribute('data-original-path') || '').trim();
              var val = (urlInp.value || '').trim();
              if (val !== '' && val !== orig) {
                newUrls.push(val);
              }
            });
            galleryUrlsInput.value = newUrls.join(',');
          }
        });
      }
    })();
  </script>
@endsection
