# Hosting Gratis — Render (project laravelstudy)

Website ini bisa dihosting **gratis selamanya** di [Render](https://render.com) tanpa
kartu kredit, dan bisa dibuka dari HP siapa pun — komputer tidak perlu menyala.

- **Biaya:** gratis (0.1 CPU / 512 MB RAM)
- **Wilayah:** Singapore (dekat dengan Indonesia)
- **Cara kerja:** setiap kali kamu `git push`, Render otomatis build ulang situsnya

---

## Prasyarat

1. **Akun GitHub** — sudah punya (`ramadityaade97-maker`).
2. **Akun Render** — gratis, daftar di <https://dashboard.render.com/register>
   (bisa langsung memakai akun GitHub, tanpa kartu kredit).

---

## Langkah 1 — Pastikan kode sudah terpush ke GitHub

Buka <https://github.com/ramadityaade97-maker/pengembangan-sdm> — pastikan file
`Dockerfile` dan `render.yaml` sudah ada di sana.

Kalau belum, jalankan dari folder project:

```bash
git add .
git commit -m "Siapkan deploy gratis di Render"
git push origin main
```

## Langkah 2 — Pasang Blueprint di Render

**Cara termudah — sekali klik:**

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/ramadityaade97-maker/pengembangan-sdm)

Klik tombol di atas (atau di README repository), login ke Render, lalu ikuti
alurnya. Render membaca `render.yaml` otomatis dan menanyakan **3 nilai** — isi
sesuai tabel di bawah. Setelah itu klik **Apply / Deploy** dan tunggu build
selesai (3–5 menit).

<details>
<summary><b>Cara manual</b> (kalau tombol di atas tidak dipakai)</summary>

1. Login ke <https://dashboard.render.com>.
2. Klik **New → Blueprint**.
3. Hubungkan akun GitHub, lalu pilih repository
   **`ramadityaade97-maker/pengembangan-sdm`**.
4. Render akan membaca `render.yaml` dan menanyakan **3 nilai** — isi sesuai tabel di bawah.
5. Klik **Apply**. Tunggu build selesai (biasanya 3–5 menit).

</details>

**3 nilai yang diminta:**

| Variabel | Nilai yang diminta |
| --- | --- |
| `APP_KEY` | Salin baris `APP_KEY=...` dari file `.env` project (atau jalankan `php artisan key:generate --show`) |
| `INBOX_EMAIL` | `admin@denpasarinstitute.test` (ganti sesuai keinginan) |
| `INBOX_PASSWORD` | `DenpasarInstitute2026` — **minimal 12 karakter** |

> Catatan: `APP_KEY` tidak ditulis ke repository supaya tidak bocor ke publik.
> Repository ini bersifat **public**, jadi jangan pernah menaruh `.env` di dalamnya.

## Langkah 3 — Ambil link website

Setelah build sukses, Render memberi URL permanen, kira-kira:

```
https://laravelstudy-xxxx.onrender.com
```

(Kata `xxxx` bisa berbeda tergantung ketersediaan nama.)

**Kirimkan URL ini** agar link pada presentasi (`README.md` bagian *Akses Website*
dan section **7.1 Gambaran Umum Proyek**) bisa diganti dari link tunnel sementara
menjadi link permanen.

## Langkah 4 — Uji

- Buka halaman utama → navbar harus tampil normal (CSS memakai `https://`).
- Buka `/up` → harus membalas `OK`.
- Buka `/login` → login inbox dengan `INBOX_EMAIL` & `INBOX_PASSWORD`.
- Buka `/kolaborasi` → kirim formulir uji, lalu cek muncul di `/pengajuan`.

---

## Batasan paket gratis (penting!)

| Keterangan | Dampak |
| --- | --- |
| **Sleep setelah 15 menit tanpa kunjungan** | Pengunjung pertama menunggu **±60 detik** situs menyala. Setelah itu normal. |
| **Disk sementara** | Data SQLite (data formulir kolaborasi) **hilang** saat redeploy/sleep, lalu dibuat ulang otomatis (migrasi jalan sendiri tiap hidup). |
| **750 jam/bulan** | Cukup untuk 1 situs selama tidak dipakai 24/7 penuh (sleep tidak dihitung). |
| **Tanpa shell/SSH** | Perintah artisan dijalankan otomatis oleh `scripts/00-laravel-deploy.sh`. |

**Tips:** pasang monitor gratis di <https://uptimerobot.com> (5 menit sekali) ke URL
Render agar situs tidak pernah sleep — cocok saat hari presentasi.

---

## Mengubah isi website

```bash
git add .
git commit -m "Perbarui isi website"
git push origin main
```

Render otomatis build ulang (auto deploy). Selesai — tidak perlu sentuh dashboard.

---

## Troubleshooting

| Gejala | Solusi |
| --- | --- |
| Build gagal | Buka **Logs** di dashboard Render, cari baris merah. Umumnya masalah ekstensi PHP/composer. |
| Situs 404 semua | Cek `APP_ENV=production` dan health check `/up`. |
| CSS/gambar tidak muncul (abu-abu) | Pastikan `bootstrap/app.php` berisi `$middleware->trustProxies(at: '*');` dan `AppServiceProvider` memaksa `https` di production. |
| Login ditolak | Kata sandi minimal **12 karakter**; cek `INBOX_EMAIL`/`INBOX_PASSWORD` di **Environment** dashboard. |
| Error "No application encryption key" | `APP_KEY` belum diisi di Environment. |
| Lupa nilai `APP_KEY` | Ambil ulang: `php artisan key:generate --show` atau salin baris `APP_KEY=` dari file `.env`. |
