@extends('layouts.guest')

@section('title', 'Daftar Pelapor — SIGAP UINSI Samarinda')

@section('content')
    <div class="auth-sheet-head">
        <p class="auth-eyebrow">Registrasi Publik</p>
        <h2 class="auth-title">Buat akun pelapor</h2>
        <p class="auth-sub">Satu akun untuk melaporkan fasilitas dan kendala layanan IT kampus.</p>

        <nav class="auth-tabs" aria-label="Autentikasi">
            <a href="{{ route('login') }}" class="auth-tab">Masuk</a>
            <a href="{{ route('register') }}" class="auth-tab is-active" aria-current="page">Daftar Pelapor</a>
        </nav>
    </div>

    <div class="auth-sheet-body">
        @if ($errors->any())
            <div id="alertBox" class="auth-alert auth-alert-error" role="alert" aria-live="polite">
                <p>{{ $errors->first() }}</p>
                @php($others = array_slice(array_unique($errors->all()), 1))
                @if (count($others) > 0)
                    <ul>
                        @foreach ($others as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @else
            <div id="alertBox" class="auth-alert" role="alert" aria-live="polite" hidden></div>
        @endif

        <form id="registerForm" method="POST" action="{{ route('register.store') }}" class="auth-form" novalidate>
            @csrf

            <div class="auth-field">
                <label for="regName" class="auth-label">Nama lengkap</label>
                <input id="regName" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required
                       class="auth-input" placeholder="Nama lengkap Anda">
            </div>

            <div class="auth-field">
                <label for="regEmail" class="auth-label">Email</label>
                <input id="regEmail" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                       class="auth-input" placeholder="nama@gmail.com">
            </div>

            <div class="auth-field">
                <label for="regPassword" class="auth-label">Kata sandi</label>
                <span class="auth-pass-wrap">
                    <input id="regPassword" name="password" type="password" autocomplete="new-password" minlength="8" required
                           class="auth-input" placeholder="Minimal 8 karakter">
                    <button type="button" class="auth-pass-toggle" data-toggle-password="regPassword"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </span>
            </div>

            <div class="auth-note">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>
                </svg>
                <span>Akun baru otomatis terdaftar sebagai <strong>Pelapor</strong>. Akun teknisi hanya dibuat oleh Admin.</span>
            </div>

            <button type="submit" class="auth-submit">
                <span class="auth-submit-label">Daftar Sekarang</span>
                <span class="auth-submit-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </span>
            </button>
        </form>

        <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/auth.js') }}" defer></script>
@endpush
