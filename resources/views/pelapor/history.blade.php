@extends('layouts.app')

@section('title', 'Riwayat Laporan — SIGAP UINSI Samarinda')

@section('content')
    @include('pelapor._list', [
        'title' => 'Arsip selesai',
        'subtitle' => 'Arsip laporan Anda yang sudah RESOLVED.',
        'emptyTitle' => 'Belum ada riwayat laporan',
        'emptyHint' => 'Laporan yang sudah selesai akan muncul di sini.',
        'emptyIcon' => 'history',
        'tickets' => $tickets,
    ])
@endsection
