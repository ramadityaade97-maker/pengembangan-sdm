<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOP: Standar Operasional Prosedur | Denpasar Institute</title>
    <meta name="description" content="Penyusunan SOP yang jelas, terukur, dan sesuai karakter organisasi. Denpasar Institute adalah pusat kajian publik sejak 2017.">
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

      /* Page-local only. app.css is shared with welcome, interview and diklat,
         so anything specific to this page stays here. */
      .sop-rule{background:#60A5FA}
      .sop-step{position:relative}
      .sop-step::before{
        content:'';position:absolute;left:1.375rem;top:2.75rem;bottom:-1.5rem;
        width:1px;background:#cbd5e1
      }
      .sop-step:last-child::before{display:none}
      @media (min-width:768px){
        .sop-step::before{left:2.25rem}
      }
      @media (prefers-reduced-motion:reduce){
        .sop-step::before{transition:none}
      }
    </style>
</head>
<body class="antialiased">

<!-- NAV: shared classes from app.css, kept identical to the other pages -->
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
     Dark, and it stays dark: a research institute reads as serious on a dark
     field. What was removed is the ornament, not the mood. Six blurred orbs and
     three animation delays used to sit behind this heading. The orbs did
     nothing at all, because .sop-glow was never defined in any stylesheet, so
     only the Tailwind blur was ever painted. One tinted panel now marks the
     edge of the text column instead. -->
<section class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-28 pb-10 sm:pb-12">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <div class="lg:col-span-7">
                <nav aria-label="Remah roti" class="flex flex-wrap items-center gap-2 text-[12px]">
                    <a href="/" class="text-slate-300 hover:text-white no-underline">Beranda</a>
                    <span class="text-slate-400">/</span>
                    <a href="/#program" class="text-slate-300 hover:text-white no-underline">Program</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-white">SOP</span>
                </nav>

                <h1 class="m-0 mt-6 display-type display-type-xl text-white">
                    <span class="block">Standar</span>
                    <span class="block">Operasional</span>
                    <span class="block display-accent">Prosedur</span>
                </h1>

                <div class="mt-6 w-20 h-[3px] sop-rule"></div>

                <p class="m-0 mt-6 text-slate-300 text-sm sm:text-[15px] leading-relaxed max-w-xl">
                    SOP yang <span class="text-white font-medium">jelas, terukur, dan sesuai karakter organisasi</span>
                    untuk mengurangi kesalahan, mempercepat onboarding, dan menjaga layanan tetap berjalan dalam berbagai situasi.
                </p>

                <p class="m-0 mt-4 text-slate-400 text-sm leading-relaxed max-w-xl">
                    Dirancang tailor-made untuk lembaga dan perusahaan. Standar nasional hanya jadi acuan awal,
                    dokumen akhirnya mengikuti proses kerja yang benar-benar berjalan di organisasi Anda.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3">
                    <a href="/kolaborasi" class="inline-flex items-center px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-bold shadow-[0_10px_30px_rgba(0,0,0,.25)] no-underline hover:bg-slate-100 transition-colors">Konsultasi SOP</a>
                    <a href="#manfaat" class="text-sm font-semibold text-slate-300 no-underline hover:text-white transition-colors">Lihat manfaat</a>
                </div>

                <dl class="mt-8 pt-6 border-t border-white/10 flex flex-wrap gap-x-10 gap-y-4 text-sm">
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Acuan</dt>
                        <dd class="m-0 mt-1 text-slate-200">Permenpan No. PER/21/M-PAN/11/2008</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Cakupan</dt>
                        <dd class="m-0 mt-1 text-slate-200">Bali dan nasional</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 text-[11px] font-semibold tracking-[0.08em] uppercase">Bentuk</dt>
                        <dd class="m-0 mt-1 text-slate-200">Tailor-made</dd>
                    </div>
                </dl>
            </div>

            <!-- Real photo, already used on the beranda as the SOP illustration,
                 so nothing on this page is invented. The list underneath it
                 describes what the finished document contains, which a reader can
                 check against the sections further down this page. -->
            <div class="lg:col-span-5">
                <figure class="m-0">
                    <img src="{{ asset('images/hero-2.png') }}" alt="Dua orang menyusun dokumen di meja kerja" class="w-full h-56 sm:h-72 lg:h-80 object-cover rounded-2xl">
                    <figcaption class="m-0 mt-3 text-xs text-slate-400 leading-relaxed">
                        Penyusunan SOP dimulai dari memverifikasi proses yang sedang berjalan, bukan dari dokumen kosong.
                    </figcaption>
                </figure>

                <div class="mt-6 pt-6 border-t border-white/10">
                    <h2 class="m-0 text-xs font-bold tracking-[0.08em] uppercase text-slate-400">Isi dokumen</h2>
                    <ul class="m-0 mt-4 p-0 list-none space-y-3">
                        <li class="flex items-baseline gap-3">
                            <span class="text-[11px] font-bold text-blue-400 w-10 shrink-0">01</span>
                            <span class="text-sm text-slate-300 leading-relaxed">Proses kerja yang diaudit, apa adanya</span>
                        </li>
                        <li class="flex items-baseline gap-3">
                            <span class="text-[11px] font-bold text-blue-400 w-10 shrink-0">02</span>
                            <span class="text-sm text-slate-300 leading-relaxed">Penetapan Jabatan dan wewenang yang jelas</span>
                        </li>
                        <li class="flex items-baseline gap-3">
                            <span class="text-[11px] font-bold text-blue-400 w-10 shrink-0">03</span>
                            <span class="text-sm text-slate-300 leading-relaxed">Kriteria keberhasilan yang bisa diukur</span>
                        </li>
                        <li class="flex items-baseline gap-3">
                            <span class="text-[11px] font-bold text-blue-400 w-10 shrink-0">04</span>
                            <span class="text-sm text-slate-300 leading-relaxed">Format pencatatan yang sudah dipakai staf</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TENTANG SOP =====
     Asymmetric two column. The left column is an argument in prose, the right
     is the short version of it. -->
<section class="relative bg-[#f8fafc] border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
            <div class="lg:col-span-5">
                <h2 class="m-0 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Mengapa SOP menentukan cara organisasi berjalan
                </h2>
                <div class="mt-4 space-y-4 text-slate-600 text-sm leading-relaxed">
                    <p class="m-0">
                        Standar Operasional Prosedur memberi kepastian cara kerja. Ia mengurangi kelalaian
                        karena langkah berikutnya tidak lagi bergantung pada ingatan orang yang sedang
                        menangani pekerjaan itu, dan menjadi acuan pengembangan kompetensi karena kompetensi
                        yang dibutuhkan bisa dibaca langsung dari dokumennya.
                    </p>
                    <p class="m-0">
                        Dari sebuah SOP, terlihat aspek kompetensi apa yang harus dipenuhi setiap karyawan.
                        Dari sana kompetensi itu bisa dilatih, diukur, dan disusun ulang.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Tentang SOP</p>
                <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                    Fondasi pengembangan SDM yang berkelanjutan
                </h2>
                <p class="m-0 mt-4 text-slate-600 text-sm leading-relaxed">
                    Standar Operasional Prosedur memberi berbagai keuntungan bagi perusahaan, salah satunya
                    untuk mengembangkan sumber daya manusia. Dari implementasi SOP pelatihan dan pengembangan
                    SDM dapat diketahui berbagai aspek kompetensi yang dibutuhkan untuk memenuhi persyaratan
                    implementasi SOP bagi setiap karyawan.
                </p>

                <dl class="mt-7 grid sm:grid-cols-3 gap-x-6 gap-y-5 border-t border-slate-200 pt-6">
                    <div>
                        <dt class="font-bold text-slate-900 text-sm">Konsistensi</dt>
                        <dd class="m-0 mt-1 text-xs text-slate-500 leading-relaxed">Cara kerja yang sama, hasil yang terprediksi.</dd>
                    </div>
                    <div>
                        <dt class="font-bold text-slate-900 text-sm">Akuntabilitas</dt>
                        <dd class="m-0 mt-1 text-xs text-slate-500 leading-relaxed">Tanggung jawab terdokumentasi jelas.</dd>
                    </div>
                    <div>
                        <dt class="font-bold text-slate-900 text-sm">Skalabilitas</dt>
                        <dd class="m-0 mt-1 text-xs text-slate-500 leading-relaxed">Mudah direplikasi lintas unit dan cabang.</dd>
                    </div>
                </dl>

                <blockquote class="m-0 mt-6 pl-4 border-l-2 border-blue-600 text-slate-700 text-sm leading-relaxed">
                    Pergulatan bisnis menunjukkan organisasi akan mampu bertahan dan terus berkembang
                    jika memiliki SOP yang jelas dan terukur.
                    <footer class="mt-2 text-xs text-slate-500">Denpasar Institute</footer>
                </blockquote>
            </div>
        </div>
    </div>
</section>

<!-- ===== REKAM JEJAK =====
     A tracked record, laid out as a sequence rather than a grid of steps.
     The three sections above are two columns, a definition list and a pull
     quote. This one is a vertical timeline, so the page does not repeat itself. -->
<section class="relative bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Siklus penyusunan</p>
        <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
            Empat tahap, dan siklus itu kembali ke awal
        </h2>
        <p class="m-0 mt-4 text-slate-500 text-sm leading-relaxed max-w-2xl">
            Jika hasil evaluasi menuntut penyempurnaan, atau ada proses baru yang perlu distandarkan,
            penyusunan kembali ke tahap pertama. Pendekatan iteratif inilah yang membuat dokumen tetap
            relevan setelah organisasi mengubah cara kerjanya.
        </p>

        <ol class="m-0 mt-8 p-0 list-none">
            <li class="sop-step pl-14 md:pl-20 pb-8">
                <span class="absolute left-0 top-0 w-11 h-11 md:w-14 md:h-14 rounded-full border border-slate-300 bg-white text-slate-900 font-bold text-sm md:text-base flex items-center justify-center">01</span>
                <h3 class="m-0 font-bold text-slate-900 text-[15px]">SOP Need Assessment</h3>
                <p class="m-0 mt-1.5 text-sm text-slate-600 leading-relaxed max-w-2xl">
                    Penilaian kebutuhan: memetakan proses, risiko, dan kompetensi yang dibutuhkan.
                </p>
            </li>
            <li class="sop-step pl-14 md:pl-20 pb-8">
                <span class="absolute left-0 top-0 w-11 h-11 md:w-14 md:h-14 rounded-full border border-slate-300 bg-white text-slate-900 font-bold text-sm md:text-base flex items-center justify-center">02</span>
                <h3 class="m-0 font-bold text-slate-900 text-[15px]">SOP Development</h3>
                <p class="m-0 mt-1.5 text-sm text-slate-600 leading-relaxed max-w-2xl">
                    Pengembangan dokumen SOP yang jelas, ringkas, dan sesuai karakter organisasi.
                </p>
            </li>
            <li class="sop-step pl-14 md:pl-20 pb-8">
                <span class="absolute left-0 top-0 w-11 h-11 md:w-14 md:h-14 rounded-full border border-slate-300 bg-white text-slate-900 font-bold text-sm md:text-base flex items-center justify-center">03</span>
                <h3 class="m-0 font-bold text-slate-900 text-[15px]">SOP Implementation</h3>
                <p class="m-0 mt-1.5 text-sm text-slate-600 leading-relaxed max-w-2xl">
                    Penerapan dan sosialisasi, pelatihan pengguna, serta pendampingan awal.
                </p>
            </li>
            <li class="sop-step pl-14 md:pl-20">
                <span class="absolute left-0 top-0 w-11 h-11 md:w-14 md:h-14 rounded-full border border-slate-300 bg-white text-slate-900 font-bold text-sm md:text-base flex items-center justify-center">04</span>
                <h3 class="m-0 font-bold text-slate-900 text-[15px]">Monitoring &amp; Evaluation</h3>
                <p class="m-0 mt-1.5 text-sm text-slate-600 leading-relaxed max-w-2xl">
                    Pemantauan, evaluasi, dan penyempurnaan. Kembali ke assessment bila perlu SOP baru.
                </p>
            </li>
        </ol>
    </div>
</section>

<!-- ===== MANFAAT =====
     Nine items in two columns, divided by hairlines instead of nine separate
     cards. Nine cards is the point where a list stops being a list. The
     numbers here are count facts a reader can verify by counting the rows,
     which is why they can stay. -->
<section id="manfaat" class="relative bg-[#f8fafc] border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="max-w-3xl">
            <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-600">Manfaat SOP</p>
            <h2 class="m-0 mt-2 text-slate-900 font-bold text-[22px] sm:text-[26px] leading-tight">
                Sembilan manfaat yang bisa ditunjuk ke dokumennya
            </h2>
            <p class="m-0 mt-4 text-slate-500 text-sm leading-relaxed">
                Dirangkum dari Permenpan No. PER/21/M-PAN/11/2008. Setiap poin di bawah bisa ditelusuri
                ke bagian tertentu dari SOP yang disusun.
            </p>
        </div>

        <ol class="m-0 mt-8 p-0 list-none grid sm:grid-cols-2 gap-x-10 sm:gap-x-14">
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">01</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Standarisasi cara kerja</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Memberi standar penyelesaian pekerjaan khusus, mengurangi kesalahan dan kelalaian.</p>
                </div>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">02</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Kemandirian staf</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Staf lebih mandiri, tidak tergantung intervensi manajemen, sehingga keterlibatan pimpinan harian berkurang.</p>
                </div>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">03</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Akuntabilitas jelas</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Mendokumentasikan tanggung jawab khusus dalam melaksanakan tugas.</p>
                </div>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">04</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Ukuran kinerja</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Memberi ukuran standar kinerja, yaitu cara konkret memperbaiki dan mengevaluasi usaha.</p>
                </div>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">05</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Bahan training</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Menjadi materi onboarding agar pegawai baru cepat menguasai tugasnya.</p>
                </div>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">06</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Citra efisien</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Menunjukkan organisasi efisien dan dikelola dengan baik.</p>
                </div>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">07</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Pedoman layanan harian</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Pedoman bagi setiap pegawai unit pelayanan dalam pemberian layanan sehari-hari.</p>
                </div>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">08</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Tanpa tumpang tindih</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Menghindari duplikasi tugas dan membantu penelusuran kesalahan prosedural.</p>
                </div>
            </li>
            <li class="py-4 border-t border-slate-200 flex gap-5">
                <span class="text-xs font-bold text-blue-600 pt-1 w-7 shrink-0">09</span>
                <div>
                    <h3 class="m-0 font-bold text-slate-900 text-sm">Layanan tetap berjalan</h3>
                    <p class="m-0 mt-1 text-sm text-slate-600 leading-relaxed">Menjamin proses pelayanan tetap berjalan dalam berbagai situasi.</p>
                </div>
            </li>
        </ol>
    </div>
</section>

<!-- ===== REKAM JEJAK PENGGUNAAN =====
     The three numbers here are asserted by the owner and carry no public
     source. They are kept at the owner's instruction rather than because they
     are verifiable, so they sit in a footnote position instead of being
     promoted into the hero as proof. -->
<section class="relative bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            <div class="lg:col-span-7">
                <h2 class="m-0 text-slate-900 font-bold text-[18px] sm:text-[20px] leading-tight">
                   Dibuat tailor-made, bukan template generik
                </h2>
                <p class="m-0 mt-3 text-slate-600 text-sm leading-relaxed max-w-2xl">
                    Kami menyesuaikan SOP dengan karakter organisasi dan cakupan kerja lembaga atau
                    perusahaan Anda. Struktur dokumen mengikuti proses yang benar-benar berjalan, bukan
                    kolom yang sama persis untuk semua klien.
                </p>
                <a href="/kolaborasi" class="m-0 mt-5 inline-flex items-center px-5 py-2.5 rounded-full bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold no-underline transition-colors">Konsultasi kebutuhan</a>
            </div>
            <div class="lg:col-span-5">
                <dl class="m-0 grid grid-cols-3 gap-4 border-t border-slate-200 pt-5">
                    <div>
                        <dt class="text-[11px] font-semibold tracking-[0.08em] uppercase text-slate-500">Peserta</dt>
                        <dd class="m-0 mt-1 text-2xl font-bold text-slate-900">500+</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-semibold tracking-[0.08em] uppercase text-slate-500">Pelatihan</dt>
                        <dd class="m-0 mt-1 text-2xl font-bold text-slate-900">25+</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] font-semibold tracking-[0.08em] uppercase text-slate-500">Terstandar</dt>
                        <dd class="m-0 mt-1 text-2xl font-bold text-slate-900">100%</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>

<!-- ===== CTA =====
     Dark again to close the page the way the hero opened it. -->
<section id="kontak-sop" class="relative overflow-hidden bg-[#020617]">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7">
                <p class="m-0 text-[11px] font-bold tracking-[0.08em] uppercase text-blue-300">Hubungi kami</p>
                <h2 class="m-0 mt-3 text-white font-bold text-[22px] sm:text-[26px] leading-tight">
                    Ceritakan bagian mana dari kerja Anda yang paling sering menghambat
                </h2>
                <p class="m-0 mt-4 text-slate-300 text-sm leading-relaxed max-w-xl">
                    Mulai dari assessment. Kami petakan proses, risiko, dan kompetensi yang terlibat,
                    lalu susun standar yang bisa langsung dipakai staf.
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

<!-- FOOTER: shared structure, kept in step with the other pages -->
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
                <a href="/sop" class="text-white font-semibold no-underline">SOP</a>
                <a href="/interview" class="text-slate-300 no-underline hover:text-white">Interview Coaching</a>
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