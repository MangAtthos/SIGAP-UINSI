<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIGAP UINSI SAMARINDA')</title>
    <meta name="description" content="Sistem Informasi Gerai Aduan dan Pelayanan UINSI Samarinda">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Bodoni:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Public+Sans:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/notifications.css') }}">
</head>
<body class="auth-body">
    <div class="auth-site">
        <header class="auth-topbar">
            <a class="auth-brandmark" href="{{ route('login') }}" aria-label="SIGAP UINSI Samarinda">
                <img class="auth-brandmark-crest" src="{{ asset('assets/img/logo-uinsi.png') }}"
                     alt="Lambang Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda">
                <span class="auth-brandmark-uni">
                    <strong>UIN Sultan Aji Muhammad Idris</strong>
                    <span>Samarinda</span>
                </span>
                <span class="auth-brandmark-sep" aria-hidden="true"></span>
                <span class="auth-brandmark-product">
                    <strong>SIGAP</strong>
                    <span>Gerai Aduan &amp; Pelayanan</span>
                </span>
            </a>

            <div class="auth-topbar-meta">
                <span>{{ now()->setTimezone('Asia/Makassar')->locale('id')->translatedFormat('l, d F Y') }}</span>
                <em aria-hidden="true">&middot;</em>
                <span class="auth-clock" id="authClock" data-live-clock aria-hidden="true">00:00:00</span>
            </div>
        </header>

        <main class="auth-main">
            <section class="auth-editorial" aria-label="Tentang SIGAP UINSI Samarinda">
                <p class="auth-kicker">Sistem Informasi Gerai Aduan &amp; Pelayanan</p>
                <h1 class="auth-display">Aduan kampus,<br><em>tertangani</em><br>dengan jelas.</h1>
                <p class="auth-lead">
                    Satu kanal resmi untuk melaporkan kerusakan fasilitas dan kendala layanan IT.
                    Pantau progres, batas SLA, dan riwayat penanganan secara transparan.
                </p>

                <ol class="auth-points">
                    <li>
                        <span class="point-num">01</span>
                        <div>
                            <h3>Satu kanal, satu nomor tiket</h3>
                            <p>Setiap laporan tercatat rapi dan dapat dilacak hingga selesai.</p>
                        </div>
                    </li>
                    <li>
                        <span class="point-num">02</span>
                        <div>
                            <h3>Batas SLA yang terukur</h3>
                            <p>Prioritas rendah hingga mendesak dengan tenggat 4&ndash;48 jam.</p>
                        </div>
                    </li>
                    <li>
                        <span class="point-num">03</span>
                        <div>
                            <h3>Jejak audit penuh</h3>
                            <p>Perubahan status dan penanganan teknisi terdokumentasi.</p>
                        </div>
                    </li>
                </ol>

                <dl class="auth-meta">
                    <div>
                        <dt>Jam layanan</dt>
                        <dd>Senin&ndash;Jumat &middot; 08.00&ndash;16.00 WITA</dd>
                    </div>
                    <div>
                        <dt>Penanganan</dt>
                        <dd>Admin &middot; Teknisi &middot; Pelapor</dd>
                    </div>
                </dl>
            </section>

            <section class="auth-panel">
                <div class="auth-sheet">
                    <div class="auth-sheet-rule" aria-hidden="true"></div>
                    @yield('content')
                    <div class="auth-sheet-foot">
                        <span>&copy; <span id="year">{{ date('Y') }}</span> SIGAP UINSI</span>
                    </div>
                </div>
            </section>
        </main>
    </div>

    @include('partials.notification-center')

    <script src="{{ asset('assets/js/notifications.js') }}" defer></script>
    <script src="{{ asset('assets/js/live-clock.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
