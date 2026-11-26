<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Kolaborasi | Denpasar Institute</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/legacy.css') }}">
</head>
<body>
    <a class="skip-link" href="#main">Lompat ke konten utama</a>

    <nav class="inbox-bar" aria-label="Navigasi pengelola">
        <a href="/" class="inbox-brand">
            <img src="{{ asset('images/logoDI.png') }}" alt="Logo Denpasar Institute" width="40" height="40">
            <span>Denpasar Institute</span>
        </a>
        <div class="inbox-bar-right">
            <span class="inbox-who">{{ auth()->user()->email }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-quiet">Keluar</button>
            </form>
        </div>
    </nav>

    <main id="main" class="section-body">
        <div class="wrap-wide">

            <div class="inbox-head">
                <h1>Pengajuan kolaborasi</h1>
                <p>
                    {{ $total }} pengajuan tercatat.
                    Halaman ini berisi data kontak pengirim, jadi jangan dibagikan.
                </p>
            </div>

            @if ($requests->isEmpty())
                {{-- R-27: say why it is empty and what fills it. --}}
                <div class="inbox-empty">
                    <h2>Belum ada pengajuan</h2>
                    <p>
                        Belum ada yang mengisi formulir di halaman
                        <a href="/kolaborasi">Ajukan Kolaborasi</a>.
                        Pengajuan baru akan muncul di sini begitu dikirim.
                    </p>
                </div>
            @else
                <ol class="inbox-list">
                    @foreach ($requests as $r)
                        <li class="inbox-item">
                            <div class="inbox-item-head">
                                <h2>{{ $r->name }}</h2>
                                <time datetime="{{ $r->created_at->toIso8601String() }}">
                                    {{ $r->created_at->translatedFormat('d M Y, H:i') }}
                                </time>
                            </div>

                            <dl class="inbox-meta">
                                <div>
                                    <dt>Organisasi</dt>
                                    <dd>{{ $r->organisation }}</dd>
                                </div>
                                <div>
                                    <dt>Email</dt>
                                    <dd><a href="mailto:{{ $r->email }}">{{ $r->email }}</a></dd>
                                </div>
                                <div>
                                    <dt>Telepon</dt>
                                    <dd>
                                        @if ($r->phone)
                                            <a href="tel:{{ $r->phone }}">{{ $r->phone }}</a>
                                        @else
                                            <span class="inbox-empty-value">tidak diisi</span>
                                        @endif
                                    </dd>
                                </div>
                            </dl>

                            <div class="inbox-message">
                                <p>{{ $r->message }}</p>
                            </div>

                            <div class="inbox-item-foot">
                                <a class="btn-quiet" href="mailto:{{ $r->email }}?subject={{ rawurlencode('Re: Permintaan kolaborasi dari '.$r->name) }}">Balas lewat email</a>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif

            <section class="inbox-settings" aria-labelledby="settings-heading">
                <h2 id="settings-heading">Akun Anda</h2>
                <p class="inbox-settings-lede">
                    Masuk sebagai {{ auth()->user()->email }}. Mengganti kata sandi
                    akan mengeluarkan akun ini dari sesi lain.
                </p>

                @if (session('status') === 'password-updated')
                    <div class="notice notice-ok" role="status">
                        <h2>Kata sandi diperbarui</h2>
                        <p>Gunakan kata sandi baru saat masuk berikutnya.</p>
                    </div>
                @endif

                @if ($errors->updatePassword->any())
                    <div class="notice notice-error" role="alert">
                        <h2>Kata sandi belum bisa disimpan</h2>
                        <p>Periksa isian di bawah, lalu coba lagi.</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}" class="inbox-settings-form">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label for="current_password">Kata sandi sekarang</label>
                        <div class="password-wrap">
                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                required
                                autocomplete="current-password"
                                data-password-toggle
                                @error('current_password') aria-invalid="true" aria-describedby="current_password-error" @enderror
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                data-password-toggle-button
                                aria-controls="current_password"
                                aria-label="Tampilkan kata sandi"
                            >Lihat</button>
                        </div>
                        @error('current_password')
                            <p class="field-error" id="current_password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="new_password">Kata sandi baru</label>
                        <div class="password-wrap">
                            <input
                                type="password"
                                id="new_password"
                                name="password"
                                required
                                autocomplete="new-password"
                                data-password-toggle
                                @error('password', 'updatePassword') aria-invalid="true" aria-describedby="new_password-error" @enderror
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                data-password-toggle-button
                                aria-controls="new_password"
                                aria-label="Tampilkan kata sandi"
                            >Lihat</button>
                        </div>
                        <p class="field-hint">Minimal {{ $minPasswordLength }} karakter.</p>
                        @error('password', 'updatePassword')
                            <p class="field-error" id="new_password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="new_password_confirmation">Ulangi kata sandi baru</label>
                        <div class="password-wrap">
                            <input
                                type="password"
                                id="new_password_confirmation"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                data-password-toggle
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                data-password-toggle-button
                                aria-controls="new_password_confirmation"
                                aria-label="Tampilkan kata sandi"
                            >Lihat</button>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn-primary">Simpan kata sandi baru</button>
                    </div>
                </form>
            </section>

        </div>
    </main>

    <script src="{{ asset('js/legacy.js') }}"></script>
</body>
</html>
