<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denpasar Institute · Pusat Kajian Publik</title>
    <meta name="description" content="Lembaga riset independen untuk kebijakan publik: pengembangan SDM, lokakarya, dan program pelatihan yang disesuaikan dengan kebutuhan organisasi.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..800;1,9..144,400..800&family=Poppins:wght@400;500;600;700&family=Petit+Formal+Script&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Tailwind CSS CDN configured with preflight: false to preserve existing custom styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: {
                preflight: false,
            },
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        };
    </script>
    <style>
        /* Mobile/tablet: setiap section mengisi minimal satu layar penuh. */
        body > section {
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Laptop/desktop: tiap section dipaksa persis 100vh. Padding atas
           menyediakan ruang untuk navbar yang mengambang. Isi yang lebih
           tinggi dari frame dikecilkan oleh skrip .section-fit di akhir
           halaman, jadi tidak ada konten yang terpotong. */
        @media (min-width: 1024px) {
            body > section {
                height: 100vh;
                min-height: 0;
                overflow: hidden;
                padding-top: 96px !important;
                padding-bottom: 24px !important;
            }
            body > section.section-1 {
                padding-top: 24px !important;
                padding-bottom: 16px !important;
            }
            body > section.section-4 {
                padding-top: 96px !important;
                padding-bottom: 24px !important;
            }
            .section-fit {
                width: 100%;
                transform-origin: center center;
            }
        }
    </style>
</head>
    <script src="{{ asset('js/app.js') }}"></script>
<body>
    <nav id="navbar" class="elegant-nav">
    <div class="elegant-nav-inner">
        <!-- Brand -->
        <a href="/" class="nav-brand">
            <span class="nav-logo-wrap">
                <img src="{{ asset('images/logoDI.png') }}" alt="Denpasar Institute" class="nav-logo">
            </span>
            <span class="nav-brand-text">
                <span class="nav-brand-title">Denpasar Institute</span>
                <span class="nav-brand-sub">PUSAT KAJIAN PUBLIK · SEJAK 2017</span>
            </span>
        </a>

        <!-- Desktop links pill -->
        <div class="nav-links-pill" id="navLinksPill">
            <a href="/" class="nav-link active" data-label="Beranda">Beranda</a>
            <a href="#tentang-kami" class="nav-link" data-label="Tentang">Tentang</a>
            <a href="#berita-terkini" class="nav-link" data-label="Berita Terkini">Berita</a>
            <a href="#program" class="nav-link" data-label="Program">Program</a>
        </div>

        <!-- CTA + mobile toggle -->
        <div class="nav-actions">
            <a href="/kolaborasi" class="nav-cta-elegant">
                <span>Ajukan Kolaborasi</span>
                <span class="nav-cta-arrow">↗</span>
            </a>
            <button id="navToggle" class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>
        </div>
    </div>

    <!-- Mobile drawer -->
    <div id="navMobile" class="nav-mobile">
        <a href="/" class="nav-mobile-link active">Beranda</a>
        <a href="#tentang-kami" class="nav-mobile-link">Tentang</a>
        <a href="#berita-terkini" class="nav-mobile-link">Berita</a>
        <a href="#program" class="nav-mobile-link">Program</a>
        <a href="/kolaborasi" class="nav-mobile-cta">Ajukan Kolaborasi ↗</a>
    </div>
</nav>

<!-- legacy particles removed for elegant hero -->

    <section class="section-1 relative overflow-hidden bg-[#020617] isolate">
        <style>
            /* This button is bg-white, and the colour was being computed as
               white too, so the label was invisible at every width. The
               text-slate-900 utility in the markup was losing the cascade against
               an inherited colour. Setting it here makes the pairing explicit
               instead of depending on which utility wins. */
            .hero-cta-primary{ transition: all .25s ease; color:#0F172A; }
            .hero-cta-primary:hover{ transform:translateY(-2px); box-shadow:0 16px 32px rgba(37,99,235,.35); }
            .hero-cta-secondary{ transition: all .25s ease; }
            .hero-cta-secondary:hover{ transform:translateY(-2px); }

            /* Laptop pendek: rapatkan hero supaya seluruh isinya masuk frame. */
            @media (min-width:1024px) and (max-height:900px){
                #heroElegant{ padding-top:88px; padding-bottom:20px; }
                #heroElegant h1{ font-size:clamp(2.1rem, 3.4vw, 2.85rem); line-height:1.04; }
                #heroElegant h1 + div{ margin-top:.875rem; }
                #heroElegant p.mt-5{ margin-top:.875rem; font-size:.8125rem; line-height:1.55; }
                #heroElegant .mt-5{ margin-top:.75rem; }
                #heroElegant .mt-6{ margin-top:.75rem; }
                #heroElegant .mt-8{ margin-top:.875rem; }
                #heroElegant .mt-10{ margin-top:1rem; }
                #heroElegant .max-w-\[380px\]{ max-width:340px; }
                #heroElegant .w-\[112px\]{ width:84px; height:84px; }
                #heroElegant .w-\[112px\] img{ width:70px; height:70px; }
                #heroElegant .p-7{ padding:1rem 1.25rem; }
                #heroElegant ul a{ min-height:38px; padding-top:.45rem; padding-bottom:.45rem; }
                #heroElegant .mt-10 > div{ padding:.75rem 1rem; }
            }
        </style>
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute inset-0" style="background:radial-gradient(120% 80% at 12% 0%, #10306b 0%, #020617 58%);"></div>
        </div>

        <div id="heroElegant" class="section-fit relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-28 sm:pt-32 pb-10 sm:pb-12">
            <div class="mt-8 grid lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                <div class="lg:col-span-7" style="font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;">
                    <h1 class="m-0 display-type display-type-xl text-white">
                        <span class="block">Divisi</span>
                        <span class="block">Pengembangan</span>
                        <span class="block display-accent">Sumber Daya Manusia</span>
                    </h1>
                    <div class="mt-5 w-20 h-[3px] bg-[#60A5FA]"></div>
                    <p class="m-0 mt-5 text-slate-300 text-sm sm:text-[15px] leading-relaxed max-w-xl">
                        Divisi Pengembangan SDM Denpasar Institute terbuka untuk kerja sama <span class="text-white font-medium">pelatihan, asesmen kompetensi,</span> dan pengembangan karier karyawan yang dirancang elegan, terukur, dan berdampak untuk organisasi modern.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2">
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-300"><svg class="w-4 h-4 text-[#8FC0F7] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> SOP Terstandarisasi</span>
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-300"><svg class="w-4 h-4 text-[#8FC0F7] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Asesmen Kompetensi</span>
                        <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-300"><svg class="w-4 h-4 text-[#8FC0F7] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Diklat & Karier</span>
                    </div>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="#program" class="hero-cta-primary inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold no-underline">
                            Jelajahi Riset
                        </a>
                        <a href="#tentang-kami" class="hero-cta-secondary inline-flex items-center px-6 py-3 rounded-full border border-white/25 text-white text-sm font-semibold no-underline hover:bg-white hover:text-slate-900 hover:border-white">
                            Tentang Kami
                        </a>
                        <a href="#program" class="hidden sm:inline-flex items-center gap-2 text-slate-400 text-xs font-medium no-underline hover:text-white transition-colors">
                            <span class="w-8 h-8 rounded-full border border-white/15 flex items-center justify-center"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                            Lihat Program
                        </a>
                    </div>
                    <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-slate-400">
                        <span>Pelatihan, asesmen kompetensi, dan pengembangan karier</span>
                        <span>Berbasis Needs Analysis Survey</span>
                        <span>Untuk organisasi pemerintah, BUMN, dan swasta</span>
                    </div>
                </div>
                <div class="lg:col-span-5 relative flex items-center justify-center lg:justify-end">
                    <div class="relative w-full max-w-[380px] bg-white rounded-2xl border border-white/15 shadow-[0_24px_60px_rgba(0,0,0,.45)] overflow-hidden" style="font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;">
                        <div class="p-7 sm:p-8 text-center border-b border-slate-100">
                            <div class="mx-auto w-[112px] h-[112px] rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden">
                                <img src="{{ asset('images/LogoSDM.png') }}" alt="" class="w-[92px] h-[92px] object-contain">
                            </div>
                            <h3 class="m-0 mt-5 text-slate-900 font-bold text-lg leading-tight">Pengembangan SDM</h3>
                            <p class="m-0 mt-1 text-slate-500 text-xs">Denpasar Institute</p>
                            <p class="m-0 mt-3 text-xs text-slate-600 leading-relaxed">Delapan program yang bisa disesuaikan dengan kebutuhan organisasi Anda.</p>
                        </div>
                        <ul class="m-0 p-0 list-none divide-y divide-slate-100">
                            <li><a href="/sop" class="flex items-center justify-between gap-3 px-7 py-3.5 min-h-[48px] text-sm text-slate-800 no-underline hover:bg-slate-50"><span>SOP</span><span class="text-slate-400 text-xs">Standar Operasional Prosedur</span></a></li>
                            <li><a href="/interview" class="flex items-center justify-between gap-3 px-7 py-3.5 min-h-[48px] text-sm text-slate-800 no-underline hover:bg-slate-50"><span>Interview Coaching</span><span class="text-slate-400 text-xs">Teknik wawancara</span></a></li>
                            <li><a href="/diklat" class="flex items-center justify-between gap-3 px-7 py-3.5 min-h-[48px] text-sm text-slate-800 no-underline hover:bg-slate-50"><span>Diklat Jabatan</span><span class="text-slate-400 text-xs">Level 1 dan 2</span></a></li>
                            <li><a href="/karir-dosen" class="flex items-center justify-between gap-3 px-7 py-3.5 min-h-[48px] text-sm text-slate-800 no-underline hover:bg-slate-50"><span>Karir Dosen</span><span class="text-slate-400 text-xs">DUPAK dan PAK</span></a></li>
                            <li><a href="/lokakarya" class="flex items-center justify-between gap-3 px-7 py-3.5 min-h-[48px] text-sm text-slate-800 no-underline hover:bg-slate-50"><span>Lokakarya SDM</span><span class="text-slate-400 text-xs">Akademik dan non-akademik</span></a></li>
                            <li><a href="/training" class="flex items-center justify-between gap-3 px-7 py-3.5 min-h-[48px] text-sm text-slate-800 no-underline hover:bg-slate-50"><span>In-House Training</span><span class="text-slate-400 text-xs">Di lokasi perusahaan</span></a></li>
                            <li><a href="/sdm" class="flex items-center justify-between gap-3 px-7 py-3.5 min-h-[48px] text-sm text-slate-800 no-underline hover:bg-slate-50"><span>Diklat SDM</span><span class="text-slate-400 text-xs">Pendidikan vokasi SKKNI</span></a></li>
                            <li><a href="/tailor" class="flex items-center justify-between gap-3 px-7 py-3.5 min-h-[48px] text-sm text-slate-800 no-underline hover:bg-slate-50"><span>Tailor-Made</span><span class="text-slate-400 text-xs">Sesuai analisis kebutuhan</span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="mt-10 sm:mt-12 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                <div class="flex items-center gap-4 p-4 sm:p-5 border-b sm:border-b-0 sm:border-r border-white/10">
                    <div class="w-11 h-11 rounded-lg bg-white/10 text-[#8FC0F7] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <div>
                        <p class="m-0 text-sm font-bold text-white leading-tight">Delapan program</p>
                        <p class="m-0 mt-1 text-xs text-slate-400">Dari SOP sampai tailor-made</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4 sm:p-5 border-b sm:border-b-0 sm:border-r border-white/10">
                    <div class="w-11 h-11 rounded-lg bg-white/10 text-[#8FC0F7] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                        <p class="m-0 text-sm font-bold text-white leading-tight">Basis analisis kebutuhan</p>
                        <p class="m-0 mt-1 text-xs text-slate-400">Need Analysis Survey di awal</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-4 sm:p-5">
                    <div class="w-11 h-11 rounded-lg bg-white/10 text-[#8FC0F7] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="m-0 text-sm font-bold text-white leading-tight">Standar nasional</p>
                        <p class="m-0 mt-1 text-xs text-slate-400">SKKNI, UU 14/2005, Permenpan 46/2013</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================
         PROGRAM UTAMA SLIDER (TAILWIND CSS)
    ========================================= -->
    <section id="program" class="relative py-20 bg-gradient-to-b from-slate-50 via-sky-50/40 to-slate-100 text-slate-800 overflow-hidden font-sans border-t border-b border-slate-200/60">
        <style>
            /* Hover clean: tanpa fill gelap, layer tulisan di depan agar selalu terbaca */
            #program .program-card { border-radius:1rem; overflow:hidden; transition: border-color .30s ease, transform .30s ease, box-shadow .30s ease; }
            #program .program-card > div:first-child { position:relative; z-index:1; border-radius:1rem 1rem 0 0; overflow:hidden; } /* image stage: lengkung atas sama card */
            #program .program-card > div:last-child { position:relative; z-index:2; background:#FFFFFF; border-radius:0 0 1rem 1rem; transition: background-color .30s ease, border-color .30s ease; isolation:isolate; } /* text stage: lengkung bawah sama card */
            #program .program-card h3, #program .program-card p, #program .program-card .pc-footer { transition: color .25s ease, background-color .25s ease, border-color .25s ease, transform .25s ease; }
            /* hover: kartu tetap putih, hanya border dan naikit tipis */
            #program .program-card:hover { background:#FFFFFF !important; border-color:#BFDBFE !important; border-radius:1rem !important; box-shadow: 0 6px 16px rgba(15,23,42,.07) !important; transform: translateY(-2px); }
            #program .program-card:hover > div:first-child { border-radius:1rem 1rem 0 0 !important; }
            #program .program-card:hover > div:last-child { background:#FFFFFF !important; border-radius:0 0 1rem 1rem !important; }
            #program .program-card:hover h3 { color:#1E3A8A !important; } /* biru tua: kontras di putih */
            #program .program-card:hover p  { color:#475569 !important; } /* slate-600 */
            #program .program-card:hover .pc-footer { border-color:#E2E8F0 !important; color:#2563EB !important; }
            #program .program-card:hover img { transform: scale(1.03); }
            #program .program-card:focus-visible { outline: 2px solid #2563EB; outline-offset: 2px; }
            @media (prefers-reduced-motion: reduce) {
              #program .program-card, #program .program-card * { transition: none !important; transform: none !important; }
            }

            /* Laptop pendek: kartu dan header dirapatkan agar satu frame. */
            @media (min-width:1024px) and (max-height:900px){
                #program h2{ font-size:2.25rem; }
                #program .max-w-2xl{ font-size:.8125rem; margin-top:.5rem; }
                #program .mb-8{ margin-bottom:1rem; }
                #program .program-card{ min-height:390px; }
                #program .program-card > div:first-child{ height:168px; }
                #program .program-card > div:last-child{ padding:.875rem 1rem; }
                #program .program-card h3{ font-size:1rem; margin-bottom:.25rem; }
                #program .program-card p{ font-size:.75rem; margin-bottom:.75rem; line-height:1.5; }
                #program .pc-footer{ padding-top:.5rem; }
                #programTrack{ padding-top:.5rem; padding-bottom:.5rem; }
                #program .mt-6{ margin-top:.75rem; }
            }
        </style>

        <div class="section-fit max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header & Nav Buttons -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-6">
                <div>
                    <!-- Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-100/90 border border-blue-200 text-blue-700 text-xs font-semibold tracking-wider uppercase mb-3 shadow-sm">
                        
                        Informasi & Layanan
                    </div>
                    <!-- Title -->
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 tracking-tight leading-tight m-0">
                        Program <span class="text-[#1D4ED8]">Utama</span>
                    </h2>
                    <!-- Subtitle -->
                    <p class="mt-3 text-slate-600 max-w-2xl text-sm sm:text-base leading-relaxed m-0">
                        Temukan berbagai program pengembangan SDM, pelatihan profesional, dan konsultasi institusional yang dirancang untuk mendukung keunggulan kompetitif organisasi Anda.
                    </p>
                </div>

                <!-- Slider Navigation Buttons -->
                <div class="flex items-center gap-3 self-start md:self-end">
                    <button id="programPrevBtn" type="button" aria-label="Program sebelumnya" class="w-12 h-12 rounded-full bg-white hover:bg-blue-600 text-slate-700 hover:text-white border border-slate-200 shadow-sm hover:shadow-md flex items-center justify-center transition-all duration-200 active:scale-95 cursor-pointer group focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        <svg class="w-5 h-5 transition-transform duration-200 group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button id="programNextBtn" type="button" aria-label="Program berikutnya" class="w-12 h-12 rounded-full bg-white hover:bg-blue-600 text-slate-700 hover:text-white border border-slate-200 shadow-sm hover:shadow-md flex items-center justify-center transition-all duration-200 active:scale-95 cursor-pointer group focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        <svg class="w-5 h-5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Slider Track Container -->
            <div class="relative">
                <div id="programTrack" class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory py-4 px-1 cursor-grab active:cursor-grabbing select-none" style="scrollbar-width: none; -ms-overflow-style: none;">

                    <!-- Card 01: SOP -->
                    <a href="/sop" style="text-decoration: none;" class="program-card group flex-shrink-0 w-[285px] sm:w-[305px] md:w-[318px] min-h-[485px] sm:min-h-[505px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden text-slate-800 no-underline cursor-pointer">
                        <div class="relative h-60 sm:h-64 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/hero-2.png') }}" alt="SOP" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                            
                            <span class="pc-badge absolute top-3.5 left-3.5 px-3 py-1 text-xs font-semibold bg-white text-blue-700 inline-flex items-center gap-2">
                                <span class="text-sm">📋</span>
                                <span>Standar Prosedur</span>
                            </span>

                            <span class="absolute top-3.5 right-3.5 px-2 py-0.5 text-xs font-bold bg-black/60 text-white">
                                01
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between bg-white">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors duration-200 m-0 mb-2">
                                    SOP
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed m-0 mb-5">
                                    Standar Operasional Prosedur untuk penataan alur kerja organisasi dan efisiensi operasional terukur.
                                </p>
                            </div>

                            <div class="pc-footer pt-3 border-t border-slate-100 text-xs font-semibold text-[#1D4ED8]">
                                <span>Pelajari program</span>
                                </div>
                        </div>
                    </a>

                    <!-- Card 02: Interview Coaching -->
                    <a href="/interview" style="text-decoration: none;" class="program-card group flex-shrink-0 w-[285px] sm:w-[305px] md:w-[318px] min-h-[485px] sm:min-h-[505px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden text-slate-800 no-underline cursor-pointer">
                        <div class="relative h-60 sm:h-64 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/hero-3.png') }}" alt="Interview Coaching" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                            
                            <span class="pc-badge absolute top-3.5 left-3.5 px-3 py-1 text-xs font-semibold bg-white text-blue-700 inline-flex items-center gap-2">
                                <span class="text-sm">🎤</span>
                                <span>Pelatihan Wawancara</span>
                            </span>

                            <span class="absolute top-3.5 right-3.5 px-2 py-0.5 text-xs font-bold bg-black/60 text-white">
                                02
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between bg-white">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors duration-200 m-0 mb-2">
                                    Interview Coaching
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed m-0 mb-5">
                                    Bimbingan intensif dan teknik wawancara profesional untuk rekrutmen serta promosi karier jabatan.
                                </p>
                            </div>

                            <div class="pc-footer pt-3 border-t border-slate-100 text-xs font-semibold text-[#1D4ED8]">
                                <span>Pelajari program</span>
                                </div>
                        </div>
                    </a>

                    <!-- Card 03: Diklat Jabatan -->
                    <a href="/diklat" style="text-decoration: none;" class="program-card group flex-shrink-0 w-[285px] sm:w-[305px] md:w-[318px] min-h-[485px] sm:min-h-[505px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden text-slate-800 no-underline cursor-pointer">
                        <div class="relative h-60 sm:h-64 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/hero-4.png') }}" alt="Diklat Jabatan" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                            
                            <span class="pc-badge absolute top-3.5 left-3.5 px-3 py-1 text-xs font-semibold bg-white text-blue-700 inline-flex items-center gap-2">
                                <span class="text-sm">🎓</span>
                                <span>Diklat Profesi</span>
                            </span>

                            <span class="absolute top-3.5 right-3.5 px-2 py-0.5 text-xs font-bold bg-black/60 text-white">
                                03
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between bg-white">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors duration-200 m-0 mb-2">
                                    Diklat Jabatan
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed m-0 mb-5">
                                    Pengembangan kompetensi manajerial, teknis, dan kepemimpinan sesuai kebutuhan jabatan kerja.
                                </p>
                            </div>

                            <div class="pc-footer pt-3 border-t border-slate-100 text-xs font-semibold text-[#1D4ED8]">
                                <span>Pelajari program</span>
                                </div>
                        </div>
                    </a>

                    <!-- Card 04: Karir Dosen -->
                    <a href="/karir-dosen" style="text-decoration: none;" class="program-card group flex-shrink-0 w-[285px] sm:w-[305px] md:w-[318px] min-h-[485px] sm:min-h-[505px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden text-slate-800 no-underline cursor-pointer">
                        <div class="relative h-60 sm:h-64 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/hero-5.png') }}" alt="Karir Dosen" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                            
                            <span class="pc-badge absolute top-3.5 left-3.5 px-3 py-1 text-xs font-semibold bg-white text-blue-700 inline-flex items-center gap-2">
                                <span class="text-sm">👨‍🎓</span>
                                <span>Karir Akademik</span>
                            </span>

                            <span class="absolute top-3.5 right-3.5 px-2 py-0.5 text-xs font-bold bg-black/60 text-white">
                                04
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between bg-white">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors duration-200 m-0 mb-2">
                                    Karir Dosen
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed m-0 mb-5">
                                    Pengembangan jenjang karier profesional dosen, peningkatan kualifikasi, dan Tri Dharma perguruan tinggi.
                                </p>
                            </div>

                            <div class="pc-footer pt-3 border-t border-slate-100 text-xs font-semibold text-[#1D4ED8]">
                                <span>Pelajari program</span>
                                </div>
                        </div>
                    </a>

                    <!-- Card 05: Lokakarya SDM -->
                    <a href="/lokakarya" style="text-decoration: none;" class="program-card group flex-shrink-0 w-[285px] sm:w-[305px] md:w-[318px] min-h-[485px] sm:min-h-[505px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden text-slate-800 no-underline cursor-pointer">
                        <div class="relative h-60 sm:h-64 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/hero-6.png') }}" alt="Lokakarya SDM" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                            
                            <span class="pc-badge absolute top-3.5 left-3.5 px-3 py-1 text-xs font-semibold bg-white text-blue-700 inline-flex items-center gap-2">
                                <span class="text-sm">💡</span>
                                <span>Workshop Tematik</span>
                            </span>

                            <span class="absolute top-3.5 right-3.5 px-2 py-0.5 text-xs font-bold bg-black/60 text-white">
                                05
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between bg-white">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors duration-200 m-0 mb-2">
                                    Lokakarya SDM
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed m-0 mb-5">
                                    Meningkatkan wawasan inovatif dan kompetensi SDM melalui lokakarya tematik interaktif dan aplikatif.
                                </p>
                            </div>

                            <div class="pc-footer pt-3 border-t border-slate-100 text-xs font-semibold text-[#1D4ED8]">
                                <span>Pelajari program</span>
                                </div>
                        </div>
                    </a>

                    <!-- Card 06: In-House Training -->
                    <a href="/training" style="text-decoration: none;" class="program-card group flex-shrink-0 w-[285px] sm:w-[305px] md:w-[318px] min-h-[485px] sm:min-h-[505px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden text-slate-800 no-underline cursor-pointer">
                        <div class="relative h-60 sm:h-64 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/hero-7.png') }}" alt="In-House Training" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                            
                            <span class="pc-badge absolute top-3.5 left-3.5 px-3 py-1 text-xs font-semibold bg-white text-blue-700 inline-flex items-center gap-2">
                                <span class="text-sm">🏢</span>
                                <span>Pelatihan Khusus</span>
                            </span>

                            <span class="absolute top-3.5 right-3.5 px-2 py-0.5 text-xs font-bold bg-black/60 text-white">
                                06
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between bg-white">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors duration-200 m-0 mb-2">
                                    In-House Training
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed m-0 mb-5">
                                    Program pelatihan internal eksklusif yang disesuaikan secara presisi dengan kebutuhan organisasi.
                                </p>
                            </div>

                            <div class="pc-footer pt-3 border-t border-slate-100 text-xs font-semibold text-[#1D4ED8]">
                                <span>Pelajari program</span>
                                </div>
                        </div>
                    </a>

                    <!-- Card 07: Diklat SDM -->
                    <a href="/sdm" style="text-decoration: none;" class="program-card group flex-shrink-0 w-[285px] sm:w-[305px] md:w-[318px] min-h-[485px] sm:min-h-[505px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden text-slate-800 no-underline cursor-pointer">
                        <div class="relative h-60 sm:h-64 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/hero-8.png') }}" alt="Diklat SDM" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                            
                            <span class="pc-badge absolute top-3.5 left-3.5 px-3 py-1 text-xs font-semibold bg-white text-blue-700 inline-flex items-center gap-2">
                                <span class="text-sm">📚</span>
                                <span>Pengembangan Talenta</span>
                            </span>

                            <span class="absolute top-3.5 right-3.5 px-2 py-0.5 text-xs font-bold bg-black/60 text-white">
                                07
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between bg-white">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors duration-200 m-0 mb-2">
                                    Diklat SDM
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed m-0 mb-5">
                                    Meningkatkan kompetensi, produktivitas, dan integritas profesional sumber daya manusia organisasi.
                                </p>
                            </div>

                            <div class="pc-footer pt-3 border-t border-slate-100 text-xs font-semibold text-[#1D4ED8]">
                                <span>Pelajari program</span>
                                </div>
                        </div>
                    </a>

                    <!-- Card 08: Tailor-Made -->
                    <a href="/tailor" style="text-decoration: none;" class="program-card group flex-shrink-0 w-[285px] sm:w-[305px] md:w-[318px] min-h-[485px] sm:min-h-[505px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden text-slate-800 no-underline cursor-pointer">
                        <div class="relative h-60 sm:h-64 overflow-hidden bg-slate-100">
                            <img src="{{ asset('images/hero-9.png') }}" alt="Tailor-Made" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                            
                            <span class="pc-badge absolute top-3.5 left-3.5 px-3 py-1 text-xs font-semibold bg-white text-blue-700 inline-flex items-center gap-2">
                                <span class="text-sm">🎯</span>
                                <span>Program Kustom</span>
                            </span>

                            <span class="absolute top-3.5 right-3.5 px-2 py-0.5 text-xs font-bold bg-black/60 text-white">
                                08
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between bg-white">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors duration-200 m-0 mb-2">
                                    Tailor-Made
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed m-0 mb-5">
                                    Program pelatihan dan bimbingan eksklusif yang dirancang khusus sesuai sasaran strategis institusi.
                                </p>
                            </div>

                            <div class="pc-footer pt-3 border-t border-slate-100 text-xs font-semibold text-[#1D4ED8]">
                                <span>Pelajari program</span>
                            </div>
                        </div>
                    </a>

                </div>
            </div>

            <!-- Slider Progress / Dots & Indicator Footer -->
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-200/80">
                <!-- Navigation Dots -->
                <div id="programDots" class="flex items-center gap-2"></div>

                <!-- Auto-slide status & Swipe hints -->
                <div class="flex items-center gap-3 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1.5">
                        <span id="programAutoStatus" class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span id="programAutoText">Auto-slider aktif</span>
                    </span>
                    <span class="text-slate-300">•</span>
                    <span class="inline-flex items-center gap-1">
                        <span>Geser atau klik panah untuk melihat program</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </span>
                </div>
            </div>
        </div>
    </section>

<section id="tentang-kami" class="relative py-16 lg:py-24 bg-[#FCFCF9] text-slate-800 font-sans border-y border-[#EDE9E3]">
    {{-- Scoped skin. The page already runs an editorial identity in "Berita
         Terkini" (Fraunces display, hairline rules, numbered entries); this
         block borrows that vocabulary so the two read as one publication,
         while the paper ground and the script accent keep the section warm
         rather than newsroom-cold. Everything is namespaced to #tentang-kami. --}}
    <style>
        #tentang-kami .about-display {
            font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
            font-weight: 600;
            letter-spacing: -0.02em;
            line-height: 1.06;
        }
        #tentang-kami .about-display em {
            /* Same upright cut as the rest of the heading — only the colour
               marks the phrase. */
            font-style: normal;
            color: #0A62F0;
        }
        #tentang-kami .about-num {
            font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
            font-weight: 500;
            font-variant-numeric: tabular-nums;
        }
        /* Entries are hairline-separated rows, not a bulleted list: the eye
           reads them as a table of contents for the section. The tint only
           appears where the row is genuinely interactive (the anchor), so the
           static rows do not pretend to be clickable. */
        #tentang-kami .about-item { border-top: 1px solid #E7E3DA; }
        #tentang-kami .about-item .about-item-title { transition: color .2s ease; }
        a.about-item:hover .about-item-title { color: #0A62F0; }
        /* The lead entry is lifted out of the list into a card, so the single
           most-requested program is the one thing a scanner can point at. */
        #tentang-kami .about-lead {
            background: #FFFFFF;
            border: 1px solid #E7E3DA;
            border-left: 3px solid #0A62F0;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }
        #tentang-kami .about-figure img { filter: saturate(.92); }
        #tentang-kami .about-stat-value {
            font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
            font-weight: 600;
            letter-spacing: -0.01em;
        }
        @media (prefers-reduced-motion: no-preference) {
            #tentang-kami .about-cta-arrow { transition: transform .2s ease; }
            #tentang-kami .about-cta:hover .about-cta-arrow { transform: translateX(3px); }
        }

        /* Laptop: rapatkan masthead, foto, daftar, dan kartu visi-misi agar
           seluruh section muat dalam satu frame 100vh. */
        @media (min-width:1024px) and (max-height:1000px){
            #tentang-kami h2{ font-size:2.5rem; }
            #tentang-kami h3{ font-size:1.375rem; }
            #tentang-kami .mt-7{ margin-top:.75rem; }
            #tentang-kami .mt-12{ margin-top:1.5rem; }
            #tentang-kami .mt-16{ margin-top:1.5rem; }
            #tentang-kami .mt-8{ margin-top:1rem; }
            #tentang-kami .mt-5{ margin-top:.7rem; }
            #tentang-kami .about-figure img{ max-height:230px; object-fit:cover; }
            #tentang-kami dl > div{ padding-top:.5rem; padding-bottom:.5rem; }
            #tentang-kami .about-lead{ margin-top:1rem; padding:1.1rem 1.25rem; }
            #tentang-kami .about-lead p:last-child{ font-size:.875rem; }
            #tentang-kami .about-item > div{ padding-top:.6rem; padding-bottom:.6rem; }
            #tentang-kami .about-display.mt-5{ font-size:1.125rem; }
            #tentang-kami .mt-16 > div{ padding:1.35rem; }
            #tentang-kami .mt-16 ol li{ padding-top:.45rem; padding-bottom:.45rem; }
        }

        /* Laptop sangat pendek: foto dan baris dirapatkan lebih jauh. */
        @media (min-width:1024px) and (max-height:900px){
            #tentang-kami .mt-12{ margin-top:1rem; }
            #tentang-kami .mt-16{ margin-top:1rem; }
            #tentang-kami .about-figure img{ max-height:150px; }
            #tentang-kami .about-figure figcaption{ display:none; }
            #tentang-kami .about-lead{ padding:.9rem 1.1rem; }
            #tentang-kami .about-item > div{ padding-top:.35rem; padding-bottom:.35rem; }
            #tentang-kami .mt-16 > div{ padding:1rem; }
            #tentang-kami .mt-16 ol li{ padding-top:.3rem; padding-bottom:.3rem; }
            #tentang-kami .about-display.mt-5{ font-size:1rem; }
        }
    </style>

    <div class="section-fit max-w-[1140px] mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Masthead: title left, standfirst right, closed by a double rule
             that echoes the newsroom section further down the page. -->
        <div class="grid lg:grid-cols-12 gap-y-4 gap-x-10 items-end">
            <div class="lg:col-span-7">
                <p class="text-[12px] font-semibold tracking-[0.14em] uppercase text-[#0A62F0] m-0">Tentang kami</p>
                <h2 class="about-display mt-3 text-[30px] sm:text-[38px] lg:text-[46px] text-slate-900 m-0">
                    Membangun SDM<br class="hidden sm:block">
                    yang <em>berdaya saing</em>
                </h2>
            </div>
            <div class="lg:col-span-5">
                <p class="text-[15px] leading-relaxed text-slate-600 m-0 lg:pb-1.5">
                    Divisi Pengembangan SDM Denpasar Institute menyusun program pelatihan yang
                    mengikuti kebutuhan nyata di tempat kerja.
                </p>
            </div>
        </div>
        <div class="mt-7 border-t-2 border-slate-900"></div>

        <div class="mt-12 grid lg:grid-cols-12 gap-x-12 gap-y-10 items-start">

            <!-- Left: photograph, caption, then the facts as a stat rail
                 rather than a definition list — the numbers carry the weight. -->
            <div class="lg:col-span-5">
                <figure class="about-figure m-0 relative">
                    <div class="absolute -top-2.5 -left-2.5 w-16 h-16 border-t-2 border-l-2 border-[#0A62F0] pointer-events-none" aria-hidden="true"></div>
                    <img src="{{ asset('images/denpasar-institute.png') }}" alt="Gedung Denpasar Institute di Tonja, Denpasar"
                         class="relative w-full rounded-lg border border-[#E7E3DA] shadow-[0_1px_3px_rgba(15,23,42,.06)]">
                    <figcaption class="mt-3 text-center text-[13px] text-slate-500">
                        Denpasar Institute — pusat kajian publik, sejak 2017.
                    </figcaption>
                </figure>

                <dl class="mt-8 grid grid-cols-3 border-y border-[#E7E3DA]">
                    <div class="py-4 pr-3">
                        <dt class="text-[11px] font-semibold tracking-[0.1em] uppercase text-slate-500 m-0">Berdiri</dt>
                        <dd class="about-stat-value m-0 mt-1 text-[22px] leading-none text-slate-900">2017</dd>
                    </div>
                    <div class="py-4 px-3 border-x border-[#E7E3DA]">
                        <dt class="text-[11px] font-semibold tracking-[0.1em] uppercase text-slate-500 m-0">Berbasis di</dt>
                        <dd class="about-stat-value m-0 mt-1 text-[18px] leading-tight text-slate-900">Tonja,<br>Denpasar</dd>
                    </div>
                    <div class="py-4 pl-3">
                        <dt class="text-[11px] font-semibold tracking-[0.1em] uppercase text-slate-500 m-0">Acuan vokasi</dt>
                        <dd class="about-stat-value m-0 mt-1 text-[22px] leading-none text-slate-900">SKKNI</dd>
                    </div>
                </dl>

                <p class="mt-5 text-[13px] leading-relaxed text-slate-500 m-0">
                    Untuk studi jabatan, kami mengacu pada UU Nomor 14 Tahun 2005 tentang
                    Guru dan Dosen.
                </p>
            </div>

            <!-- Right: the five things, set as a numbered index. The first is
                 the lead entry; the rest are hairline rows. -->
            <div class="lg:col-span-7">
                <h3 class="text-[24px] sm:text-[28px] font-semibold leading-[1.15] -tracking-[0.02em] text-slate-900 m-0">
                    Lima hal yang kami kerjakan
                </h3>

                <div class="about-lead mt-6 rounded-lg p-5 sm:p-6">
                    <p class="text-[16px] sm:text-[17px] font-semibold text-slate-900 m-0">
                        Penguatan kolaborasi tim dan sistem manajemen SDM
                    </p>
                    <p class="mt-2 text-[14px] leading-relaxed text-slate-600 m-0">
                        Program yang paling sering dibutuhkan organisasi, karena hasil kerja
                        satu tim bergantung pada sistem yang menopangnya.
                    </p>
                </div>

                <ol class="mt-2 list-none p-0 m-0">
                    <li class="about-item">
                        <div class="flex items-baseline gap-4 sm:gap-5 py-4">
                            <span class="about-num text-[13px] text-slate-400 w-6 shrink-0" aria-hidden="true">02</span>
                            <span class="text-[15px] leading-snug text-slate-700">Peningkatan motivasi dan loyalitas</span>
                        </div>
                    </li>
                    <li class="about-item">
                        <div class="flex items-baseline gap-4 sm:gap-5 py-4">
                            <span class="about-num text-[13px] text-slate-400 w-6 shrink-0" aria-hidden="true">03</span>
                            <span class="text-[15px] leading-snug text-slate-700">Kompetensi teknis dan manajerial</span>
                        </div>
                    </li>
                    <li class="about-item">
                        <div class="flex items-baseline gap-4 sm:gap-5 py-4">
                            <span class="about-num text-[13px] text-slate-400 w-6 shrink-0" aria-hidden="true">04</span>
                            <span class="text-[15px] leading-snug text-slate-700">Karakter dan etika profesional</span>
                        </div>
                    </li>
                    <li class="about-item">
                        <div class="flex items-baseline gap-4 sm:gap-5 py-4">
                            <span class="about-num text-[13px] text-slate-400 w-6 shrink-0" aria-hidden="true">05</span>
                            <span class="text-[15px] leading-snug text-slate-700">Produktivitas dan efektivitas kerja</span>
                        </div>
                    </li>
                    <li class="about-item" aria-hidden="true"></li>
                </ol>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#program" class="about-cta inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-slate-900 text-white text-[13px] font-semibold no-underline hover:bg-[#0A62F0] transition-colors">
                        Lihat program
                        <span class="about-cta-arrow" aria-hidden="true">&#8594;</span>
                    </a>
                    <a href="mailto:halo@denpasarinstitute.com" class="about-cta inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-[#8A8178] text-slate-700 text-[13px] font-semibold no-underline hover:border-slate-900 hover:text-slate-900 transition-colors">
                        Ajukan konsultasi
                        <span class="about-cta-arrow" aria-hidden="true">&#8594;</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Visi & Misi: two deliberately distinct cards. Each gets its own
             radius, accent, and header treatment so the pair reads as two
             ideas side by side instead of one continuous panel. -->
        <div class="mt-16 grid md:grid-cols-2 gap-6 lg:gap-8">

            <div class="relative overflow-hidden bg-white border border-[#E7E3DA] rounded-2xl p-7 sm:p-8 shadow-[0_1px_3px_rgba(15,23,42,.05)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(15,23,42,.10)]">
                <span class="absolute inset-x-0 top-0 h-1 bg-[#0A62F0]" aria-hidden="true"></span>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="m-0 text-[11px] font-semibold tracking-[0.14em] uppercase text-[#0A62F0]">Arah jangka panjang</p>
                        <h3 class="about-num mt-1 text-[26px] sm:text-[30px] leading-tight text-slate-900 m-0">Visi</h3>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-[#0A62F0]/10 text-[#0A62F0] flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                        </svg>
                    </span>
                </div>
                <p class="about-display mt-5 text-[19px] sm:text-[21px] leading-[1.5] text-slate-700 m-0" style="line-height:1.5">
                    Menjadi mitra pengembangan SDM yang kompeten dan berdaya saing, sehingga
                    individu dan organisasi mampu bekerja di era digital.
                </p>
            </div>

            <div class="relative overflow-hidden bg-slate-900 rounded-2xl p-7 sm:p-8 text-white shadow-[0_10px_30px_rgba(15,23,42,.18)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_22px_45px_rgba(15,23,42,.28)]">
                <span class="absolute -right-12 -top-12 w-44 h-44 rounded-full bg-[#0A62F0]/25 blur-3xl pointer-events-none" aria-hidden="true"></span>
                <div class="relative flex items-start justify-between gap-4">
                    <div>
                        <p class="m-0 text-[11px] font-semibold tracking-[0.14em] uppercase text-blue-300">Langkah strategis</p>
                        <h3 class="about-num mt-1 text-[26px] sm:text-[30px] leading-tight text-white m-0">Misi</h3>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-white/10 text-blue-200 flex items-center justify-center shrink-0" aria-hidden="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </span>
                </div>
                <ol class="relative mt-5 list-none p-0 m-0">
                    <li class="flex items-baseline gap-4 py-3 border-t border-white/10 first:border-t-0 first:pt-1">
                        <span class="about-num text-[12px] text-blue-300/70 w-5 shrink-0" aria-hidden="true">01</span>
                        <span class="text-[15px] leading-snug text-slate-200">Pelatihan yang disusun bersama pemberi kerja</span>
                    </li>
                    <li class="flex items-baseline gap-4 py-3 border-t border-white/10">
                        <span class="about-num text-[12px] text-blue-300/70 w-5 shrink-0" aria-hidden="true">02</span>
                        <span class="text-[15px] leading-snug text-slate-200">Penguatan karakter dan etika profesi</span>
                    </li>
                    <li class="flex items-baseline gap-4 py-3 border-t border-white/10">
                        <span class="about-num text-[12px] text-blue-300/70 w-5 shrink-0" aria-hidden="true">03</span>
                        <span class="text-[15px] leading-snug text-slate-200">Pengembangan kepemimpinan dan kolaborasi</span>
                    </li>
                    <li class="flex items-baseline gap-4 py-3 border-t border-white/10">
                        <span class="about-num text-[12px] text-blue-300/70 w-5 shrink-0" aria-hidden="true">04</span>
                        <span class="text-[15px] leading-snug text-slate-200">Peningkatan produktivitas kerja</span>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>



<!-- =========================================
     BERITA TERKINI PENGEMBANGAN SDM DUNIA (CARD SLIDER - TAILWIND CSS)
========================================= -->
<section id="berita-terkini" class="relative py-20 bg-[#F7F5F0] text-slate-800 overflow-hidden font-sans border-t border-[#E7E3DA]">
    <style>
        #berita-terkini .news-display {
            font-family: 'Fraunces', Georgia, 'Times New Roman', serif;
            font-weight: 600;
            letter-spacing: -0.02em;
            line-height: 1.05;
        }
        #berita-terkini .news-display em {
            font-style: normal;
            color: #1D4ED8;
        }

        /* Flat hairline-bordered stories, no pill geometry, no soft shadow. */
        #galleryTrack .gallery-card {
            border-radius: 0;
            border-color: #DAD5C9;
            background: #fff;
            box-shadow: none;
        }
        #galleryTrack .gallery-card:hover {
            border-color: #16233B;
            transform: translateY(-3px);
            box-shadow: none;
        }

        /* With the nav arrows gone, a slim visible scrollbar is how a mouse
           user can see the row moves and drag it directly. */
        #galleryTrack {
            scrollbar-width: thin;
            scrollbar-color: #C9C3B5 transparent;
        }
        #galleryTrack::-webkit-scrollbar { height: 6px; }
        #galleryTrack::-webkit-scrollbar-track { background: #E7E3DA; }
        #galleryTrack::-webkit-scrollbar-thumb { background: #C9C3B5; }
        #galleryTrack::-webkit-scrollbar-thumb:hover { background: #16233B; }

        /* Photos read as print ink until you touch them, then bloom. */
        #galleryTrack .gallery-card img {
            filter: grayscale(100%);
            transition: filter 0.6s ease, transform 0.7s ease;
        }
        #galleryTrack .gallery-card:hover img {
            filter: grayscale(0);
        }

        /* Story headlines set in Fraunces. */
        #galleryTrack .gallery-card h3 {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1.3;
        }

        /* Square ink chips on the photo, square zoom control. */
        #galleryTrack .gallery-zoom-btn {
            border-radius: 0;
            background: rgba(22, 35, 59, 0.88);
        }
        #galleryTrack .gallery-zoom-btn:hover { background: #1D4ED8; }

        /* "Baca Berita" stays quiet ink text; the whole card is the target. */
        #galleryTrack .gallery-view-detail { color: #16233B; }

        /* Carousel marks: short rules instead of dots (scoped so the
           program slider keeps its round dots). */
        #galleryDots .carousel-dot::before {
            width: 16px;
            height: 3px;
            border-radius: 0;
            background: #CFC9BA;
        }
        #galleryDots .carousel-dot:hover::before { background: #16233B; }
        #galleryDots .carousel-dot.is-active::before {
            width: 34px;
            background: #16233B;
        }

        /* Lightbox in the same key: sharp corners, serif title, drop cap. */
        #galleryModalContent { border-radius: 0; }
        #galleryModalTitle {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1.2;
        }
        #galleryModalCategory {
            border-radius: 0;
            background: #1D4ED8;
            font-weight: 600;
        }
        #galleryModalMeta { font-weight: 600; }
        #galleryModalDesc::first-letter {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 2.5em;
            line-height: 0.85;
            float: left;
            margin: 0.06em 0.1em 0 0;
            color: #1D4ED8;
        }
        #galleryModalPrev,
        #galleryModalNext,
        #galleryModalCloseBtn,
        #galleryModalClose { border-radius: 0; }

        @media (prefers-reduced-motion: reduce) {
            #galleryTrack .gallery-card img { transition: none; filter: grayscale(100%); }
            #galleryTrack .gallery-card:hover img { filter: grayscale(100%); }
        }

        /* Laptop pendek: masthead, tab, dan kartu berita dirapatkan. */
        @media (min-width:1024px) and (max-height:900px){
            #berita-terkini .news-display{ font-size:2.25rem; line-height:1.08; }
            #berita-terkini .pb-5{ padding-bottom:.75rem; }
            #berita-terkini .mb-6{ margin-bottom:.75rem; }
            #berita-terkini .mt-3{ margin-top:.5rem; }
            #berita-terkini .max-w-2xl{ font-size:.8125rem; }
            #berita-terkini .gallery-card > div:first-child{ height:168px; }
            #berita-terkini .gallery-card > div:last-child{ padding:.875rem 1rem; }
            #berita-terkini .gallery-card h3{ font-size:.9375rem; }
            #berita-terkini .gallery-card p{ font-size:.75rem; }
            #berita-terkini .gallery-card .mt-4{ margin-top:.5rem; }
            #berita-terkini .gallery-card .pt-4{ padding-top:.5rem; }
            #berita-terkini .mt-6{ margin-top:.75rem; }
            #berita-terkini .pt-4{ padding-top:.5rem; }
            #galleryTrack{ padding-top:.5rem; padding-bottom:.5rem; }
        }
    </style>

    <div class="section-fit max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Masthead -->
        <div class="border-b-2 border-slate-900 pb-5 mb-6">
            <div>
                <!-- Title -->
                <h2 class="news-display text-[2.3rem] sm:text-5xl lg:text-[3.2rem] text-slate-900 m-0">
                    Berita Terkini <em>Pengembangan SDM Dunia</em>
                </h2>
                <!-- Subtitle -->
                <p class="mt-3 text-slate-600 max-w-2xl text-sm sm:text-base leading-relaxed m-0">
                    Perkembangan terbaru pengembangan sumber daya manusia dari seluruh dunia: kebijakan pasar kerja, tren talenta, dampak AI, hingga program reskilling berskala global.
                </p>
            </div>
        </div>

        <!-- Section tabs -->
        <div class="flex gap-6 overflow-x-auto border-b border-slate-300 mb-6" style="scrollbar-width: none; -ms-overflow-style: none;">
            <button type="button" class="gallery-filter-btn pb-2.5 text-[13px] sm:text-sm font-medium text-slate-900 border-b-2 border-slate-900 transition-colors duration-200 whitespace-nowrap cursor-pointer" data-filter="all">
                Semua Berita
            </button>
            <button type="button" class="gallery-filter-btn pb-2.5 text-[13px] sm:text-sm font-medium text-slate-600 hover:text-slate-900 border-b-2 border-transparent transition-colors duration-200 whitespace-nowrap cursor-pointer" data-filter="talenta">
                Talenta & AI
            </button>
            <button type="button" class="gallery-filter-btn pb-2.5 text-[13px] sm:text-sm font-medium text-slate-600 hover:text-slate-900 border-b-2 border-transparent transition-colors duration-200 whitespace-nowrap cursor-pointer" data-filter="pelatihan">
                Pendidikan & Pelatihan
            </button>
            <button type="button" class="gallery-filter-btn pb-2.5 text-[13px] sm:text-sm font-medium text-slate-600 hover:text-slate-900 border-b-2 border-transparent transition-colors duration-200 whitespace-nowrap cursor-pointer" data-filter="kebijakan">
                Kebijakan Global
            </button>
            <button type="button" class="gallery-filter-btn pb-2.5 text-[13px] sm:text-sm font-medium text-slate-600 hover:text-slate-900 border-b-2 border-transparent transition-colors duration-200 whitespace-nowrap cursor-pointer" data-filter="riset">
                Riset & Data
            </button>
        </div>

        <!-- Slider Track Container -->
        <div class="relative">
            <div id="galleryTrack" class="flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory py-4 px-1 cursor-grab active:cursor-grabbing select-none">

                <!-- Card 1 -->
                {{-- The data-* attributes live on the card itself: it is the single
                     source for the lightbox, so a card can never show one story
                     while its buttons open another. --}}
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="talenta"
                    data-img="{{ asset('images/berita/01-wef-future-of-jobs.jpg') }}"
                    data-title="Peta Dunia Kerja 2030: 170 Juta Pekerjaan Baru dari AI"
                    data-category-label="Talenta & AI"
                    data-meta="Januari 2025 • World Economic Forum"
                    data-desc="Laporan Future of Jobs Report 2025 memperkirakan 170 juta pekerjaan baru tercipta dan 92 juta pekerjaan tergeser hingga 2030, bersih 78 juta lapangan kerja. AI dan pemrosesan informasi menjadi pendorong transformasi terbesar bagi 86% perusahaan responden, disusul robotika, otomasi, dan transisi energi.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/01-wef-future-of-jobs.jpg') }}" alt="Gedung pencakar langit kawasan bisnis global" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Talenta & AI
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>

                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                World Economic Forum
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">Jan 2025</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                170 Juta Pekerjaan Baru Menuju 2030
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                AI, otomasi, dan energi bersih memperebutkan 22% pekerjaan dunia; hampir 40% keterampilan berubah dalam lima tahun.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500">Future of Jobs 2025</span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="kebijakan"
                    data-img="{{ asset('images/berita/02-ilo-green-skills.jpg') }}"
                    data-title="ILO: Keterampilan Hijau & Digital Jadi Inti Tenaga Kerja 2030"
                    data-category-label="Kebijakan Global"
                    data-meta="Desember 2025 • ILO Workforce 2030"
                    data-desc="Laporan ILO Workforce 2030 menegaskan pembangunan tenaga kerja bukan sekadar tantangan pengembangan keterampilan, melainkan investasi menuju ekonomi yang berkelanjutan dan merata. Laporan ini menyoroti kesenjangan keterampilan hijau dan digital yang menghambat transisi ekonomi, khususnya di negara berkembang.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/02-ilo-green-skills.jpg') }}" alt="Panel surya dirawat pekerja energi terbarukan" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Kebijakan Global
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-indigo-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                ILO · Jenewa
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">Des 2025</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Membangun Tenaga Kerja 2030
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                ILO menilai investasi keterampilan hijau dan digital adalah kunci transisi ekonomi yang berkelanjutan dan merata.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Laporan Internasional
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="riset"
                    data-img="{{ asset('images/berita/03-oecd-skills-shortage.jpg') }}"
                    data-title="OECD: Krisis Keterampilan Meluas di Ekonomi Maju"
                    data-category-label="Riset & Data"
                    data-meta="14 Oktober 2026 • OECD Skills Outlook"
                    data-desc="Laporan OECD yang terbit 14 Oktober 2026 mencatat kekurangan keterampilan (skills shortage) masih persisten di sebagian besar ekonomi maju. OECD mendorong pendekatan skills-first, yaitu menilai pekerja berdasarkan kompetensi nyata, bukan sekadar gelar formal, untuk memperbesar pasok tenaga kerja terampil.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/03-oecd-skills-shortage.jpg') }}" alt="Tim profesional berdiskusi di ruang rapat" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Riset & Data
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                OECD · Paris
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">Okt 2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Pendekatan Skills-First Naik Daun
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                OECD menilai kompetensi nyata lebih relevan daripada gelar formal untuk mengatasi kekurangan talenta.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Laporan Riset
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="talenta"
                    data-img="{{ asset('images/berita/04-pwc-ai-workers.jpg') }}"
                    data-title="PwC: Dua dari Tiga Pekerja Kini Memakai AI"
                    data-category-label="Talenta & AI"
                    data-meta="2026 • Global Workforce Hopes and Fears"
                    data-desc="Survei Global Workforce Hopes and Fears 2026 milik PwC menemukan dua dari tiga pekerja kini menggunakan AI dalam pekerjaannya. Namun hanya 18% yang menempatkan pembelajaran dan pengembangan keterampilan sebagai faktor paling penting, sinyal bahwa budaya belajar berkelanjutan di tempat kerja belum benar-benar tumbuh.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/04-pwc-ai-workers.jpg') }}" alt="Pekerja kantoran bekerja di depan komputer" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Talenta & AI
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                PwC · Survei Global
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                AI Meluas, Budaya Belajar Tertinggal
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                Adopsi AI melesat, tetapi komitmen belajar masih rendah. Bagi pengembangan SDM, justru di situ peluangnya.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Survei Tenaga Kerja
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="riset"
                    data-img="{{ asset('images/berita/05-deloitte-human-capital.jpg') }}"
                    data-title="Deloitte: Keunggulan Manusia di Tengah Gelombang AI"
                    data-category-label="Riset & Data"
                    data-meta="2026 • Global Human Capital Trends"
                    data-desc="Survei Deloitte Global Human Capital Trends 2026 menemukan hanya 27% responden yang merasa organisasinya mampu mengelola perubahan secara efektif. Deloitte menekankan keunggulan berkelanjutan kini bertumpu pada penilaian, kreativitas, dan keputusan manusia yang ditopang orkestrasi digital dan AI.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/05-deloitte-human-capital.jpg') }}" alt="Dua profesional berjabat tangan di ruang kantor" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Riset & Data
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-cyan-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                Deloitte Insights
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Membangun Keunggulan Manusia
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                Hanya 27% organisasi siap mengelola perubahan; penilaian dan kreativitas manusia jadi penentu.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Laporan Riset
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="pelatihan"
                    data-img="{{ asset('images/berita/06-wef-reskilling.jpg') }}"
                    data-title="Reskilling Revolution Menyasar 1 Miliar Manusia"
                    data-category-label="Pendidikan & Pelatihan"
                    data-meta="World Economic Forum • Menuju 2030"
                    data-desc="Inisiatif Reskilling Revolution dari World Economic Forum dilaporkan on track menjangkau lebih dari 850 juta orang dengan pendidikan dan keterampilan yang lebih baik, termasuk dukungan akses AI bagi 120 juta pekerja. Targetnya: 1 miliar orang terdidik dan terampil pada 2030.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/06-wef-reskilling.jpg') }}" alt="Peserta mengikuti lokakarya pelatihan profesional" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Pendidikan & Pelatihan
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-purple-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                WEF · Davos
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">2030</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Menuju 1 Miliar Orang Terampil
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                Lebih dari 850 juta orang telah dijangkau; 120 juta pekerja mendapat dukungan akses AI.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Inisiatif Global
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 7 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="talenta"
                    data-img="{{ asset('images/berita/07-gartner-ai-rehiring.jpg') }}"
                    data-title="Gartner: Pekerja yang Digantikan AI Bisa Direkrut Ulang"
                    data-category-label="Talenta & AI"
                    data-meta="September 2026 • Gartner Future of Work"
                    data-desc="Gartner memprediksi hingga 2029 sebanyak 30% pekerja yang diberhentikan karena digantikan AI justru harus dipekerjakan kembali dengan biaya jauh lebih tinggi. Laporan empat pergeseran dunia kerja ini menyarankan organisasi memperlambat otomasi buta dan memprioritaskan penempatan ulang internal.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/07-gartner-ai-rehiring.jpg') }}" alt="Lengan robot industri bekerja di lini perakitan" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Talenta & AI
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-rose-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                Gartner
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">Sep 2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Peringatan Gartner Soal PHK AI
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                Prediksi hingga 2029: 30% pekerja yang digantikan AI harus direkrut kembali dengan biaya lebih mahal.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Analisis HR-Tech
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 8 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="kebijakan"
                    data-img="{{ asset('images/berita/08-ilo-youth-employment.jpg') }}"
                    data-title="ILO: Kaum Muda Sulit Dapat Pekerjaan Layak"
                    data-category-label="Kebijakan Global"
                    data-meta="2026 • ILO Global Employment Trends for Youth"
                    data-desc="Laporan Global Employment Trends for Youth 2026 milik ILO mencatat pekerjaan layak makin sulit dijangkau kaum muda, dengan proyeksi tingkat pengangguran pemuda dunia mencapai 12,4%. ILO menekankan perlunya pelatihan kerja dan transisi sekolah-ke-kerja yang tertata.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/08-ilo-youth-employment.jpg') }}" alt="Para lulusan muda mengenakan toga wisuda" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Kebijakan Global
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-sky-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                ILO · Global
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Kaum Muda Sulit Dapat Kerja Layak
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                ILO memproyeksikan pengangguran pemuda dunia menyentuh 12,4%; transisi sekolah-ke-kerja jadi fokus.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Laporan Tenaga Kerja
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 9 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="riset"
                    data-img="{{ asset('images/berita/09-worldbank-human-capital.jpg') }}"
                    data-title="Bank Dunia: Anak Lahir Hari Ini Produktif Setengahnya"
                    data-category-label="Riset & Data"
                    data-meta="12 Februari 2026 • World Bank"
                    data-desc="Bank Dunia merilis Human Capital Index Plus pada 12 Februari 2026. Temuannya tajam: defisit gizi, rendahnya mutu belajar, dan minimnya keterampilan di tempat kerja menekan pendapatan generasi mendatang. Hampir 60% anak yang lahir hari ini paling banter akan setengah produktif dari potensinya.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/09-worldbank-human-capital.jpg') }}" alt="Anak-anak membaca buku bergambar" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Riset & Data
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-teal-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                World Bank
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">Feb 2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Defisit Keterampilan Tekan Masa Depan
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                Hampir 60% anak lahir hari ini berpotensi hanya setengah produktif tanpa perbaikan kesehatan dan mutu belajar.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Indeks Global
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 10 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="pelatihan"
                    data-img="{{ asset('images/berita/10-coursera-online-skills.jpg') }}"
                    data-title="Coursera: Kesiapan AI Melampaui Kemampuan Manusia"
                    data-category-label="Pendidikan & Pelatihan"
                    data-meta="2026 • Global Skills Report · Coursera & Udemy"
                    data-desc="Global Skills Report 2026 menganalisis data lebih dari 300 juta pelajar Coursera dan Udemy di 98 negara. Laporan ini menemukan kesiapan sebuah negara terhadap AI melaju lebih cepat daripada kemampuan nyata tenaga kerjanya, sehingga kecakapan manusia tetap menjadi pelengkap wajib pelatihan teknologi.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/10-coursera-online-skills.jpg') }}" alt="Mahasiswa belajar di depan komputer jinjing" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Pendidikan & Pelatihan
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-orange-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                Coursera & Udemy
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Keterampilan AI Belum Diringkas Manusia
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                Data 300 juta pelajar di 98 negara: kesiapan AI negara melampaui kemampuan nyata warganya.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Laporan Riset
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 11 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="talenta"
                    data-img="{{ asset('images/berita/11-linkedin-career.jpg') }}"
                    data-title="LinkedIn: Karyawan Kini Mengendalikan Karier Sendiri"
                    data-category-label="Talenta & AI"
                    data-meta="2026 • LinkedIn Talent Report"
                    data-desc="LinkedIn Talent Report 2026 menyorot pergeseran peran: karyawan kini mengarahkan karierannya sendiri lewat pengembangan keterampilan personal, bukan menunggu program perusahaan. Mobilitas internal menguat dan pelatihan berbasis AI makin menjadi tumpuan perusahaan untuk menjaga retensi talenta.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/11-linkedin-career.jpg') }}" alt="Sekelompok profesional bertepuk tangan di kantor" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Talenta & AI
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                LinkedIn Talent
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                Karyawan Pengendali Karier Sendiri
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                Mobilitas internal menguat; pengembangan keterampilan personal jadi penentu retensi talenta.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Tren Talenta
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card 12 -->
                <div class="gallery-card group flex-shrink-0 w-[290px] sm:w-[350px] md:w-[380px] bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 snap-start flex flex-col overflow-hidden cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
                    role="button" tabindex="0" aria-haspopup="dialog"
                    data-category="pelatihan"
                    data-img="{{ asset('images/berita/12-unesco-tvet.jpg') }}"
                    data-title="UNESCO: Pendidikan Vokasi Digital Jadi Fondasi SDM"
                    data-category-label="Pendidikan & Pelatihan"
                    data-meta="Digital Learning Week 2026 • UNESCO"
                    data-desc="UNESCO Digital Learning Week 2026 menutup dengan penekanan pada kolaborasi komunitas TVET global. Pembelajaran digital dan pengembangan keterampilan dasar abad ke-21 bagi pendidik vokasi diletakkan sebagai fondasi pengembangan SDM lintas negara, termasuk bagi negara berkembang.">
                    <div class="relative h-56 sm:h-60 overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/berita/12-unesco-tvet.jpg') }}" alt="Siswa sekolah kejuruan berlatih mengelas" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        
                        <span class="absolute top-3.5 left-3.5 px-2.5 py-1 text-[11px] font-semibold bg-[#16233B] text-white">
                            Pendidikan & Pelatihan
                        </span>

                        <button type="button" class="gallery-zoom-btn absolute top-3.5 right-3.5 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer border-0" title="Baca Berita" aria-label="Baca berita">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                            </svg>
                        </button>


                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between text-white/90 text-xs font-medium">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-violet-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                                UNESCO · TVET
                            </span>
                            <span class="bg-black/60 px-2 py-0.5 text-[11px]">2026</span>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-1 justify-between bg-white">
                        <div>
                            <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-blue-600 transition-colors duration-200 line-clamp-1 m-0">
                                TVET Digital Jadi Fokus UNESCO
                            </h3>
                            <p class="mt-2 text-slate-600 text-xs sm:text-sm leading-relaxed line-clamp-2 m-0">
                                Pembelajaran digital bagi pendidik vokasi menjadi fondasi pengembangan SDM lintas negara.
                            </p>
                        </div>
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-500 font-medium flex items-center gap-1.5">
                                Inisiatif Global
                            </span>
                            <span class="gallery-view-detail text-xs font-medium select-none">
                                Baca Berita →
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Dots & swipe hint -->
        <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-300">
            <div id="galleryDots" class="flex items-center gap-2"></div>
            <p class="text-xs text-slate-600 m-0">Geser atau gulir untuk berita lainnya.</p>
        </div>
    </div>

    <!-- Interactive Lightbox Modal -->
    <div id="galleryModal" role="dialog" aria-modal="true" aria-labelledby="galleryModalTitle" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 backdrop-blur-md p-4 transition-all duration-300">
        <div class="relative max-w-2xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl transition-all duration-300 transform scale-95" id="galleryModalContent">
            <!-- Close Button -->
            <button id="galleryModalClose" type="button" aria-label="Tutup berita" class="absolute top-4 right-4 z-20 w-11 h-11 rounded-full bg-black/60 hover:bg-blue-600 text-white flex items-center justify-center transition-colors duration-200 cursor-pointer border-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Modal Image Preview -->
            <div class="relative h-64 sm:h-80 w-full bg-slate-900 overflow-hidden">
                <img id="galleryModalImg" src="" alt="Pratinjau Berita" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                <div class="absolute bottom-4 left-6 right-6">
                    <span id="galleryModalCategory" class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-600 text-white mb-2 shadow-sm">
                        Kategori
                    </span>
                    <h3 id="galleryModalTitle" class="text-xl sm:text-2xl font-bold text-white drop-shadow m-0">
                        Judul Berita
                    </h3>
                </div>
            </div>

            <!-- Modal Content Body -->
            <div class="p-6 bg-white">
                <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-3" id="galleryModalMeta">
                    <span>Sumber & Tanggal</span>
                </div>
                <p id="galleryModalDesc" class="text-slate-700 text-sm sm:text-base leading-relaxed m-0">
                    Isi berita akan tampil di sini.
                </p>

                <!-- Prev / next so the visitor can walk the gallery item by item -->
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button id="galleryModalPrev" type="button"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition-colors duration-200 cursor-pointer border-0 flex items-center gap-1.5 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-slate-100">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                        Sebelumnya
                    </button>

                    <span id="galleryModalCounter" class="text-xs font-medium text-slate-400 tabular-nums px-1">
                        1 / 12
                    </span>

                    <button id="galleryModalNext" type="button"
                        class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold transition-colors duration-200 shadow-sm shadow-blue-500/30 cursor-pointer border-0 flex items-center gap-1.5 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-blue-600">
                        Berikutnya
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-400 font-medium">Denpasar Institute • Kanal Berita Pengembangan SDM</span>
                    <button id="galleryModalCloseBtn" type="button" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold transition-colors duration-200 shadow-sm shadow-blue-500/30 cursor-pointer border-0">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Slider JavaScript Functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const track = document.getElementById('galleryTrack');

    const shuffled = Array.from(track.querySelectorAll('.gallery-card'));
    for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }
    shuffled.forEach((card) => track.appendChild(card));

    const filterBtns = document.querySelectorAll('.gallery-filter-btn');
    const cards = Array.from(document.querySelectorAll('.gallery-card'));
    const dotsContainer = document.getElementById('galleryDots');

    // Modal elements
    const modal = document.getElementById('galleryModal');
    const modalContent = document.getElementById('galleryModalContent');
    const modalImg = document.getElementById('galleryModalImg');
    const modalTitle = document.getElementById('galleryModalTitle');
    const modalCategory = document.getElementById('galleryModalCategory');
    const modalMeta = document.getElementById('galleryModalMeta');
    const modalDesc = document.getElementById('galleryModalDesc');
    const modalClose = document.getElementById('galleryModalClose');
    const modalCloseBtn = document.getElementById('galleryModalCloseBtn');
    const modalPrev = document.getElementById('galleryModalPrev');
    const modalNext = document.getElementById('galleryModalNext');
    const modalCounter = document.getElementById('galleryModalCounter');

    if (!track) return;

    // Build indicator dots based on visible cards
    function updateDots() {
        if (!dotsContainer) return;
        dotsContainer.innerHTML = '';
        const visibleCards = cards.filter(c => !c.classList.contains('hidden'));
        visibleCards.forEach((card, index) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'carousel-dot' + (index === 0 ? ' is-active' : '');
            dot.addEventListener('click', () => {
                const cardLeft = card.offsetLeft - track.offsetLeft;
                track.scrollTo({ left: cardLeft - 16, behavior: 'smooth' });
            });
            dotsContainer.appendChild(dot);
        });
    }
    updateDots();

    // Active dot sync on scroll
    track.addEventListener('scroll', () => {
        const visibleCards = cards.filter(c => !c.classList.contains('hidden'));
        const scrollCenter = track.scrollLeft + track.clientWidth / 3;
        let activeIdx = 0;

        visibleCards.forEach((card, idx) => {
            const cardLeft = card.offsetLeft - track.offsetLeft;
            if (scrollCenter >= cardLeft) {
                activeIdx = idx;
            }
        });

        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('button');
            dots.forEach((d, i) => {
                d.className = 'carousel-dot' + (i === activeIdx ? ' is-active' : '');
            });
        }
    }, { passive: true });

    // Scroll step amount
    const getScrollStep = () => {
        const firstCard = track.querySelector('.gallery-card:not(.hidden)');
        return firstCard ? firstCard.offsetWidth + 24 : 360;
    };

    // Filter cards
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => {
                b.className = 'gallery-filter-btn pb-2.5 text-[13px] sm:text-sm font-medium text-slate-600 hover:text-slate-900 border-b-2 border-transparent transition-colors duration-200 whitespace-nowrap cursor-pointer';
            });
            this.className = 'gallery-filter-btn pb-2.5 text-[13px] sm:text-sm font-medium text-slate-900 border-b-2 border-slate-900 transition-colors duration-200 whitespace-nowrap cursor-pointer';

            const filter = this.getAttribute('data-filter');
            cards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (filter === 'all' || cardCat === filter) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });

            track.scrollTo({ left: 0, behavior: 'smooth' });
            updateDots();
        });
    });

    // Auto sliding functionality
    let autoInterval = null;
    let isUserInteracting = false;
    let resumeTimer = null;

    function startAutoSlide() {
        if (autoInterval) clearInterval(autoInterval);
        autoInterval = setInterval(() => {
            if (isUserInteracting) return;
            const maxScroll = track.scrollWidth - track.clientWidth;
            if (track.scrollLeft >= maxScroll - 15) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
            }
        }, 4000);
    }

    /* The row keeps moving on its own. It steps aside only while someone is
       actually handling it (drag, swipe, wheel, open lightbox) and picks back
       up a moment after they stop, instead of going quiet for as long as the
       pointer merely rests on top of the cards. */
    function pauseAutoSlide() {
        isUserInteracting = true;
        if (resumeTimer) { clearTimeout(resumeTimer); resumeTimer = null; }
    }

    function resumeAutoSlide(delay) {
        if (resumeTimer) clearTimeout(resumeTimer);
        resumeTimer = setTimeout(() => {
            isUserInteracting = false;
            resumeTimer = null;
        }, delay || 0);
    }

    track.addEventListener('touchstart', pauseAutoSlide, { passive: true });
    track.addEventListener('touchend', () => resumeAutoSlide(2500));

    startAutoSlide();

    // Drag to scroll
    let isDown = false;
    let startX = 0;
    let scrollLeftVal = 0;

    track.addEventListener('mousedown', (e) => {
        isDown = true;
        pauseAutoSlide();
        startX = e.pageX - track.offsetLeft;
        scrollLeftVal = track.scrollLeft;
    });

    track.addEventListener('mouseleave', () => {
        isDown = false;
    });

    track.addEventListener('mouseup', () => {
        isDown = false;
        resumeAutoSlide(3000);
    });

    track.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - track.offsetLeft;
        const walk = (x - startX) * 1.5;
        track.scrollLeft = scrollLeftVal - walk;
    });

    /* A mouse wheel has no sideways axis, so map a vertical wheel onto the
       track while it still has room in that direction. At either end the
       event is handed back to the page, so the visitor can keep scrolling
       past this section instead of getting stuck on it. */
    track.addEventListener('wheel', (e) => {
        if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
        const maxScroll = track.scrollWidth - track.clientWidth;
        if (maxScroll <= 0) return;
        const forward = e.deltaY > 0;
        if ((forward && track.scrollLeft >= maxScroll - 1) ||
            (!forward && track.scrollLeft <= 0)) return;
        e.preventDefault();
        const unit = e.deltaMode === 1 ? 16 : e.deltaMode === 2 ? track.clientWidth : 1;
        pauseAutoSlide();
        track.scrollBy({ left: e.deltaY * unit, behavior: 'instant' });
        resumeAutoSlide(2500);
    }, { passive: false });

    // Modal / Lightbox handling
    let lastFocused = null;
    let currentIndex = 0;

    function openModal(data, index) {
        lastFocused = document.activeElement;
        pauseAutoSlide();

        // Remember where we are so the prev/next buttons can walk the gallery.
        if (typeof index === 'number' && index >= 0) {
            currentIndex = index;
        }

        renderModalCard();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
            modalClose.focus();
        }, 10);
    }

    /* Reads the explanation off whichever card is currently selected. The data
       lives on the card itself, so the image, the title and the text can never
       drift apart the way three duplicated copies of the same attributes could. */
    function renderModalCard() {
        const card = cards[currentIndex];
        if (!card) return;

        modalImg.src = card.getAttribute('data-img');
        modalImg.alt = card.getAttribute('data-title') || 'Berita';
        modalTitle.textContent = card.getAttribute('data-title');
        modalCategory.textContent = card.getAttribute('data-category-label');
        modalMeta.textContent = card.getAttribute('data-meta');
        modalDesc.textContent = card.getAttribute('data-desc');
        modalCounter.textContent = (currentIndex + 1) + ' / ' + cards.length;

        // The visitor should not be able to page past either end.
        if (modalPrev) modalPrev.disabled = currentIndex === 0;
        if (modalNext) modalNext.disabled = currentIndex === cards.length - 1;
    }

    /* Step to the neighbouring card. Clamped rather than wrapped: the buttons
       are disabled at each end, so going past them should not be possible by
       keyboard either. */
    function stepModal(direction) {
        const next = currentIndex + direction;
        if (next < 0 || next >= cards.length) return;
        currentIndex = next;
        renderModalCard();
    }

    function closeModal() {
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95');
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
            resumeAutoSlide();
            if (lastFocused) lastFocused.focus();
        }, 200);
    }

    // Keep Tab inside the dialog while it is open.
    modal.addEventListener('keydown', (e) => {
        if (e.key !== 'Tab') return;
        const focusable = modal.querySelectorAll('button, [href], [tabindex]:not([tabindex="-1"])');
        if (!focusable.length) return;
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    });

    /* A drag on the track scrolls the carousel. Without this guard the browser
       still fires a click at the end of the drag, which would pop the lightbox
       open every time someone swiped the gallery. Anything that moved more than
       a few pixels counts as a drag, not a tap. */
    let dragStartX = null;

    function isDrag(e) {
        return dragStartX !== null && Math.abs(e.clientX - dragStartX) > 5;
    }

    cards.forEach((card, index) => {
        card.addEventListener('mousedown', (e) => {
            dragStartX = e.clientX;
        });

        card.addEventListener('click', (e) => {
            if (isDrag(e)) return;

            // The zoom button lives inside the card. It opens the same lightbox,
            // so let the click through instead of opening it twice.
            if (e.target.closest('a')) return;

            openModal(null, index);
        });

        // role="button" has to answer the keyboard too, or the card is reachable
        // by Tab but cannot be opened without a mouse.
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ' || e.key === 'Spacebar') {
                e.preventDefault();
                openModal(null, index);
            }
        });
    });

    track.addEventListener('mouseup', () => {
        // Cleared after the click that mouseup triggers has been dispatched.
        setTimeout(() => { dragStartX = null; }, 0);
    });

    if (modalClose) modalClose.addEventListener('click', closeModal);
    if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }

    if (modalPrev) modalPrev.addEventListener('click', () => stepModal(-1));
    if (modalNext) modalNext.addEventListener('click', () => stepModal(1));

    document.addEventListener('keydown', (e) => {
        if (modal.classList.contains('hidden')) return;

        if (e.key === 'Escape') {
            closeModal();
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            stepModal(-1);
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            stepModal(1);
        }
    });
});
</script>

<!-- =========================================
     PROGRAM UTAMA SLIDER JAVASCRIPT
========================================= -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const programTrack = document.getElementById('programTrack');
    const programPrevBtn = document.getElementById('programPrevBtn');
    const programNextBtn = document.getElementById('programNextBtn');

    // Randomize the card order on every page load so the slider doesn't always
    // start in the same sequence. Fisher–Yates over the track's cards, then
    // re-append them in the new order. This runs before .program-card is
    // queried below, so every downstream feature (dots, prev/next, auto-slide,
    // drag) picks up the shuffled DOM order automatically.
    if (programTrack) {
        const shuffledCards = Array.from(programTrack.querySelectorAll('.program-card'));
        for (let i = shuffledCards.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [shuffledCards[i], shuffledCards[j]] = [shuffledCards[j], shuffledCards[i]];
        }
        shuffledCards.forEach(card => programTrack.appendChild(card));
    }

    const programCards = Array.from(document.querySelectorAll('.program-card'));
    const programDotsContainer = document.getElementById('programDots');
    const programAutoText = document.getElementById('programAutoText');
    const programAutoStatus = document.getElementById('programAutoStatus');

    if (!programTrack) return;

    // Build indicator dots based on cards
    function initProgramDots() {
        if (!programDotsContainer) return;
        programDotsContainer.innerHTML = '';
        programCards.forEach((card, index) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', `Program ke-${index + 1}`);
            dot.className = 'carousel-dot' + (index === 0 ? ' is-active' : '');
            dot.addEventListener('click', () => {
                const cardLeft = card.offsetLeft - programTrack.offsetLeft;
                programTrack.scrollTo({ left: cardLeft - 16, behavior: 'smooth' });
            });
            programDotsContainer.appendChild(dot);
        });
    }
    initProgramDots();

    // Active dot sync on scroll
    programTrack.addEventListener('scroll', () => {
        const scrollCenter = programTrack.scrollLeft + programTrack.clientWidth / 3;
        let activeIdx = 0;

        programCards.forEach((card, idx) => {
            const cardLeft = card.offsetLeft - programTrack.offsetLeft;
            if (scrollCenter >= cardLeft) {
                activeIdx = idx;
            }
        });

        if (programDotsContainer) {
            const dots = programDotsContainer.querySelectorAll('button');
            dots.forEach((d, i) => {
                if (i === activeIdx) {
                    d.className = 'w-6 h-2.5 rounded-full bg-blue-600 transition-all duration-200 cursor-pointer border-0 p-0';
                } else {
                    d.className = 'carousel-dot';
                }
            });
        }
    }, { passive: true });

    // Scroll step amount
    const getProgramScrollStep = () => {
        const firstCard = programTrack.querySelector('.program-card');
        return firstCard ? firstCard.offsetWidth + 24 : 340;
    };

    if (programPrevBtn) {
        programPrevBtn.addEventListener('click', () => {
            programTrack.scrollBy({ left: -getProgramScrollStep(), behavior: 'smooth' });
        });
    }

    if (programNextBtn) {
        programNextBtn.addEventListener('click', () => {
            const maxScroll = programTrack.scrollWidth - programTrack.clientWidth;
            if (programTrack.scrollLeft >= maxScroll - 15) {
                programTrack.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                programTrack.scrollBy({ left: getProgramScrollStep(), behavior: 'smooth' });
            }
        });
    }

    // Auto sliding functionality
    let autoInterval = null;
    let isUserInteracting = false;

    function startProgramAutoSlide() {
        if (autoInterval) clearInterval(autoInterval);
        autoInterval = setInterval(() => {
            if (isUserInteracting) return;
            const maxScroll = programTrack.scrollWidth - programTrack.clientWidth;
            if (programTrack.scrollLeft >= maxScroll - 15) {
                programTrack.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                programTrack.scrollBy({ left: getProgramScrollStep(), behavior: 'smooth' });
            }
        }, 4000);
    }

    function pauseProgramAutoSlide() {
        isUserInteracting = true;
        if (programAutoStatus) programAutoStatus.className = 'w-2 h-2 rounded-full bg-amber-500';
        if (programAutoText) programAutoText.textContent = 'Auto-slider jeda';
    }

    function resumeProgramAutoSlide() {
        isUserInteracting = false;
        if (programAutoStatus) programAutoStatus.className = 'w-2 h-2 rounded-full bg-emerald-500';
        if (programAutoText) programAutoText.textContent = 'Auto-slider aktif';
    }

    programTrack.addEventListener('mouseenter', pauseProgramAutoSlide);
    programTrack.addEventListener('mouseleave', resumeProgramAutoSlide);
    programTrack.addEventListener('touchstart', pauseProgramAutoSlide, { passive: true });
    programTrack.addEventListener('touchend', () => setTimeout(resumeProgramAutoSlide, 2000));

    startProgramAutoSlide();

    // Drag to scroll
    let isDown = false;
    let startX = 0;
    let scrollLeftVal = 0;
    let hasDragged = false;

    programTrack.addEventListener('mousedown', (e) => {
        isDown = true;
        hasDragged = false;
        pauseProgramAutoSlide();
        startX = e.pageX - programTrack.offsetLeft;
        scrollLeftVal = programTrack.scrollLeft;
    });

    programTrack.addEventListener('mouseleave', () => {
        isDown = false;
    });

    programTrack.addEventListener('mouseup', () => {
        isDown = false;
    });

    programTrack.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - programTrack.offsetLeft;
        const walk = (x - startX) * 1.5;
        if (Math.abs(walk) > 6) {
            hasDragged = true;
        }
        programTrack.scrollLeft = scrollLeftVal - walk;
    });

    // Prevent accidental navigation when user dragged the cards
    programTrack.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', (e) => {
            if (hasDragged) {
                e.preventDefault();
                hasDragged = false;
            }
        });
    });
});
</script>

<section class="section-4 relative overflow-hidden bg-[#020617] text-white border-t border-white/10">
        <style>
            .section-4 { background:#020617 !important; padding:0 !important; }

            /* The footer is set in Plus Jakarta Sans while the rest of the page
               stays in Poppins. Poppins is a geometric sans: at 13-14px its
               perfectly circular o/e and short apertures read flat and stiff,
               which is what made this footer feel rigid. Plus Jakarta Sans is
               humanist, so it carries more warmth at small sizes without
               changing the brand voice. Font-family is declared here rather
               than through Tailwind so it wins over any utility added later. */
            .section-4,
            .section-4 a,
            .section-4 h2,
            .section-4 h3,
            .section-4 p,
            .section-4 button,
            .section-4 span {
                font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif;
            }
            /* Column heads sit on the same colour as the links under them, so
               weight and tracking have to do the separating. */
            .section-4 h2 {
                font-weight: 800;
                letter-spacing: -0.01em;
            }
            .footer-link { font-weight: 500; }

            /* One hover colour for every link in the footer. These were three
               different blues and the contact rows slid sideways, so the same
               action read as three different actions. */
            .footer-link{ transition: color .15s ease; }
            .footer-link:hover, .footer-link:focus-visible{ color:#93C5FD; }
            .footer-contact-row{ transition: background .15s ease, border-color .15s ease; }
            .footer-contact-row:hover{ background:rgba(255,255,255,.06); border-color:rgba(255,255,255,.16); }

            /* The email address is one long token. At the lg breakpoint the
               Kontak column is only about 220px wide, so give the address room
               to wrap instead of spilling past the card edge. */
            .section-4 .footer-contact-row a { overflow-wrap: anywhere; }

            /* "Tentang Kami" used to be a ghost pill sitting next to a solid
               white button, so it read as an afterthought and was hidden below
               sm. It now leads the row: brand gradient, its own glow, an arrow
               that slides on hover, and no breakpoint hiding it.
               Both gradient stops clear 4.5:1 with white text (#2563EB = 5.17,
               #0A62F0 = 5.22). */
            .footer-cta-about{
                display:inline-flex;
                align-items:center;
                justify-content:center;
                gap:.6rem;
                min-height:44px;
                padding:.9rem 1.7rem;
                border-radius:999px;
                background:linear-gradient(135deg,#2563EB 0%,#0A62F0 60%,#3B82F6 100%);
                background-position:0% 50%;
                background-size:180% 180%;
                color:#fff;
                font-size:.9375rem;
                font-weight:800;
                letter-spacing:.01em;
                text-decoration:none;
                box-shadow:0 14px 30px -10px rgba(37,99,235,.9);
                transition:transform .2s ease, box-shadow .2s ease, background-position .35s ease;
            }
            .footer-cta-about:hover,
            .footer-cta-about:focus-visible{
                background-position:100% 50%;
                transform:translateY(-2px);
                box-shadow:0 20px 38px -10px rgba(37,99,235,1);
            }
            .footer-cta-about .cta-arrow{
                display:inline-grid;
                place-items:center;
                width:1.5rem;
                height:1.5rem;
                border-radius:999px;
                background:rgba(255,255,255,.24);
                font-size:.8125rem;
                line-height:1;
                transition:transform .2s ease;
            }
            .footer-cta-about:hover .cta-arrow,
            .footer-cta-about:focus-visible .cta-arrow{ transform:translateX(4px); }

            /* css/app.css declares `a, a:hover { color:#ffffff !important }`,
               which outranks the Tailwind `hover:text-slate-900` that used to
               sit here. The pill turned white on hover while its label stayed
               white, so the text vanished. The hover state is therefore
               re-declared with !important on a (0,2,0) selector, which beats
               `a:hover` at (0,1,1), and the border goes solid so it does not
               dissolve into the white fill. */
            .footer-cta-maps{
                color:#fff !important;
                transition:background-color .2s ease, border-color .2s ease, color .2s ease, transform .2s ease;
            }
            .footer-cta-maps:hover,
            .footer-cta-maps:focus-visible{
                background:#fff;
                border-color:#fff;
                color:#0F172A !important;
                transform:translateY(-2px);
            }

            @media (min-width:1024px) and (max-height:900px){
                .section-4 .pt-8{ padding-top:1rem; }
                .section-4 .p-5{ padding:.9rem 1rem; }
                .section-4 .py-10{ padding-top:1.25rem; padding-bottom:1.25rem; }
                .section-4 .py-4{ padding-top:.6rem; padding-bottom:.6rem; }
                .section-4 .mt-6{ margin-top:1rem; }
                .section-4 .gap-8{ row-gap:1rem; }
                .section-4 .footer-cta-about{ min-height:40px; padding:.65rem 1.3rem; }
            }

            @media (prefers-reduced-motion: reduce){
                .footer-cta-about,
                .footer-cta-about .cta-arrow,
                .footer-cta-maps{ transition:none; }
                .footer-cta-about:hover,
                .footer-cta-maps:hover{ transform:none; }
            }
        </style>
        <div class="section-fit">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-10">
            <div class="relative overflow-hidden rounded-xl border border-white/35 bg-white/[0.04] p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div>
                    <h3 class="m-0 text-white font-semibold text-[17px] sm:text-lg leading-tight">Siap Akselerasi SDM Organisasi Anda?</h3>
                    <p class="m-0 mt-1.5 text-slate-300 text-xs sm:text-sm leading-relaxed max-w-xl">Konsultasi dengan tim Denpasar Institute untuk memetakan kebutuhan SOP, diklat, dan asesmen kompetensi.</p>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    <a href="#tentang-kami" class="footer-cta-about">Tentang Kami <span class="cta-arrow" aria-hidden="true">&#8594;</span></a>
                    <a href="/kolaborasi" class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-semibold hover:bg-blue-600 hover:text-white transition-colors duration-200 no-underline">Ajukan Kolaborasi</a>
                </div>
            </div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 grid grid-cols-2 md:grid-cols-12 gap-x-5 gap-y-8 lg:gap-6">
            <div class="col-span-2 md:col-span-12 lg:col-span-5">
                <div class="flex items-center gap-3">
                    <div class="w-[52px] h-[52px] rounded-lg bg-white flex items-center justify-center shrink-0">
                        <img class="!w-9 !h-9 object-contain" src="{{ asset('images/logoDI.png') }}" alt="Logo Denpasar Institute">
                    </div>
                    <div class="text-left">
                        <h3 class="m-0 text-white font-semibold tracking-tight text-[15px] leading-none">DENPASAR INSTITUTE</h3>
                        <p class="m-0 mt-1.5 text-[11px] font-medium tracking-[0.08em] text-slate-400 uppercase">Pusat Kajian Publik - Sejak 2017</p>
                    </div>
                </div>
                <p class="m-0 mt-6 text-slate-300 text-sm leading-relaxed max-w-md">Lembaga riset independen yang menghasilkan penelitian dan analisis kebijakan publik untuk mendukung pembangunan Indonesia yang berkelanjutan, berbasis data &amp; kolaborasi.</p>
                <div class="flex flex-wrap gap-2 mt-6">
                    <span class="px-3 py-1.5 border border-white/15 text-[11px] font-medium text-slate-300">Riset Independen</span>
                    <span class="px-3 py-1.5 border border-white/15 text-[11px] font-medium text-slate-300">Berdiri sejak 2017</span>
                    <span class="px-3 py-1.5 border border-white/15 text-[11px] font-medium text-slate-300">Tonja, Denpasar</span>
                </div>
            </div>
            <div class="md:col-span-3 lg:col-span-2 lg:pl-4">
                <h2 class="m-0 mb-4 max-md:flex max-md:items-center text-white font-semibold text-sm">Navigasi</h2>
                <nav class="flex flex-col gap-2.5">
                    <a href="/" class="footer-link text-slate-300 text-sm no-underline">Beranda</a>
                    <a href="#tentang-kami" class="footer-link text-slate-300 text-sm no-underline">Tentang</a>
                    <a href="#berita-terkini" class="footer-link text-slate-300 text-sm no-underline">Berita</a>
                    <a href="#program" class="footer-link text-slate-300 text-sm no-underline">Program Kami</a>
                </nav>
            </div>
            <div class="md:col-span-4 lg:col-span-2">
                <h2 class="m-0 mb-4 max-md:flex max-md:items-center text-white font-semibold text-sm">Program</h2>
                <div class="flex flex-col gap-2">
                    <a href="/sop" class="footer-link text-slate-300 text-sm no-underline">SOP</a>
                    <a href="/interview" class="footer-link text-slate-300 text-sm no-underline">Interview Coaching</a>
                    <a href="/diklat" class="footer-link text-slate-300 text-sm no-underline">Diklat Jabatan</a>
                    <a href="/karir-dosen" class="footer-link text-slate-300 text-sm no-underline">Karir Dosen</a>
                    <a href="/lokakarya" class="footer-link text-slate-300 text-sm no-underline">Lokakarya SDM</a>
                    <a href="/training" class="footer-link text-slate-300 text-sm no-underline">In House Training</a>
                    <a href="/sdm" class="footer-link text-slate-300 text-sm no-underline">Diklat SDM</a>
                    <a href="/tailor" class="footer-link text-slate-300 text-sm no-underline">Tailor-Made</a>
                </div>
            </div>
            <div class="col-span-2 md:col-span-5 lg:col-span-3">
                <h2 class="m-0 mb-4 max-md:flex max-md:items-center text-white font-semibold text-sm">Kontak</h2>
                <div class="flex flex-col gap-3">
                    <div class="footer-contact-row flex items-start gap-3 p-3 border border-white/10">
                        <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0"><img class="!w-4 !h-4 !m-0" src="{{ asset('images/location.svg') }}" alt="" aria-hidden="true" style="filter: invert(28%) sepia(98%) saturate(2200%) hue-rotate(210deg);"></div>
                        <div class="min-w-0"><p class="m-0 text-[11px] font-medium tracking-[0.08em] uppercase text-slate-400 leading-none">Alamat</p><p class="m-0 mt-1 text-sm text-white leading-tight">Jl. Genetri IV, Tonja - Denpasar, Bali</p></div>
                    </div>
                    <div class="footer-contact-row flex items-start gap-3 p-3 border border-white/10">
                        <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0"><img class="!w-4 !h-4 !m-0" src="{{ asset('images/phone.svg') }}" alt="" aria-hidden="true" style="filter: invert(28%) sepia(98%) saturate(2200%) hue-rotate(210deg);"></div>
                        <div class="min-w-0"><p class="m-0 text-[11px] font-medium tracking-[0.08em] uppercase text-slate-400 leading-none">WhatsApp</p><a href="https://wa.me/6287865309966?text=Halo%20Denpasar%20Institute%2C%20saya%20ingin%20menanyakan%20informasi%20lebih%20lanjut%20mengenai%20program%20dan%20layanan%20yang%20tersedia.%20Terima%20kasih." target="_blank" rel="noopener noreferrer" class="footer-link m-0 mt-1 inline-block text-sm text-white no-underline leading-tight">087865309966</a></div>
                    </div>
                    <div class="footer-contact-row flex items-start gap-3 p-3 border border-white/10">
                        <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0"><img class="!w-4 !h-4 !m-0" src="{{ asset('images/email.svg') }}" alt="" aria-hidden="true" style="filter: invert(28%) sepia(98%) saturate(2200%) hue-rotate(210deg);"></div>
                        <div class="min-w-0"><p class="m-0 text-[11px] font-medium tracking-[0.08em] uppercase text-slate-400 leading-none">Email</p><a href="mailto:halo@denpasarinstitute.com" class="footer-link m-0 mt-1 inline-block text-sm text-white no-underline leading-tight">halo@denpasarinstitute.com</a></div>
                    </div>
                    <a href="https://maps.google.com/?q=Jl.+Genetri+IV+Tonja+Denpasar" target="_blank" rel="noopener noreferrer" class="footer-cta-maps mt-1 inline-flex items-center justify-center w-full min-h-[44px] px-4 py-2.5 rounded-full border border-white/25 text-xs font-semibold no-underline">Lihat di Google Maps</a>
                </div>
            </div>
        </div>
        <div class="relative border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="m-0 text-xs text-slate-400 text-center sm:text-left">&copy; <span id="footerYear"></span> Denpasar Institute, Pusat Kajian Publik.</p>
            </div>
        </div>
        </div>
        <script>document.getElementById('footerYear').textContent = new Date().getFullYear();</script>
    </section>

    <script>
        /* Tiap section dipaksa setinggi 100vh di laptop. Bila tinggi alami
           isinya melebihi frame, isi itu diperkecil (scale) secukupnya agar
           semuanya tetap terlihat, tanpa memotong konten dan tanpa
           memunculkan scrollbar di dalam section. */
        (function () {
            var laptop = window.matchMedia('(min-width: 1024px)');
            var sections = document.querySelectorAll('body > section');

            function fitSection(section) {
                var content = section.querySelector(':scope > .section-fit');
                if (!content) return;

                content.style.transform = '';
                if (!laptop.matches) return;

                var styles = getComputedStyle(section);
                var available = section.clientHeight
                    - parseFloat(styles.paddingTop)
                    - parseFloat(styles.paddingBottom)
                    - 6;

                var needed = content.getBoundingClientRect().height;
                if (!needed || available <= 0) return;

                var scale = Math.min(1, available / needed);
                if (scale < 0.999) {
                    content.style.transform = 'scale(' + scale.toFixed(4) + ')';
                }
            }

            function fitAll() {
                sections.forEach(fitSection);
            }

            var frame = 0;
            function schedule() {
                cancelAnimationFrame(frame);
                frame = requestAnimationFrame(fitAll);
            }

            window.addEventListener('resize', schedule);
            window.addEventListener('orientationchange', schedule);
            window.addEventListener('DOMContentLoaded', schedule);
            window.addEventListener('load', schedule);
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(schedule);
            }
            setTimeout(schedule, 300);
            schedule();
        })();
    </script>

</body>
</html>
