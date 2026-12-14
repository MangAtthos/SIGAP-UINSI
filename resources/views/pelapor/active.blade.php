@extends('layouts.app')

@section('title', 'Tiket Aktif — SIGAP UINSI Samarinda')

@section('content')
    @include('pelapor._list', [
        'title' => 'Laporan berjalan',
        'subtitle' => 'Laporan yang masih OPEN atau sedang IN_PROGRESS.',
        'emptyTitle' => 'Tidak ada tiket aktif',
        'emptyHint' => 'Buat aduan baru untuk memulai.',
        'emptyIcon' => 'inbox',
        'tickets' => $tickets,
    ])
@endsection
