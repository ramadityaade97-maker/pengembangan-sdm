<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Karir Dosen | Denpasar Institute</title>
    <meta name="description" content="Pendampingan kenaikan jabatan akademik dosen: DUPAK, PAK, dan konsultasi LLDIKTI bersama Denpasar Institute.">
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
            <a href="/kolaborasi" class="nav-cta-elegant"><span>Hubungi Kami</span><span class="nav-cta-arrow">↗</span></a>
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
        <a href="/kolaborasi" class="nav-mobile-cta">Hubungi Kami ↗</a>
    </div>
</nav>

<!-- ===== HERO =====
     Same dark treatment as sop.blade.php. Previously this page was the plain
     legacy layout: a logo at full width above a wall of legal prose. The photo
     below is the seminar room, which is what the programme is actually about. -->
<section class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-28 pb-10 sm:pb-12">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-7">
                <nav aria-label="Remah roti" class="flex flex-wrap items-center gap-2 text-[12px]">
                    <a href="/" class="text-slate-300 hover:text-white no-underline">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <a href="/#program" class="text-slate-300 hover:text-white no-underline">Program</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-white">Karir Dosen</span>
                </nav>

                <h1 class="m-0 mt-6 display-type display-type-xl text-white">
                    <span class="block">Karir</span>
                    <span class="block display-accent">Dosen</span>
                </h1>

                <div class="mt-6 w-20 h-[3px] bg-[#60A5FA]"></div>

                <p class="m-0 mt-6 text-slate-300 text-sm sm:text-[15px] leading-relaxed max-w-xl">
                    Dosen berkewajiban menjadi pendidik profesional dan ilmuwan dengan tugas utama
                    <span class="text-white font-medium">mengembangkan serta menyebarkan ilmu pengetahuan.</span>
                </p>

                <p class="m-0 mt-4 text-slate-400 text-sm leading-relaxed max-w-xl">
                    Kenaikan jabatan akademik punya syarat yang bisa dipenuhi. Yang menghambat
                    biasanya bukan soal kelengkapan berkas, tapi pengumpulan dokumen dan penulisan karya ilmiah.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                    <a href="/kolaborasi" class="inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">Konsultasi pendampingan</a>
                    <a href="#dasar" class="text-sm font-semibold text-slate-300 no-underline hover:text-white transition-colors">Dasar hukum &amp; syarat</a>
                </div>

                <dl class="mt-8 pt-6 border-t border-white/10 flex flex-wrap gap-x-10 gap-y-4 text-sm">
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Jenjang</dt>
                        <dd class="m-0 mt-1 text-slate-200">Asisten Ahli sampai Guru Besar</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Instrumen</dt>
                        <dd class="m-0 mt-1 text-slate-200">DUPAK dan PAK</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Fokus</dt>
                        <dd class="m-0 mt-1 text-slate-200">Publikasi dan administrasi</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                <figure class="m-0">
                    <img src="{{ asset('images/gambar-programkami5.jpg') }}" alt="Peserta seminar akademik di ruang seminar" class="w-full h-56 sm:h-72 lg:h-80 object-cover rounded-2xl">
                    <figcaption class="m-0 mt-3 text-xs text-slate-400 leading-relaxed">
                        Sesi pendampingan dibuka untuk jenjang Asisten Ahli, Lektor, Lektor Kepala,
                        jenjang Asisten Ahli, Lektor, Lektor Kepala, dan Guru Besar.
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- ===== DASAR HUKUM =====
     Three regulations. They are a hierarchy, not a list of equals: a law, its
     consequence for career ladders, then the implementing rule. That order is
     what the original prose kept burying in the middle of paragraphs. -->
<section id="dasar" class="relative bg-[#f8fafc] border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-4">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Dasar hukum</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Jenjang karier dosen diatur oleh regulasi, bukan kebiasaan
                </h2>
                <p class="m-0 mt-4 text-slate-500 text-sm leading-relaxed">
                    Ketiga ketentuan ini berurutan. Yang pertama menetapkan kewajiban, yang
                    kedua bentukkan jenjang karier, yang ketiga mengatur cara penilaiannya.
                </p>
            </div>

            <div class="lg:col-span-8">
                <ol class="m-0 p-0 list-none border-t border-slate-200">
                    <li class="py-4 border-b border-slate-200 flex gap-6">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-8 shrink-0">01</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-[15px]">
                                Undang-Undang No. 14 Tahun 2005 tentang Guru dan Dosen
                            </h3>
                            <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                                Mewajibkan dosen menjadi pendidik profesional dan ilmuwan dengan tugas
                                utama mentransformasikan, mengembangkan, dan menyebarkan ilmu pengetahuan,
                                teknologi, dan seni melalui pendidikan dan pengajaran, penelitian, serta
                                pengabdian kepada masyarakat.
                            </p>
                        </div>
                    </li>
                    <li class="py-4 border-b border-slate-200 flex gap-6">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-8 shrink-0">02</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-[15px]">
                                Jenjang karier yang jelas
                            </h3>
                            <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                                Undang-undang ini mengisyaratkan dosen wajib menjadi tenaga profesional
                                dengan jenjang karier yang jelas melalui kenaikan jabatan akademik dosen
                                dan kenaikan pangkat atau golongan.
                            </p>
                        </div>
                    </li>
                    <li class="py-4 border-b border-slate-200 flex gap-6">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-8 shrink-0">03</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-[15px]">
                                Permenpan dan RB RI Nomor 46 Tahun 2013
                            </h3>
                            <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                                Dasar dan mekanisme kenaikan jabatan akademik dosen dengan filosofi
                                pemberian penghargaan sudah dirumuskan secara adil, akuntabel, dan
                                bertanggung jawab. Ketentuan ini tertuang dalam Permenpan dan RB RI
                                Nomor 46 Tahun 2013 tentang Jabatan Dosen dan Angka Kreditnya, dengan
                                penilaian melalui DUPAK.
                            </p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- ===== INSTRUMEN =====
     Two acronyms. They read as a pair, so they sit in a two-column table rather
     than as two paragraphs a reader has to hold in their head at once. -->
<section id="dupa pak" class="relative bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="max-w-3xl">
            <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Instrumen penilaian</p>
            <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                DUPAK dan PAK,bedanya siapa yang mengisi
            </h2>
        </div>

        <dl class="m-0 mt-8 grid lg:grid-cols-2 gap-8 lg:gap-12">
            <div class="pt-6 border-t-2 border-blue-600">
                <dt class="font-bold text-slate-900 text-[17px]">DUPAK</dt>
                <dd class="m-0 mt-1 text-sm text-slate-500">Daftar Pengusul Penetapan Angka Kredit</dd>
                <dd class="m-0 mt-3 text-sm text-slate-600 leading-relaxed">
                    Formulir yang berisi keterangan perorangan dosen dan butir kegiatan yang dinilai.
                    Wajib diisi oleh dosen pengusul jabatan fungsional dalam rangka penetapan angka kredit.
                </dd>
            </div>
            <div class="pt-6 border-t-2 border-slate-900">
                <dt class="font-bold text-slate-900 text-[17px]">PAK</dt>
                <dd class="m-0 mt-1 text-sm text-slate-500">Penetapan Angka Kredit</dd>
                <dd class="m-0 mt-3 text-sm text-slate-600 leading-relaxed">
                    Formulir yang berisi keterangan perorangan dosen dan satuan nilai dari hasil
                    penilaian butir kegiatan, atau akumulasi nilai butir kegiatan yang telah dicapai
                    dan ditetapkan oleh pejabat yang berwenang.
                </dd>
            </div>
        </dl>
    </div>
</section>

<!-- ===== HAL YANG PERLU DIPERHATIKAN =====
     Two obstacles. Both were single paragraphs longer than anyone will read on
     a phone, so each is split into a statement and the consequence. -->
<section class="relative bg-[#f8fafc] border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-4">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Sebelum mengajukan</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Dua hal yang sering menghambat
                </h2>
            </div>

            <div class="lg:col-span-8 space-y-8">
                <div class="pt-6 border-t border-slate-300">
                    <h3 class="m-0 font-bold text-slate-900 text-[15px]">Pantau pengumuman, dan beware yang berbeda untuk DPK</h3>
                    <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                        Dosen disarankan melihat pengumuman secara rutin, atau berkonsultasi mengenai
                        informasi terkini seputar DUPAK, PAK, dan jadwal usulan kenaikan jenjang jabatan
                        akademik dosen di LLDIKTI wilayahnya masing-masing.
                    </p>
                    <p class="m-0 mt-3 text-sm text-slate-500 leading-relaxed">
                        Bagi Dosen Tetap Yayasan dan DPK, pengajuan dilakukan pada Perguruan Tinggi
                        masing-masing, jadi jalur pengajuannya tidak sama.
                    </p>
                </div>

                <div class="pt-6 border-t border-slate-300">
                    <h3 class="m-0 font-bold text-slate-900 text-[15px]">Beban administratif lebih besar dariabatic paperwork-nya</h3>
                    <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                        Ketidakcukupan waktu dan tantangan syarat administratif dalam mengumpulkan
                        dokumen, pemenuhan kriteria penilaian, pemeriksaan plagiarisme, serta kewajiban
                        dokumen tertelusur secara daring melalui repositori dan website resmi, sering
                        membuat dosen enggan mengajukan kenaikan jabatan secara berkala.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== PENDAMPINGAN =====
     What the programme actually does, then what it does not cover. Both were
     paragraphs in the middle of the old page and read as filler next to each
     other. -->
<section id="pendampingan" class="relative bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Program pendampingan</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Dua fokus yang paling sering menghambat
                </h2>
                <p class="m-0 mt-4 text-slate-600 text-sm leading-relaxed">
                    Denpasar Institute sebagai Lembaga Riset dan Pengembangan SDM rutin melakukan
                    sharing sesi usulan kenaikan jabatan akademik dosen. Pendampingan mencakup
                    informasi, motivasi, serta asistensi pengisian DUPAK untuk jenjang Asisten Ahli,
                    Lektor, Lektor Kepala, dan Guru Besar.
                </p>

                <dl class="m-0 mt-6 border-t border-slate-200">
                    <div class="py-4 border-b border-slate-200">
                        <dt class="font-bold text-slate-900 text-sm">Publikasi</dt>
                        <dd class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">
                            Bagian tersulit dari persyaratan, karena menyangkut karya ilmiah yang
                            harus terbit, bukan sekadar dokumen yang dikumpulkan.
                        </dd>
                    </div>
                    <div class="py-4 border-b border-slate-200">
                        <dt class="font-bold text-slate-900 text-sm">Ketertiban administrasi</dt>
                        <dd class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">
                    Repositori, pemeriksaan plagiarisme, dan keterlacakan daring. Semua punya
                            tenggat sendiri dan sering menumpuk di hari yang sama.
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-2xl bg-slate-900 text-white p-6">
                    <h3 class="m-0 text-[11px] font-semibold tracking-[0.08em] uppercase text-blue-300">Untuk perguruan tinggi</h3>
                    <p class="m-0 mt-3 text-sm leading-relaxed text-slate-200">
                        Bagi perguruan tinggi yang ingin meningkatkan profesionalisme dan kinerja
                        pegawai, aplikasi Mobile Performance List dapat digunakan sebagai instrumen
                        Key Performance Indicators menuju kejelasan merit system.
                    </p>
                    <p class="m-0 mt-4 text-sm italic text-slate-400">&ldquo;my professional diary&rdquo;</p>
                </div>

                <p class="m-0 mt-6 text-slate-600 text-sm leading-relaxed">
                    Saling menginspirasi dan memotivasi, bertumbuh bersama di berbagai profesi.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA =====
     Dark, to close the page the way the hero opened it. The WhatsApp number is
     the one that was already on this page, not the number used elsewhere on the
     site, so it is kept as it was. -->
<section id="kontak-karir" class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-300">Hubungi kami</p>
                <h2 class="m-0 mt-3 text-white font-bold text-[22px] sm:text-[26px] leading-tight">
                    Konsultasi jenjang dan jadwal pengusulan
                </h2>
                <p class="m-0 mt-4 text-slate-300 text-sm leading-relaxed max-w-xl">
                    Untuk informasi lebih lanjut, hubungi Denpasar Institute melalui WhatsApp.
                </p>
                <a href="https://wa.me/6287865309966" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">WhatsApp 0878-6530-9966</a>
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
                <a href="/karir-dosen" class="text-white font-semibold no-underline">Karir Dosen</a>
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
