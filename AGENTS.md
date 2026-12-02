<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>
---

## Standar Arsitektur & Keamanan Web Jasa Jahit Custom

1. **Controller Harus Ramping:** Controller hanya boleh menerima request, memanggil Service, dan mengembalikan view/redirect. Jangan menaruh logika upload file atau query rumit langsung di Controller.
2. **Validasi Terpisah (`FormRequest`):** Semua validasi input form Admin (judul baju, kategori, jenis kain, deskripsi, dan validasi file foto) wajib dipisahkan ke kelas `FormRequest` di `app/Http/Requests/`.
3. **Logika Bisnis & Upload File di `Service`:** Proses simpan, ubah (termasuk mengganti foto lama), dan hapus data serta foto baju hasil jahitan di penyimpanan publik wajib ditempatkan di dalam `app/Services/` (misalnya `PortfolioService`).
4. **Keamanan Halaman Admin:** Seluruh rute kelola karya (tambah, edit, hapus) wajib dilindungi middleware `auth`. Konfigurasi nomor WhatsApp wajib selalu diambil melalui `config()` (bukan `env()` langsung di dalam Controller/Blade).
5. **Performa Galeri Karya:** Pada halaman Galeri Karya dan Beranda, wajib gunakan *eager loading* `with('category')` untuk mencegah N+1 query dan gunakan `paginate()` agar halaman tetap ringan saat koleksi baju bertambah banyak.
6. **Keamanan Data:** Relasi antara tabel baju dan kategori wajib memakai `foreignId()->constrained()`, dan tabel utama karya jahitan disarankan memakai `softDeletes()` agar data tidak hilang permanen jika terhapus tidak sengaja.