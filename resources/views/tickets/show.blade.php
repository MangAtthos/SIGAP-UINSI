@extends('layouts.app')

@section('title', '#'.$ticket->id.' — '.$ticket->title)

@section('pageTitle', '#'.$ticket->id.' — '.$ticket->title)
@section('pageSubtitle', 'Detail tiket dan riwayat penanganannya.')

@section('content')
    @include('partials.ticket-detail', [
        'ticket' => $ticket,
        'technicians' => auth()->user()->isAdmin()
            ? \App\Models\User::query()->where('role', \App\Enums\UserRole::Teknisi->value)->orderBy('name')->get()
            : collect(),
    ])
@endsection
