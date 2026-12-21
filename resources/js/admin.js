/**
 * PROLABIOS Mockup - Admin JavaScript Entrypoint
 */

import * as bootstrap from 'bootstrap';
import Swal from 'sweetalert2';
import { createIcons, icons } from './lucide-icons.js';

// Expose bootstrap and Swal globally for admin scripts
window.bootstrap = bootstrap;
window.Swal = Swal;

// Export lucide to window so any dynamic admin script can call createIcons()
window.lucide = {
  createIcons: (options = {}) => createIcons({ icons, attrs: { 'stroke-width': 1.75 }, ...options }),
  icons
};

document.addEventListener('DOMContentLoaded', () => {
  window.lucide.createIcons();

  // Keyboard shortcut '/' to focus admin search input
  document.addEventListener('keydown', (e) => {
    const activeEl = document.activeElement;
    const isTyping = activeEl && (['INPUT', 'TEXTAREA', 'SELECT'].includes(activeEl.tagName) || activeEl.isContentEditable);

    if (e.key === '/' && !isTyping && !e.ctrlKey && !e.metaKey) {
      const searchInput = document.querySelector('.admin-search-input');
      if (searchInput) {
        e.preventDefault();
        searchInput.focus();
        if (typeof searchInput.select === 'function') searchInput.select();
      }
    }
  });
});


/**
 * Global Upload Progress Modal (SweetAlert2 + XHR)
 * Otomatis aktif untuk semua <form enctype="multipart/form-data"> yang punya file terpilih.
 * Tambahkan attribute data-no-progress pada <form> jika ingin melewati modal ini.
 */
function initGlobalUploadProgress() {
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (e.defaultPrevented) return;
    if (form.hasAttribute('data-no-progress')) return;
    if ((form.enctype || '').toLowerCase() !== 'multipart/form-data') return;

    const methodInput = form.querySelector('input[name="_method"]');
    if (methodInput && methodInput.value.toUpperCase() === 'DELETE') return;

    const fileInputs = Array.from(form.querySelectorAll('input[type="file"]'));
    const hasFiles = fileInputs.some((input) => input.files && input.files.length > 0);
    if (!hasFiles) return;

    e.preventDefault();

    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();
    const actionUrl = form.getAttribute('action') || window.location.href;
    const method = (form.getAttribute('method') || 'POST').toUpperCase();

    Swal.fire({
      title: 'Mengunggah File...',
      html: `
        <div style="margin-top: 8px;">
          <div style="width: 100%; height: 10px; background: #E5E7EB; border-radius: 999px; overflow: hidden;">
            <div id="swal-upload-bar" style="width: 0%; height: 100%; background: #B91C1C; transition: width 0.15s ease;"></div>
          </div>
          <div id="swal-upload-text" style="margin-top: 10px; font-size: 0.9rem; color: #4B5563;">
            Menyiapkan unggahan... 0%
          </div>
        </div>
      `,
      allowOutsideClick: false,
      allowEscapeKey: false,
      showConfirmButton: false,
    });

    const barEl = () => document.getElementById('swal-upload-bar');
    const textEl = () => document.getElementById('swal-upload-text');

    xhr.upload.addEventListener('progress', (event) => {
      if (!event.lengthComputable) return;
      const percent = Math.min(100, Math.round((event.loaded / event.total) * 100));
      if (barEl()) barEl().style.width = `${percent}%`;
      if (textEl()) {
        textEl().textContent = percent < 100
          ? `Mengunggah ke server... ${percent}%`
          : 'Memproses & menyimpan file di server...';
      }
    });

    xhr.addEventListener('load', () => {
      if (xhr.status >= 200 && xhr.status < 400) {
        if (barEl()) barEl().style.width = '100%';
        if (textEl()) textEl().textContent = 'Selesai! Memuat halaman...';

        // Reset dirty form warning sebelum pindah/render ulang halaman
        if (typeof window.__resetAdminFormDirty === 'function') {
          window.__resetAdminFormDirty();
        }

        // Ganti URL di address bar jika Laravel melakukan redirect
        if (xhr.responseURL && xhr.responseURL !== window.location.href) {
          window.history.replaceState(null, '', xhr.responseURL);
        }

        // Navigasi normal agar CSS, JS/Vite, Lucide icons, dan nonce CSP dimuat bersih
        window.location.assign(xhr.responseURL || window.location.href);
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Upload Gagal',
          text: `Terjadi kesalahan saat mengunggah (HTTP ${xhr.status}). Silakan coba lagi.`,
        });
      }
    });

    xhr.addEventListener('error', () => {
      Swal.fire({
        icon: 'error',
        title: 'Koneksi Terputus',
        text: 'Gagal terhubung ke server saat mengunggah file.',
      });
    });

    xhr.open(method, actionUrl, true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (csrf) xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
    xhr.send(formData);
  });
}

document.addEventListener('DOMContentLoaded', initGlobalUploadProgress);