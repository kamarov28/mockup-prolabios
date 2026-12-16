# 10. Deployment Domainesia (Git Version Control)

Dokumen ini melengkapi `docs/09-deployment-guide.md` untuk kondisi server **Domainesia tanpa akses terminal**. Deployment memanfaatkan fitur **Git Version Control** di cPanel dan file `.cpanel.yml` di root repo.

## Alur deploy

1. Push ke branch `main` di GitHub.
2. GitHub Actions menjalankan job `test` (PHPUnit, Pint, PHPStan).
3. Jika `test` hijau, job `build-and-commit` menjalankan `npm run build` dan meng-commit `public/build` ke `main` (pesan commit `build: compile production assets [skip ci]`).
4. Domainesia Git Version Control menarik perubahan dari `main` ke `$DEPLOYPATH` (`/home/prolabios/dev.prolabios.com`).
5. `.cpanel.yml` membersihkan cache:
   - `bootstrap/cache/config.php`
   - `bootstrap/cache/routes-v7.php`
   - `storage/framework/cache/data/*`

## Yang tidak bisa dijalankan di server (tanpa terminal)

- `composer install`
- `npm ci` / `npm run build`
- `php artisan migrate --force`
- `php artisan config:cache` / `route:cache` / `view:cache`
- `php artisan queue:restart`
- `bash deploy/release.sh`

Perubahan dependency (`composer.json` / `composer.lock`) dan migrasi harus disiapkan di lokal/staging lalu di-commit. Untuk migrasi di produksi tanpa terminal, gunakan route admin `POST /admin/system/migrate` (gate `manage-system`) atau minta bantuan support Domainesia / cron job satu kali.

## Kapan perlu `public-build.tar.gz`

Normalnya tidak perlu, karena `public/build` sudah di-commit oleh GitHub Actions. `public-build.tar.gz` hanya dipakai jika:
- workflow CI gagal / dinonaktifkan, atau
- aset perlu diunggah manual lewat File Manager cPanel.

## Checklist pasca-deploy (Domainesia)

- [ ] `curl -sS https://<domain>/health` -> status sehat, DB connected
- [ ] Buka beranda, `/produk`, `/sektor`
- [ ] Cek `/sitemap.xml` dan `/robots.txt`
- [ ] Submit RFQ uji coba (cart -> checkout -> success) dan cek email / `failed_jobs`
- [ ] Login admin dan cek halaman utama admin
- [ ] Pastikan `.env` di server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai domain