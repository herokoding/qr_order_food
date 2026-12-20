# Dine-in QR — Aplikasi Pemesanan Makanan

Aplikasi pemesanan makanan berbasis QRIS untuk resto/kantin, dibangun dengan **CodeIgniter 3** dan dijalankan menggunakan **Podman Compose** (PHP-FPM + nginx + MariaDB).

## Teknologi

| Komponen | Versi |
|---|---|
| PHP | 7.4 (FPM) |
| Framework | CodeIgniter 3 |
| Web server | nginx 1.21 (Alpine) |
| Database | MariaDB 10.11 |
| Container | Podman + Compose |

## Struktur direktori

```
.
├── compose.yaml      # 3 service: dine-db, php, nginx
├── Containerfile     # image PHP-FPM & nginx (multi-stage)
├── .dockerignore
├── README.md
└── src/              # aplikasi CodeIgniter, di-bind-mount ke /var/www/html
    ├── application/
    ├── assets/
    ├── system/
    ├── vendor/       # dependency dev; tidak dipakai saat runtime
    ├── dine-in.sql   # schema + data awal, di-import otomatis
    ├── composer.json
    └── index.php
```

## Menjalankan

Prasyarat: Podman terpasang dan provider compose tersedia (`podman compose version`).

```powershell
podman compose up -d --build
```

Aplikasi: **http://localhost:8081**

Cek status container:

```powershell
podman ps --format '{{.Names}} | {{.Status}} | {{.Ports}}'
podman compose logs -f nginx
```

## Service dan network

| Service | Nama container | Network | Keterangan |
|---|---|---|---|
| `dine-db` | `dine-in-db` | `dine-in-net` | MariaDB; data di volume `dine-in-qr_dine-in-dbdata` |
| `php` | `dine-in-php` | `dine-in-net`, `dbnet` | PHP-FPM, listen `9000` |
| `nginx` | `dine-in-nginx` | `dine-in-net` | Port host `8081:80` |

`dbnet` adalah network eksternal `shared-db` (opsional, untuk berbagi server DB dengan proyek lain). Aplikasi terhubung ke database memakai hostname **`dine-db`**, seperti tertera di `src/application/config/database.php`.

## Database

Saat volume masih kosong, MariaDB otomatis mengeksekusi `src/dine-in.sql` melalui `/docker-entrypoint-initdb.d/00-init.sql`: membuat database `dine_in_qr`, **9 tabel**, dan data awal (menu, tenant, role, user, dll.).

Kredensial bawaan di `compose.yaml` **hanya placeholder**:

- user: `dine_user`
- password: `dine_secret`
- root password: `dine_root_secret`

**Ganti sebelum produksi.** Jangan pernah menyimpan password asli di repository publik.

Membuat backup / dump terbaru:

```powershell
podman exec dine-in-db mariadb-dump -uroot -pdine_root_secret dine_in_qr > src\dine-in.sql
```

Import ulang dari awal (**menghapus seluruh data di volume**):

```powershell
podman compose down -v
podman compose up -d --build
```

## Konfigurasi penting

- `src/application/config/config.php` — `base_url` dihitung otomatis dari `HTTP_HOST` + `SCRIPT_NAME`, `index_page` kosong, environment default `development` (bisa diubah lewat variabel `CI_ENV`).
- `sess_save_path` = `/tmp/ci3-sessions/`. Session sengaja disimpan di filesystem dalam container, **bukan** di bind-mount Windows, karena CodeIgniter memanggil `chmod()` pada file session yang tidak didukung NTFS. Dampaknya: session hilang saat container PHP dibuat ulang.
- nginx **mengabaikan `.htaccess`**; rewrite ditangani oleh `try_files` di `Containerfile`. Aplikasi dilayani di root `/`, bukan `/dine-in-qr/`.
- Zona waktu `Asia/Jakarta` diterapkan di PHP-FPM (`date.timezone`) dan container database.
- QRIS diambil dari `https://api.qrserver.com` oleh **browser**, jadi memerlukan koneksi internet dari sisi client (bukan dari server).

## Perintah umum

```powershell
podman compose up -d --build          # jalankan / rebuild
podman compose down                   # stop (volume database tetap ada)
podman compose restart                # restart semua service
podman compose logs -f php            # log PHP-FPM
podman exec -it dine-in-db mariadb -uroot -pdine_root_secret dine_in_qr
```

## Troubleshooting

| Gejala | Penyebab / solusi |
|---|---|
| Port `8081` bentrok | Ubah `"8081:80"` di `compose.yaml`, lalu `podman compose up -d --force-recreate nginx` |
| `chmod(): Operation not permitted` | Jangan arahkan session ke folder di `src/` (bind-mount Windows). Gunakan `/tmp` seperti konfigurasi bawaan |
| `mkdir(): Invalid path` / error session | Pastikan `sess_save_path` tidak kosong |
| `502 Bad Gateway` | Pastikan php dan nginx satu network, dan `listen = 9000` ada di `www.conf` |
| Database kosong | Init SQL hanya berjalan saat volume kosong. Gunakan perintah dump/import manual di atas |
| Upload gambar gagal | Pastikan `src/assets/uploads/menus/` bisa ditulis oleh `www-data` |

## Catatan keamanan

Sebelum dipakai di produksi:

1. Ganti seluruh password di `compose.yaml` dan `database.php`.
2. Sanitize data demo di `dine-in.sql` (email, nomor telepon, hash password) karena repository ini bersifat publik.
3. Set `CI_ENV=production` dan nonaktifkan `db_debug`.
4. Pasang HTTPS / reverse proxy di depan nginx jika diakses dari internet.

## Lisensi

MIT.
