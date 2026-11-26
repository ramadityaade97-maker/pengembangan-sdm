<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diklat Jabatan: Leadership Development | Denpasar Institute</title>
    <meta name="description" content="Diklat Kepemimpinan Level 1 & 2 untuk pejabat pemerintah dan swasta: self mastery, diagnosa perubahan, inovasi, tim efektif, proyek perubahan.">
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

<!-- NAV: same classes and markup as sop.blade.php, written inline. Kept
     identical apart from the CTA label and the active link. -->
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
            <a href="/kolaborasi" class="nav-cta-elegant"><span>Konsultasi Diklat</span><span class="nav-cta-arrow">↗</span></a>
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
        <a href="/kolaborasi" class="nav-mobile-cta">Konsultasi Diklat ↗</a>
    </div>
</nav>

<!-- ===== HERO =====
     Same dark treatment as sop.blade.php. What was here before was the densest
     decoration of the four pages: two radial gradients, a blurred blob behind a
     floating card, a gradient top-rule on that card, a gradient on each of its
     three rows, and three capsule chips. The curriculum now sits in the right
     column as a plain list, where it can be read instead of admired. -->
<section class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-28 pb-10 sm:pb-12">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-7">
                <nav aria-label="Remah roti" class="flex flex-wrap items-center gap-2 text-[12px]">
                    <a href="/" class="text-slate-300 hover:text-white no-underline">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <a href="/#program" class="text-slate-300 hover:text-white no-underline">Program</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-white">Diklat Jabatan</span>
                </nav>

                <p class="m-0 mt-6 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-300">Leadership Development</p>

                <h1 class="m-0 mt-3 display-type display-type-xl text-white">
                    <span class="block">Diklat</span>
                    <span class="block display-accent">Jabatan</span>
                </h1>

                <div class="mt-6 w-20 h-[3px] bg-[#60A5FA]"></div>

                <p class="m-0 mt-6 text-slate-300 text-sm sm:text-[15px] leading-relaxed max-w-xl">
                    Diklat kepemimpinan untuk meningkatkan kompetensi pejabat di lembaga pemerintah
                    dan swasta, dari <span class="text-white font-medium">taktikal hingga stratejik</span>,
                    berbasis proyek perubahan nyata.
                </p>

                <p class="m-0 mt-4 text-slate-400 text-sm leading-relaxed max-w-xl">
                    Kurikulum dirancang tailor-made sesuai kebutuhan klien. Fokus dan durasi dapat
                    disesuaikan untuk efektivitas dan efisiensi.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                    <a href="#level" class="inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">Lihat level &amp; kompetensi</a>
                    <a href="#kurikulum" class="text-sm font-semibold text-slate-300 no-underline hover:text-white transition-colors">Lihat kurikulum</a>
                </div>

                <dl class="mt-8 pt-6 border-t border-white/10 flex flex-wrap gap-x-10 gap-y-4 text-sm">
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Level</dt>
                        <dd class="m-0 mt-1 text-slate-200">1 &amp; 2, taktikal dan stratejik</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Agenda</dt>
                        <dd class="m-0 mt-1 text-slate-200">Lima pokok, enam penunjang</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Outcome</dt>
                        <dd class="m-0 mt-1 text-slate-200">Proyek perubahan</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                <figure class="m-0">
                    <img src="{{ asset('images/hero-4.png') }}" alt="Pelatihan kepemimpinan untuk pejabat" class="w-full h-56 sm:h-72 lg:h-80 object-cover rounded-2xl">
                    <figcaption class="m-0 mt-3 text-xs text-slate-400 leading-relaxed">
                        Setiap sesi berakhir dengan proyek perubahan peserta, dipresentasikan
                        lalu dievaluasi bersama.
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- ===== TENTANG PROGRAM =====
     Two columns. The left states what the programme is; the right answers the
     question an agency actually asks first, which is whether this is for them. -->
<section class="relative bg-[#f8fafc] border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Tentang program</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Diklat yang berorientasi pada dampak, bukan sekadar sertifikat
                </h2>
                <p class="m-0 mt-4 text-slate-600 text-sm leading-relaxed">
                    Denpasar Institute membuka program diklat kepemimpinan untuk meningkatkan
                    kompetensi kepemimpinan pejabat di lembaga pemerintah dan swasta. Kurikulum
                    dirancang tailor-made sesuai kebutuhan klien demi efektivitas dan efisiensi.
                </p>

                <dl class="m-0 mt-6 border-t border-slate-200">
                    <div class="py-4 border-b border-slate-200">
                        <dt class="font-bold text-slate-900 text-sm">Mata diklat pokok</dt>
                        <dd class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Self mastery, diagnosa perubahan, inovasi, tim efektif, proyek perubahan.</dd>
                    </div>
                    <div class="py-4 border-b border-slate-200">
                        <dt class="font-bold text-slate-900 text-sm">Mata diklat penunjang</dt>
                        <dd class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Orientasi, pembimbingan, evaluasi, lokakarya penguatan kompetensi bidang tugas.</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                <h2 class="m-0 text-slate-900 font-bold text-[18px] leading-tight">Cocok untuk</h2>
                <ul class="m-0 mt-6 p-0 list-none border-t border-slate-200">
                    <li class="py-4 border-b border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-7 shrink-0">01</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Pejabat eselon dan manajer</span> yang memimpin unit atau departemen.
                        </span>
                    </li>
                    <li class="py-4 border-b border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-7 shrink-0">02</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Instansi pemerintah dan BUMN</span> untuk penguatan reformasi birokrasi.
                        </span>
                    </li>
                    <li class="py-4 border-b border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-7 shrink-0">03</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Korporasi swasta</span>, dengan pipeline leadership dan succession.
                        </span>
                    </li>
                </ul>
                <p class="m-0 mt-6 text-sm text-slate-500 leading-relaxed">
                    Tailor-made, fokus program disesuaikan permintaan klien.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== LEVEL =====
     Two tracks side by side. They were two cards of identical construction; the
     second one happened to be dark and carried three extra shadows, which made it
     read as "recommended" without saying so. Here they are the same object twice,
     labelled by what the level actually changes. -->
<section id="level" class="relative bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="max-w-3xl">
            <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Jenjang diklat</p>
            <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                Level 1 taktikal, level 2 taktikal dan stratejik
            </h2>
            <p class="m-0 mt-4 text-slate-500 text-sm leading-relaxed">
                Pilih jenjang sesuai peran. Keduanya bermuara pada proyek perubahan yang
                dipresentasikan dan dievaluasi.
            </p>
        </div>

        <div class="mt-8 grid lg:grid-cols-2 gap-8 lg:gap-12">
            <div class="pt-6 border-t-2 border-blue-600">
                <h3 class="m-0 font-bold text-slate-900 text-[17px]">Level 1, taktikal</h3>
                <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                    Fokus pada eksekusi: menerjemahkan visi menjadi program yang efektif dan
                    efisien di level unit.
                </p>
                <ol class="m-0 mt-6 p-0 list-none">
                    <li class="py-3 border-t border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-6 shrink-0">1</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Integritas dan etika publik</span>, yaitu karakter, kepatuhan regulasi, tanggung jawab memimpin unit.
                        </span>
                    </li>
                    <li class="py-3 border-t border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-6 shrink-0">2</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Menjabarkan visi dan misi</span> secara implementatif ke rencana kerja dan indikator.
                        </span>
                    </li>
                    <li class="py-3 border-t border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-6 shrink-0">3</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Kolaborasi internal dan eksternal</span> untuk efektivitas dan efisiensi program.
                        </span>
                    </li>
                </ol>
            </div>

            <div class="pt-6 border-t-2 border-slate-900">
                <h3 class="m-0 font-bold text-slate-900 text-[17px]">Level 2, taktikal dan stratejik</h3>
                <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                    Naik kelas: merumuskan strategi kebijakan dan inovasi agar organisasi
                    lebih adaptif.
                </p>
                <ol class="m-0 mt-6 p-0 list-none">
                    <li class="py-3 border-t border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-6 shrink-0">1</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Integritas sesuai kepentingan pemerintah atau perusahaan</span>, etika dan akuntabilitas pada skala organisasi.
                        </span>
                    </li>
                    <li class="py-3 border-t border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-6 shrink-0">2</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Merumuskan strategi kebijakan</span> yang efektif untuk mewujudkan visi organisasi.
                        </span>
                    </li>
                    <li class="py-3 border-t border-slate-200 flex gap-4">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-6 shrink-0">3</span>
                        <span class="text-sm text-slate-600 leading-relaxed">
                            <span class="text-slate-900 font-bold">Inovasi bidang tugas</span> guna mewujudkan strategi yang lebih efektif dan efisien.
                        </span>
                    </li>
                </ol>
                <p class="m-0 mt-6 text-sm text-slate-500 leading-relaxed">
                    Direkomendasikan untuk pejabat yang menyiapkan portofolio kebijakan dan
                    inovasi lintas unit.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== KURIKULUM =====
     Five numbered items in one column beside six shorter ones. The two groups
     have different shapes because they are different sizes: five requires
     reading in order, six is a set to scan. -->
<section id="kurikulum" class="relative bg-[#f8fafc] border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-6">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Kurikulum inti</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[20px] sm:text-[22px] leading-tight">
                    Lima agenda pokok
                </h2>
                <ol class="m-0 mt-6 p-0 list-none">
                <li class="py-3 border-t border-slate-200 flex gap-5">
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Self Mastery</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Penguasaan diri, integritas, etika publik.</p>
                        </div>
                    </li>
                    <li class="py-3 border-t border-slate-200 flex gap-5">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-7 shrink-0">02</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Diagnosa Perubahan</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Analisis isu, stakeholder, dan peluang.</p>
                        </div>
                    </li>
                    <li class="py-3 border-t border-slate-200 flex gap-5">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-7 shrink-0">03</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Inovasi</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Gagasan baru yang implementatif.</p>
                        </div>
                    </li>
                    <li class="py-3 border-t border-slate-200 flex gap-5">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-7 shrink-0">04</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Tim Efektif</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Kolaborasi kepemimpinan tim.</p>
                        </div>
                    </li>
                    <li class="py-3 border-t border-slate-200 flex gap-5">
                        <span class="text-[11px] font-bold text-blue-600 pt-1 w-7 shrink-0">05</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Proyek Perubahan</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Implementasi dan evaluasi dampak.</p>
                        </div>
                    </li>
                </ol>
            </div>

            <div class="lg:col-span-6">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Pendampingan</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[20px] sm:text-[22px] leading-tight">
                    Enam komponen penunjang
                </h2>
                <ul class="m-0 mt-6 p-0 list-none grid sm:grid-cols-2 gap-x-8">
                    <li class="py-3 border-t border-slate-200">
                        <h3 class="m-0 font-bold text-slate-900 text-sm">Orientasi Awal</h3>
                        <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Penyamaan persepsi dan ekspektasi.</p>
                    </li>
                    <li class="py-3 border-t border-slate-200">
                        <h3 class="m-0 font-bold text-slate-900 text-sm">Orientasi Akhir</h3>
                        <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Reviu capaian dan rencana tindak lanjut.</p>
                    </li>
                    <li class="py-3 border-t border-slate-200">
                        <h3 class="m-0 font-bold text-slate-900 text-sm">Pembimbingan</h3>
                        <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Coaching proyek perubahan.</p>
                    </li>
                    <li class="py-3 border-t border-slate-200">
                        <h3 class="m-0 font-bold text-slate-900 text-sm">Evaluasi</h3>
                        <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Asesmen kompetensi dan dampak.</p>
                    </li>
                    <li class="py-3 border-t border-slate-200">
                        <h3 class="m-0 font-bold text-slate-900 text-sm">Lokakarya Penguatan</h3>
                        <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Penguatan kompetensi bidang tugas.</p>
                    </li>
                    <li class="py-3 border-t border-slate-200">
                        <h3 class="m-0 font-bold text-slate-900 text-sm">Seminar dan Presentasi</h3>
                        <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Diseminasi proyek perubahan.</p>
                    </li>
                </ul>

                <div class="mt-6 rounded-xl bg-slate-900 text-white p-5">
                    <p class="m-0 text-[11px] font-semibold tracking-[0.08em] uppercase text-blue-300">Tailor-made</p>
                    <p class="m-0 mt-2 text-sm leading-relaxed text-slate-200">
                        Kurikulum dikembangkan sesuai permintaan klien. Fokus dan durasi dapat
                        disesuaikan untuk efektivitas dan efisiensi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== ALUR =====
     Four steps as a horizontal run, because the order is the point: it is a
     process, not a set of features. -->
<section class="relative bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="max-w-3xl">
            <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Alur singkat</p>
            <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                Empat langkah dari need assessment ke evaluasi
            </h2>
        </div>

        <ol class="m-0 mt-8 p-0 list-none grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <li class="pt-5 border-t-2 border-slate-900">
                <p class="m-0 text-xs font-bold text-blue-600">01</p>
                <h3 class="m-0 mt-2 font-bold text-slate-900 text-sm">Need assessment</h3>
                <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Penentuan jenjang dan fokus isu.</p>
            </li>
            <li class="pt-5 border-t-2 border-slate-900">
                <p class="m-0 text-xs font-bold text-blue-600">02</p>
                <h3 class="m-0 mt-2 font-bold text-slate-900 text-sm">Penyusunan kurikulum</h3>
                <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Disusun bersama, lengkap dengan jadwal.</p>
            </li>
            <li class="pt-5 border-t-2 border-slate-900">
                <p class="m-0 text-xs font-bold text-blue-600">03</p>
                <h3 class="m-0 mt-2 font-bold text-slate-900 text-sm">Pelaksanaan dan coaching</h3>
                <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Pendampingan proyek peserta.</p>
            </li>
            <li class="pt-5 border-t-2 border-blue-600">
                <p class="m-0 text-xs font-bold text-blue-600">04</p>
                <h3 class="m-0 mt-2 font-bold text-slate-900 text-sm">Evaluasi dan lokakarya</h3>
                <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Penguatan kompetensi bidang tugas.</p>
            </li>
        </ol>
    </div>
</section>

<!-- ===== CTA =====
     Dark, to close the page the way the hero opened it. -->
<section id="kontak-diklat" class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-300">Hubungi kami</p>
                <h2 class="m-0 mt-3 text-white font-bold text-[22px] sm:text-[26px] leading-tight">
                    Ceritakan jenjang dan isu organisasi Anda
                </h2>
                <p class="m-0 mt-4 text-slate-300 text-sm leading-relaxed max-w-xl">
                    Sebutkan jenjang, jumlah peserta, dan fokus isu. Tim kami akan menyusun opsi
                    kurikulum beserta timeline. Need assessment tidak dipungut biaya.
                </p>
                <a href="mailto:halo@denpasarinstitute.com" class="mt-6 inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">Konsultasi kurikulum</a>
                <p class="m-0 mt-6 text-sm text-slate-400 leading-relaxed max-w-xl">
                    Butuh in-house di kantor Anda? Kami bisa memfasilitasi di lokasi klien maupun
                    venue Denpasar Institute.
                </p>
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
                <a href="/diklat" class="text-white font-semibold no-underline">Diklat Jabatan</a>
                <a href="/sop" class="text-slate-300 no-underline hover:text-white">SOP</a>
                <a href="/interview" class="text-slate-300 no-underline hover:text-white">Interview Coaching</a>
                <a href="/training" class="text-slate-300 no-underline hover:text-white">In House Training</a>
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
