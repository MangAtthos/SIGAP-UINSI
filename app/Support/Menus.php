<?php

namespace App\Support;

use App\Models\User;

final class Menus
{
    /**
     * Sidebar menu definition per role, mirroring the former client-side MENUS map.
     *
     * @return array<int, array{key: string, label: string, icon: string, route: string, subtitle: string}>
     */
    public static function for(?User $user): array
    {
        return self::all()[$user?->role?->value] ?? [];
    }

    /**
     * @return array<string, array<int, array{key: string, label: string, icon: string, route: string, subtitle: string}>>
     */
    public static function all(): array
    {
        return [
            'PELAPOR' => [
                ['key' => 'create', 'label' => 'Buat Aduan', 'icon' => 'plus', 'route' => 'pelapor.create', 'subtitle' => 'Laporkan kerusakan fasilitas atau kendala IT.'],
                ['key' => 'active', 'label' => 'Tiket Aktif', 'icon' => 'inbox', 'route' => 'pelapor.active', 'subtitle' => 'Laporan yang masih OPEN atau IN_PROGRESS.'],
                ['key' => 'history', 'label' => 'Riwayat Laporan', 'icon' => 'history', 'route' => 'pelapor.history', 'subtitle' => 'Arsip laporan yang sudah RESOLVED.'],
            ],
            'TEKNISI' => [
                ['key' => 'queue', 'label' => 'Daftar Tiket', 'icon' => 'list', 'route' => 'teknisi.queue', 'subtitle' => 'Antrean tiket OPEN dan yang sedang IN_PROGRESS.'],
                ['key' => 'overdue', 'label' => 'SLA Overdue', 'icon' => 'alert', 'route' => 'teknisi.overdue', 'subtitle' => 'Tiket yang melewati batas waktu SLA.'],
                ['key' => 'history', 'label' => 'Riwayat Diperbaiki', 'icon' => 'checkCircle', 'route' => 'teknisi.history', 'subtitle' => 'Tiket RESOLVED yang pernah Anda tangani.'],
            ],
            'ADMIN' => [
                ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'subtitle' => 'Ringkasan seluruh tiket dan SLA.'],
                ['key' => 'tickets', 'label' => 'Semua Laporan', 'icon' => 'file', 'route' => 'admin.tickets', 'subtitle' => 'Seluruh tiket beserta aksi assign teknisi.'],
                ['key' => 'performance', 'label' => 'Kinerja Teknisi', 'icon' => 'chart', 'route' => 'admin.performance', 'subtitle' => 'Rekap tiket yang ditangani setiap teknisi.'],
                ['key' => 'audit', 'label' => 'Audit Trail', 'icon' => 'file', 'route' => 'admin.audit', 'subtitle' => 'Seluruh perubahan status tiket.'],
                ['key' => 'technicians', 'label' => 'Akun Teknisi', 'icon' => 'users', 'route' => 'admin.technicians', 'subtitle' => 'Lihat dan tambah akun teknisi.'],
            ],
        ];
    }

    /**
     * Landing route name for a role.
     */
    public static function homeRoute(?User $user): string
    {
        return self::for($user)[0]['route'] ?? 'login';
    }
}
