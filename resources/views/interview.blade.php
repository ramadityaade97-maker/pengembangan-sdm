<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Coaching | Denpasar Institute</title>
    <meta name="description" content="Interview Coaching Program untuk fresh graduates & profesional: latih pengetahuan, keterampilan, dan persiapan teknis & non-teknis wawancara kerja.">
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
            <a href="/kolaborasi" class="nav-cta-elegant"><span>Daftar Coaching</span><span class="nav-cta-arrow">↗</span></a>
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
        <a href="/kolaborasi" class="nav-mobile-cta">Daftar Coaching ↗</a>
    </div>
</nav>

<!-- ===== HERO =====
     Same dark treatment as sop.blade.php. What used to sit here was a stack of
     ornament: three blurred orbs, a dot grid, a four-stop gradient scrim, a
     pulsing status dot, two capsule badges and a floating "product card" holding
     a logo at 108px. None of it carried information. The photo below is real and
     is the only thing in the right column. -->
<section class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-28 pb-10 sm:pb-12">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-7">
                <nav aria-label="Remah roti" class="flex flex-wrap items-center gap-2 text-[12px]">
                    <a href="/" class="text-slate-300 hover:text-white no-underline">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <a href="/#program" class="text-slate-300 hover:text-white no-underline">Program</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-white">Interview Coaching</span>
                </nav>

                <h1 class="m-0 mt-6 display-type display-type-xl text-white">
                    <span class="block">Interview</span>
                    <span class="block display-accent">Coaching</span>
                </h1>

                <div class="mt-6 w-20 h-[3px] bg-[#60A5FA]"></div>

                <p class="m-0 mt-6 text-slate-300 text-sm sm:text-[15px] leading-relaxed max-w-xl">
                    Langkah utama rekrutmen dan seleksi. Sesi wawancara adalah momen dua arah:
                    <span class="text-white font-medium">perusahaan mengenal kompetensi pelamar,
                    pelamar mengenal budaya perusahaan.</span>
                </p>

                <p class="m-0 mt-4 text-slate-400 text-sm leading-relaxed max-w-xl">
                    Disusun untuk yang sedang mencari kerja dan untuk profesional yang sudah pernah
                    duduk di sisi yang sama, supaya tahu apa yang dicari pewawancara dan
                    bagaimana menjawabnya tanpa menghafal.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                    <a href="/kolaborasi" class="inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">Ikuti program</a>
                    <a href="#manfaat" class="text-sm font-semibold text-slate-300 no-underline hover:text-white transition-colors">Manfaat &amp; materi</a>
                </div>

                <dl class="mt-8 pt-6 border-t border-white/10 flex flex-wrap gap-x-10 gap-y-4 text-sm">
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Sesi</dt>
                        <dd class="m-0 mt-1 text-slate-200">Satu lawan satu</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Simulasi</dt>
                        <dd class="m-0 mt-1 text-slate-200">Real tanya jawab</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Untuk</dt>
                        <dd class="m-0 mt-1 text-slate-200">Pemerintah &amp; swasta</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                <figure class="m-0">
                    <img src="{{ asset('images/hero-3.png') }}" alt="Trainer menjelaskan materi di depan kelas" class="w-full h-56 sm:h-72 lg:h-80 object-cover rounded-2xl">
                    <figcaption class="m-0 mt-3 text-xs text-slate-400 leading-relaxed">
                        Teori dan praktik langsung. Sesi ditutup dengan simulasi, lalu koreksi
                        jawaban satu per satu.
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<!-- ===== TENTANG PROGRAM =====
     A left column of argument and a right column of consequence. The three
     outcomes used to be three identical cards, each with a decorative glyph. -->
<section class="relative bg-[#f8fafc] border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Tentang program</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Wawancara adalah kesempatan dua arah
                </h2>
                <p class="m-0 mt-4 text-slate-600 text-sm leading-relaxed">
                    Job Interview adalah langkah utama dalam proses rekrutmen dan seleksi calon
                    karyawan, baik di lembaga pemerintah maupun swasta. Setiap pertanyaan wawancara
                    pada dasarnya telah disusun sebelumnya, pelamar perlu belajar teori dan praktik
                    menjawab agar siap menghadapi berbagai skenario.
                </p>
                <p class="m-0 mt-4 text-slate-600 text-sm leading-relaxed">
                    Job Interview Session memberi ruang pelamar mengenal lembaga atau perusahaan,
                    dan sebaliknya perusahaan menilai kualifikasi serta kompetensi pelamar secara
                    lebih saksama.
                </p>

                <blockquote class="m-0 mt-6 pl-4 border-l-2 border-blue-600 text-slate-700 text-sm leading-relaxed">
                    Pencari kerja perlu belajar teori dan praktik menjawab pertanyaan interviewer
                    agar yakin menghadapi segala kemungkinan pertanyaan.
                    <footer class="mt-2 text-xs text-slate-500">Denpasar Institute</footer>
                </blockquote>
            </div>

            <div class="lg:col-span-5">
                <h2 class="m-0 text-slate-900 font-bold text-[18px] leading-tight">Setelah satu sesi</h2>
                <dl class="m-0 mt-6 border-t border-slate-200">
                    <div class="py-4 border-b border-slate-200">
                        <dt class="font-bold text-slate-900 text-sm">Jawaban terstruktur</dt>
                        <dd class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Kepercayaan diri terjaga karena bahasa tubuh tidak lagi jadi beban.</dd>
                    </div>
                    <div class="py-4 border-b border-slate-200">
                        <dt class="font-bold text-slate-900 text-sm">Kecocokan lebih jelas</dt>
                        <dd class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Temukan kecocokan peran dan budaya kerja, bukan sekadar cocok di-CV.</dd>
                    </div>
                    <div class="py-4 border-b border-slate-200">
                        <dt class="font-bold text-slate-900 text-sm">Nilai tawar lebih awal</dt>
                        <dd class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Siap bernegosiasi sejak wawancara, bukan setelahnya.</dd>
                    </div>
                    <div class="py-4 border-b border-slate-200">
                        <dt class="font-bold text-slate-900 text-sm">Pertanyaan sudah terlewat</dt>
                        <dd class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Simulasi memakai pertanyaan yang benar-benar muncul di lapangan.</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

<!-- ===== MANFAAT =====
     Two audiences, so two lists, each numbered. Kept side by side because a
     client usually reads for one of the two, and a candidate reads for the other. -->
<section id="manfaat" class="relative bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12">
            <div>
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Untuk perusahaan atau lembaga</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[20px] sm:text-[22px] leading-tight">
                    Manfaat bagi pemberi kerja
                </h2>
                <ol class="m-0 mt-6 p-0 list-none">
                    <li class="py-4 border-t border-slate-200 flex gap-5">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">01</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Kecocokan karakteristik</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Menemukan kesesuaian antara karakter pelamar dengan lowongan jabatan.</p>
                        </div>
                    </li>
                    <li class="py-4 border-t border-slate-200 flex gap-5">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">02</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Informasi relevan jabatan</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Mencari dan memvalidasi informasi untuk memenuhi persyaratan jabatan.</p>
                        </div>
                    </li>
                    <li class="py-4 border-t border-slate-200 flex gap-5">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">03</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Informasi tambahan perusahaan</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Mendapatkan gambaran tambahan yang diperlukan bagi jabatan dan perusahaan.</p>
                        </div>
                    </li>
                    <li class="py-4 border-t border-slate-200 flex gap-5">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">04</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Identifikasi kandidat layak</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Mengidentifikasi pelamar yang layak diberikan penawaran kerja.</p>
                        </div>
                    </li>
                </ol>
            </div>

            <div>
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Untuk pelamar</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[20px] sm:text-[22px] leading-tight">
                    Manfaat bagi pelamar
                </h2>
                <ol class="m-0 mt-6 p-0 list-none">
                    <li class="py-4 border-t border-slate-200 flex gap-5">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">01</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Ceritakan kompetensi langsung</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Kesempatan menjelaskan pengetahuan, keterampilan, dan pengalaman kerja sebelumnya.</p>
                        </div>
                    </li>
                    <li class="py-4 border-t border-slate-200 flex gap-5">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">02</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Temukan tempat yang cocok</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Menemukan kecocokan tempat kerja sesuai bakat dan minat.</p>
                        </div>
                    </li>
                    <li class="py-4 border-t border-slate-200 flex gap-5">
                        <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">03</span>
                        <div>
                            <h3 class="m-0 font-bold text-slate-900 text-sm">Nilai tawar sedari awal</h3>
                            <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Kesempatan melakukan negosiasi sejak proses wawancara.</p>
                        </div>
                    </li>
                </ol>

                <div class="mt-6 rounded-xl bg-slate-900 text-white p-5">
                    <p class="m-0 text-[11px] font-semibold tracking-[0.08em] uppercase text-blue-300">Tips untuk yang baru lulus</p>
                    <p class="m-0 mt-2 text-sm leading-relaxed text-slate-200">
                        Cari tahu pertanyaan yang sering muncul, lalu latih jawaban secara teori dan
                        praktik agar siap dan yakin saat hari-H.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TIGA FOKUS =====
     Three items, so a numbered run rather than three equal cards. The third is
     the longest item, so it takes the wider column and the page does not read as
     a row of identical boxes. -->
<section class="relative bg-[#f8fafc] border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="max-w-3xl">
            <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Isi program</p>
            <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                Tiga fokus yang dibahas dalam sesi
            </h2>
            <p class="m-0 mt-4 text-slate-500 text-sm leading-relaxed">
                Dirancang untuk memfasilitasi pelamar kerja, khususnya yang baru lulus, agar tampil
                maksimal di setiap sesi wawancara.
            </p>
        </div>

        <div class="mt-8 grid md:grid-cols-3 gap-6 lg:gap-8">
            <div class="pt-5 border-t-2 border-slate-900">
                <p class="m-0 text-xs font-bold text-blue-600">01</p>
                <h3 class="m-0 mt-2 font-bold text-slate-900 text-[15px]">Pengetahuan dan wawasan</h3>
                <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                    Memberikan pengetahuan dan wawasan wawancara kerja, dari jenis pertanyaan hingga
                    ekspektasi pewawancara.
                </p>
            </div>
            <div class="pt-5 border-t-2 border-slate-900">
                <p class="m-0 text-xs font-bold text-blue-600">02</p>
                <h3 class="m-0 mt-2 font-bold text-slate-900 text-[15px]">Keterampilan praktis</h3>
                <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                    Melatih keterampilan menjawab: struktur STAR, bahasa tubuh, dan komunikasi persuasif.
                </p>
            </div>
            <div class="pt-5 border-t-2 border-blue-600">
                <p class="m-0 text-xs font-bold text-blue-600">03</p>
                <h3 class="m-0 mt-2 font-bold text-slate-900 text-[15px]">Persiapan teknis dan non-teknis</h3>
                <p class="m-0 mt-2 text-sm text-slate-600 leading-relaxed">
                    Simulasi, feedback personal, serta persiapan mental dan penampilan hingga negosiasi.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA =====
     Dark, to close the page the way the hero opened it. -->
<section id="kontak-ic" class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-300">Hubungi kami</p>
                <h2 class="m-0 mt-3 text-white font-bold text-[22px] sm:text-[26px] leading-tight">
                    Daftar Interview Coaching
                </h2>
                <p class="m-0 mt-4 text-slate-300 text-sm leading-relaxed max-w-xl">
                    Dapatkan simulasi, koreksi jawaban, dan strategi negosiasi yang
                    dipersonalisasi. Konsultasi awal tidak dipungut biaya.
                </p>
                <a href="mailto:halo@denpasarinstitute.com" class="mt-6 inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">Daftar coaching</a>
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
                <a href="/interview" class="text-white font-semibold no-underline">Interview Coaching</a>
                <a href="/sop" class="text-slate-300 no-underline hover:text-white">SOP</a>
                <a href="/diklat" class="text-slate-300 no-underline hover:text-white">Diklat Jabatan</a>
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
