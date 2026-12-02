# Denpasar Institute — Pusat Kajian Publik

Website profile lembaga yang dibangun dengan **Laravel**.

## Hosting gratis (GitHub Pages)

**Link publik:** https://ramadityaade97-maker.github.io/pengembangan-sdm/

Versi statis siap-hosting ada di folder [`docs/`](docs) dan bisa dibuka dari HP
tanpa server menyala. Aktifkan sekali di GitHub:

**Settings → Pages → Build and deployment → Source: Deploy from a branch →
Branch: `main`, folder `/docs` → Save.**

Formulir kolaborasi pada versi statis dikirim melalui FormSubmit ke
`halo@denpasarinstitute.com`. Pada pengiriman pertama, buka email verifikasi dari
FormSubmit agar pengajuan berikutnya masuk.

### Memperbarui situs setelah isi diubah

```powershell
# Terminal 1: biarkan server lokal berjalan
php artisan serve

# Terminal 2: ekspor ulang HTML + aset ke folder docs/
powershell -ExecutionPolicy Bypass -File scripts\export-static.ps1

git add docs
git commit -m "Perbarui situs statis"
git push origin main
```

> Halaman login dan inbox `/pengajuan` tidak ikut diekspor karena membutuhkan
> server PHP dan database. Keduanya tetap tersedia saat menjalankan project secara
> lokal atau memakai hosting Laravel seperti Render.

## Alternatif: Render (aplikasi Laravel penuh)

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/ramadityaade97-maker/pengembangan-sdm)

Render menjalankan aplikasi Laravel lengkap (termasuk formulir dan inbox), tetapi
sebagian akun diminta menambahkan kartu untuk verifikasi pembayaran. Jika tidak
ingin menambahkan kartu, gunakan GitHub Pages di atas.

> Panduan Render lengkap: [**DEPLOY.md**](DEPLOY.md)

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
