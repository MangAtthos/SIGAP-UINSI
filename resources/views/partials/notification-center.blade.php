@php
    $notices = [];

    if (session()->has('status')) {
        $notices[] = [
            'type' => 'success',
            'title' => session('status_title', 'Berhasil'),
            'message' => session('status'),
        ];
    }

    if (session()->has('error')) {
        $notices[] = [
            'type' => 'error',
            'title' => session('error_title', 'Gagal'),
            'message' => session('error'),
        ];
    }

    if ($errors->any() && ! session()->has('error')) {
        $notices[] = [
            'type' => 'error',
            'title' => 'Periksa kembali',
            'message' => $errors->first(),
        ];
    }
@endphp

@if (count($notices) > 0)
    <script>
        window.__sigapNotices = @js($notices);
    </script>
@endif
