@extends('layouts.guest')

@section('title', 'Masuk — SIGAP UINSI Samarinda')

@section('content')
    <div class="auth-sheet-head">
        <p class="auth-eyebrow">Portal Layanan</p>
        <h2 class="auth-title">Masuk ke akun Anda</h2>
        <p class="auth-sub">Gunakan email Anda untuk memantau aduan dan penanganannya.</p>

        <nav class="auth-tabs" aria-label="Autentikasi">
            <a href="{{ route('login') }}" class="auth-tab is-active" aria-current="page">Masuk</a>
            <a href="{{ route('register') }}" class="auth-tab">Daftar Pelapor</a>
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

        <form id="loginForm" method="POST" action="{{ route('login.store') }}" class="auth-form" novalidate>
            @csrf

            <div class="auth-field">
                <label for="loginEmail" class="auth-label">Email</label>
                <input id="loginEmail" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                       class="auth-input" placeholder="nama@gmail.com">
            </div>

            <div class="auth-field">
                <label for="loginPassword" class="auth-label">Kata sandi</label>
                <span class="auth-pass-wrap">
                    <input id="loginPassword" name="password" type="password" autocomplete="current-password" required
                           class="auth-input" placeholder="Masukkan kata sandi">
                    <button type="button" class="auth-pass-toggle" data-toggle-password="loginPassword"
                            aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </span>
            </div>

            <button type="submit" class="auth-submit">
                <span class="auth-submit-label">Masuk ke Sistem</span>
                <span class="auth-submit-icon">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </span>
            </button>
        </form>

        <p class="auth-foot">Belum memiliki akun? <a href="{{ route('register') }}">Daftar sebagai pelapor</a></p>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/auth.js') }}" defer></script>
@endpush
