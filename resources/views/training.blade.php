<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>In-House Training | Denpasar Institute</title>
    <meta name="description" content="Program In-House Training Denpasar Institute dengan waktu, tempat, dan materi pelatihan yang disesuaikan dengan kebutuhan perusahaan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={corePlugins:{preflight:false},theme:{extend:{fontFamily:{sans:['Poppins','sans-serif']}}}}</script>
    <style>
      html{scroll-behavior:smooth}
      body{margin:0;background:#f8fafc;font-family:'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif}
      /* preflight is off in the Tailwind config above, so restore the box model
         by hand instead of switching preflight back on, which would reset the
         margin and font sizing that app.css already sets. */
      *,*::before,*::after{box-sizing:border-box}
    </style>
</head>
<body class="antialiased">

<!-- NAV: same classes and markup as sop.blade.php, written inline. This page no
     longer loads the legacy partials. -->
<nav id="navbar" class="elegant-nav">
    <div class="elegant-nav-inner">
        <a href="/" class="nav-brand">
            <span class="nav-logo-wrap"><img src="{{ asset('images/logoDI.png') }}" alt="Denpasar Institute" class="nav-logo"></span>
            <span class="nav-brand-text">
                <span class="nav-brand-title">Denpasar Institute</span>
                <span class="nav-brand-sub">PUSAT KAJIAN PUBLIK · SEJAK 2017</span>
            </span>
        </a>
        <div class="nav-links-pill" id="navLinksPill">
            <a href="/" class="nav-link" data-label="Beranda">Beranda</a>
            <a href="/#tentang-kami" class="nav-link" data-label="Tentang">Tentang</a>
            <a href="/#berita-terkini" class="nav-link" data-label="Berita">Berita</a>
            <a href="/#program" class="nav-link active" data-label="Program">Program</a>
            <a href="/kolaborasi" class="nav-link" data-label="Kolaborasi">Kolaborasi</a>
        </div>
        <div class="nav-actions">
            <a href="/kolaborasi" class="nav-cta-elegant"><span>Konsultasi</span><span class="nav-cta-arrow">↗</span></a>
            <button id="navToggle" class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
                <span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span>
            </button>
        </div>
    </div>
    <div id="navMobile" class="nav-mobile">
        <a href="/" class="nav-mobile-link">Beranda</a>
        <a href="/#tentang-kami" class="nav-mobile-link">Tentang</a>
        <a href="/#berita-terkini" class="nav-mobile-link">Berita</a>
        <a href="/#program" class="nav-mobile-link active">Program</a>
        <a href="/kolaborasi" class="nav-mobile-link">Kolaborasi</a>
        <a href="/kolaborasi" class="nav-mobile-cta">Konsultasi ↗</a>
    </div>
</nav>

<!-- ===== HERO =====
     Same dark treatment as sop.blade.php. Previously this was the plain legacy
     layout: a repeated logo at full width above one wall of prose. The photo is
     a working session at a table, which is what an in-house training looks like. -->
<section class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-28 pb-10 sm:pb-12">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-7">
                <nav aria-label="Remah roti" class="flex flex-wrap items-center gap-2 text-[12px]">
                    <a href="/" class="text-slate-300 hover:text-white no-underline">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <a href="/#program" class="text-slate-300 hover:text-white no-underline">Program</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-white">In-House Training</span>
                </nav>

                <h1 class="m-0 mt-6 display-type display-type-xl text-white">
                    <span class="block">In-House</span>
                    <span class="block display-accent">Training</span>
                </h1>

                <div class="mt-6 w-20 h-[3px] bg-[#60A5FA]"></div>

                <p class="m-0 mt-6 text-slate-300 text-sm sm:text-[15px] leading-relaxed max-w-xl">
                    Waktu, tempat, dan materi pelatihan yang disesuaikan dengan permintaan
                    <span class="text-white font-medium">clients and partners.</span>
                </p>

                <p class="m-0 mt-4 text-slate-400 text-sm leading-relaxed max-w-xl">
                    Dilaksanakan di kantor Anda sendiri, jadi tidak ada yang harus meninggalkan
                    pekerjaan untuk ikut pelatihan.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                    <a href="/kolaborasi" class="inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">Ceritakan training need</a>
                    <a href="#keunggulan" class="text-sm font-semibold text-slate-300 no-underline hover:text-white transition-colors">Lihat keunggulan</a>
                </div>

                <dl class="mt-8 pt-6 border-t border-white/10 flex flex-wrap gap-x-10 gap-y-4 text-sm">
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Metode</dt>
                        <dd class="m-0 mt-1 text-slate-200">Need Analysis Survey</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Pengajar</dt>
                        <dd class="m-0 mt-1 text-slate-200">Akademisi dan praktisi</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Ukuran</dt>
                        <dd class="m-0 mt-1 text-slate-200">Acuan visi dan target</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                <figure class="m-0">
                    <img src="{{ asset('images/hero-7.png') }}" alt="Peserta training berdiskusi mengelilingi meja kerja" class="w-full h-56 sm:h-72 lg:h-80 object-cover rounded-2xl">
                    <figcaption class="m-0 mt-3 text-xs text-slate-400 leading-relaxed">
                        Sesi dijalankan di ruang kerja peserta sendiri, dengan materi yang disusun
                        dari kondisi perusahaan Anda.
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- ===== KEUNGGULAN =====
     Nine points, so a numbered two-column list. They were nine bullets in one
     long prose column, which reads as an undifferentiated block on a phone. -->
<section id="keunggulan" class="relative bg-[#f8fafc] border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="max-w-3xl">
            <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Keunggulan program</p>
            <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                Sembilan alasan program ini berjalan berbeda
            </h2>
            <p class="m-0 mt-4 text-slate-500 text-sm leading-relaxed">
                Denpasar Institute sebagai Lembaga Riset dan Pengembangan SDM menyelenggarakan
                program In-House Training dengan waktu, tempat, dan materi pelatihan yang
                disesuaikan dengan permintaan clients and partners. Program ini dilakukan
                berdasarkan Need Analysis Survey dan memiliki beberapa keunggulan dibandingkan
                program sejenis, karena:
            </p>
        </div>

        <ol class="m-0 mt-8 p-0 list-none grid sm:grid-cols-2 gap-x-10 sm:gap-x-14">
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">01</span>
                <span class="text-sm text-slate-600 leading-relaxed">Memfokuskan kualitas SDM yang menjadi eksekutor atas ide, rencana, dan kegiatan perusahaan</span>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">02</span>
                <span class="text-sm text-slate-600 leading-relaxed">Mengutamakan kenyamanan waktu dan tempat pelaksanaan sehingga efektif dan efisien bagi perusahaan</span>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">03</span>
                <span class="text-sm text-slate-600 leading-relaxed">Menyiapkan materi spesifik yang berkaitan langsung dengan bidang kerja tertentu</span>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">04</span>
                <span class="text-sm text-slate-600 leading-relaxed">Menciptakan interaksi antarpeserta untuk meningkatkan solidaritas tim</span>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">05</span>
                <span class="text-sm text-slate-600 leading-relaxed">Meningkatkan motivasi dan budaya belajar di kalangan peserta sehingga target perusahaan lebih mudah dicapai</span>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">06</span>
                <span class="text-sm text-slate-600 leading-relaxed">Mengutamakan outcome dibandingkan output dari program in-house training</span>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">07</span>
                <span class="text-sm text-slate-600 leading-relaxed">Bersifat acuan pada visi, misi, dan target perusahaan ketika melaksanakan program</span>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">08</span>
                <span class="text-sm text-slate-600 leading-relaxed">Menugaskan expert trainer dari kalangan akademisi dan praktisi</span>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">09</span>
                <span class="text-sm text-slate-600 leading-relaxed">Mengoptimalkan ketersediaan biaya dengan memanfaatkan resources yang dimiliki</span>
            </li>
        </ol>
    </div>
</section>

<!-- ===== OUTCOME VS OUTPUT =====
     Point 06 of the list above says outcome matters more than output. That is
     the argument the whole programme rests on, so it gets its own section
     rather than staying as the sixth bullet. -->
<section class="relative bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-5">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Yang diukur</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Outcome, bukan output
                </h2>
                <p class="m-0 mt-4 text-slate-600 text-sm leading-relaxed">
                    Perbedaannya sederhana: output adalah lembar kehadiran yang sudah
                    dibagikan, outcome adalah apa yang berubah di pekerjaan peserta tiga bulan
                    setelah sesi selesai.
                </p>
            </div>
            <div class="lg:col-span-7">
                <dl class="m-0 border-t border-slate-200">
                    <div class="py-4 border-b border-slate-200">
                        <dt class="text-[11px] font-semibold tracking-[0.08em] uppercase text-slate-400">Output</dt>
                        <dd class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                    Jam pelatihan yang terselesaikan, berkas yang dibagikan, sesi yang
                    berjalan sesuai jadwal.
                        </dd>
                    </div>
                    <div class="py-4 border-b border-slate-200">
                        <dt class="text-[11px] font-semibold tracking-[0.08em] uppercase text-slate-400">Outcome</dt>
                        <dd class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                            Cara peserta mengerjakan ide, rencana, dan kegiatan perusahaan setelah
                            pelatihan. Itu yang diukur bersama target perusahaan.
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

<!-- ===== PILIHAN PROGRAM =====
     Eight formats, so a two-column grid of short items rather than a single
     bulleted list. Each is a name, not a sentence. -->
<section id="pilihan" class="relative bg-[#f8fafc] border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-4">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Pilihan program</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Delapan format yang bisa dipilih
                </h2>
                <p class="m-0 mt-4 text-slate-500 text-sm leading-relaxed">
                    Format dipilih sesuai kebutuhan yang terpetakan pada tahap Need Analysis, bukan
                    dari daftar yang tersedia.
                </p>
            </div>

            <div class="lg:col-span-8">
                <ul class="m-0 p-0 list-none grid sm:grid-cols-2 gap-x-10">
                    <li class="py-3 border-t border-slate-200 text-sm text-slate-700 border-l-2 border-slate-200 pl-4">Cross Functional Training</li>
                    <li class="py-3 border-t border-slate-200 text-sm text-slate-700 border-l-2 border-slate-200 pl-4">Team Training</li>
                    <li class="py-3 border-t border-slate-200 text-sm text-slate-700 border-l-2 border-slate-200 pl-4">Creativity Training</li>
                    <li class="py-3 border-t border-slate-200 text-sm text-slate-700 border-l-2 border-slate-200 pl-4">Skill Training</li>
                    <li class="py-3 border-t border-slate-200 text-sm text-slate-700 border-l-2 border-slate-200 pl-4">Capacity Building</li>
                    <li class="py-3 border-t border-slate-200 text-sm text-slate-700 border-l-2 border-slate-200 pl-4">Outbound</li>
                    <li class="py-3 border-t border-slate-200 text-sm text-slate-700 border-l-2 border-slate-200 pl-4">Tailor-Made Program</li>
                    <li class="py-3 border-t border-slate-200 text-sm text-slate-700 border-l-2 border-slate-200 pl-4">Seminar dan Lokakarya SDM</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA =====
     Dark, to close the page the way the hero opened it. -->
<section id="kontak-ih" class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-300">Hubungi kami</p>
                <h2 class="m-0 mt-3 text-white font-bold text-[22px] sm:text-[26px] leading-tight">
                    Ceritakan training need perusahaan Anda
                </h2>
                <p class="m-0 mt-4 text-slate-300 text-sm leading-relaxed max-w-xl">
                    Mulai dari Need Analysis Survey. Dari situ kami petakan mana dari delapan
                    format di atas yang paling sesuai dengan kondisi tim Anda.
                </p>
                <a href="mailto:halo@denpasarinstitute.com" class="mt-6 inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">Konsultasi program</a>
            </div>
            <div class="lg:col-span-5">
                <ul class="m-0 p-0 list-none space-y-3">
                    <li>
                        <a href="mailto:halo@denpasarinstitute.com" class="flex items-center justify-between gap-4 rounded-xl bg-white/[0.06] border border-white/10 px-4 py-3 no-underline hover:bg-white/[0.12] transition-colors">
                            <span class="text-white text-sm font-medium">halo@denpasarinstitute.com</span>
                            <span class="text-slate-300 text-xs">Email</span>
                        </a>
                    </li>
                    <li>
                        <a href="tel:087865309966" class="flex items-center justify-between gap-4 rounded-xl bg-white/[0.06] border border-white/10 px-4 py-3 no-underline hover:bg-white/[0.12] transition-colors">
                            <span class="text-white text-sm font-medium">087865309966</span>
                            <span class="text-slate-300 text-xs">Telepon</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://maps.google.com/?q=Jl.+Genetri+IV+Tonja+Denpasar" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between gap-4 rounded-xl bg-white/[0.06] border border-white/10 px-4 py-3 no-underline hover:bg-white/[0.12] transition-colors">
                            <span class="text-white text-sm font-medium">Jl. Genetri IV, Tonja, Denpasar, Bali</span>
                            <span class="text-slate-300 text-xs">Peta</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER: same structure as sop.blade.php -->
<section class="relative overflow-hidden bg-[#020617] border-t border-white/10">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-6">
        <div class="lg:col-span-5">
            <div class="flex items-center gap-3">
                <div class="w-[52px] h-[52px] rounded-2xl bg-white flex items-center justify-center shadow-[0_8px_28px_rgba(37,99,235,.35)] shrink-0"><img src="{{ asset('images/logoDI.png') }}" alt="" class="w-9 h-9 object-contain"></div>
                <div>
                    <h3 class="m-0 text-white font-bold tracking-tight text-[15px] leading-none">DENPASAR INSTITUTE</h3>
                    <p class="m-0 mt-1 inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-[0.08em] uppercase" style="color:#8FC0F7">Pusat Kajian Publik - Sejak 2017</p>
                </div>
            </div>
            <p class="m-0 mt-4 text-slate-300 text-sm leading-relaxed max-w-md">Lembaga riset independen yang menghasilkan penelitian dan analisis kebijakan publik untuk mendukung pembangunan Indonesia yang berkelanjutan, berbasis data &amp; kolaborasi.</p>
            <div class="mt-5 flex gap-2.5">
                <a href="mailto:halo@denpasarinstitute.com" aria-label="Email" class="w-11 h-11 rounded-full bg-white/10 border border-white/15 flex items-center justify-center"><img src="{{ asset('images/email.svg') }}" alt="" aria-hidden="true" class="w-4 h-4 brightness-0 invert opacity-90"></a>
                <a href="https://wa.me/6287865309966?text=Halo%20Denpasar%20Institute%2C%20saya%20ingin%20menanyakan%20informasi%20lebih%20lanjut%20mengenai%20program%20dan%20layanan%20yang%20tersedia.%20Terima%20kasih." aria-label="WhatsApp" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-full bg-white/10 border border-white/15 flex items-center justify-center"><img src="{{ asset('images/phone.svg') }}" alt="" aria-hidden="true" class="w-4 h-4 brightness-0 invert opacity-90"></a>
            </div>
        </div>
        <div class="lg:col-span-2 lg:pl-4">
            <h2 class="m-0 mb-4 text-white font-bold text-sm tracking-wide">Navigasi</h2>
            <nav class="flex flex-col gap-2.5">
                <a href="/" class="text-slate-300 text-sm no-underline hover:text-white">Beranda</a>
                <a href="/#tentang-kami" class="text-slate-300 text-sm no-underline hover:text-white">Tentang</a>
                <a href="/#berita-terkini" class="text-slate-300 text-sm no-underline hover:text-white">Berita</a>
                <a href="/#program" class="text-slate-300 text-sm no-underline hover:text-white">Program Kami</a>
                <a href="/kolaborasi" class="text-slate-300 text-sm no-underline hover:text-white">Ajukan Kolaborasi</a>
            </nav>
        </div>
        <div class="lg:col-span-2">
            <h2 class="m-0 mb-4 text-white font-bold text-sm tracking-wide">Program</h2>
            <div class="flex flex-col gap-2 text-sm">
                <a href="/training" class="text-white font-semibold no-underline">In House Training</a>
                <a href="/sop" class="text-slate-300 no-underline hover:text-white">SOP</a>
                <a href="/interview" class="text-slate-300 no-underline hover:text-white">Interview Coaching</a>
                <a href="/diklat" class="text-slate-300 no-underline hover:text-white">Diklat Jabatan</a>
            </div>
        </div>
        <div class="lg:col-span-3">
            <h2 class="m-0 mb-4 text-white font-bold text-sm tracking-wide">Kontak Kami</h2>
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/[0.06] border border-white/10"><div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center shrink-0"><img src="{{ asset('images/location.svg') }}" alt="" class="w-4 h-4" style="filter: invert(28%) sepia(98%) saturate(2200%) hue-rotate(210deg);"></div><div><p class="m-0 text-[11px] font-semibold tracking-[0.08em] uppercase text-slate-300 leading-none">Alamat</p><p class="m-0 mt-1 text-sm font-medium text-white leading-tight">Jl. Genetri IV, Tonja - Denpasar, Bali</p></div></div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/[0.06] border border-white/10"><div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center shrink-0"><img src="{{ asset('images/phone.svg') }}" alt="" class="w-4 h-4" style="filter: invert(28%) sepia(98%) saturate(2200%) hue-rotate(210deg);"></div><div><p class="m-0 text-[11px] font-semibold tracking-[0.08em] uppercase text-slate-300 leading-none">WhatsApp</p><a href="https://wa.me/6287865309966?text=Halo%20Denpasar%20Institute%2C%20saya%20ingin%20menanyakan%20informasi%20lebih%20lanjut%20mengenai%20program%20dan%20layanan%20yang%20tersedia.%20Terima%20kasih." target="_blank" rel="noopener noreferrer" class="m-0 mt-1 inline-block text-sm font-medium text-white leading-tight">087865309966</a></div></div>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-white/[0.06] border border-white/10"><div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center shrink-0"><img src="{{ asset('images/email.svg') }}" alt="" class="w-4 h-4" style="filter: invert(28%) sepia(98%) saturate(2200%) hue-rotate(210deg);"></div><div><p class="m-0 text-[11px] font-semibold tracking-[0.08em] uppercase text-slate-300 leading-none">Email</p><p class="m-0 mt-1 text-sm font-medium text-white leading-tight">halo@denpasarinstitute.com</p></div></div>
            </div>
        </div>
    </div>
    <div class="relative border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="m-0 text-xs text-slate-400 text-center sm:text-left">&copy; <span id="footerYear"></span> Denpasar Institute &middot; Pusat Kajian Publik. All rights reserved.</p>
        </div>
    </div>
</section>

<script>
document.getElementById('footerYear').textContent=new Date().getFullYear();
const navbar=document.getElementById('navbar');
const toggle=document.getElementById('navToggle');
const mobile=document.getElementById('navMobile');
if(toggle&&mobile){
  toggle.addEventListener('click',()=>{const o=mobile.classList.toggle('open');toggle.setAttribute('aria-expanded',o?'true':'false');document.body.style.overflow=o?'hidden':'';});
  mobile.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{mobile.classList.remove('open');toggle.setAttribute('aria-expanded','false');document.body.style.overflow='';}));
  document.addEventListener('click',e=>{if(!navbar.contains(e.target)&&mobile.classList.contains('open')){mobile.classList.remove('open');toggle.setAttribute('aria-expanded','false');document.body.style.overflow='';}});
  document.addEventListener('keydown',e=>{if(e.key==='Escape'&&mobile.classList.contains('open')){mobile.classList.remove('open');toggle.setAttribute('aria-expanded','false');document.body.style.overflow='';toggle.focus();}});
}
window.addEventListener('scroll',()=>{if(!navbar)return;if(window.scrollY>12)navbar.classList.add('scrolled');else navbar.classList.remove('scrolled');},{passive:true});
</script>
</body>
</html>
