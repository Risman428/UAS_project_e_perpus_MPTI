<?php

namespace App\Enums;

enum Role: string
{
    case Student = 'mahasiswa';
    case Admin = 'admin';
    case Head = 'kepala';

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Mahasiswa',
            self::Admin => 'Admin Perpustakaan',
            self::Head => 'Kepala Perpustakaan',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Student => 'student.dashboard',
            self::Admin => 'admin.dashboard',
            self::Head => 'head.dashboard',
        };
    }
}
