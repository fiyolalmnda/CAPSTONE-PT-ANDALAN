<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;

class FormatTanggal
{
    private const BULAN = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public static function tanggal(DateTimeInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }
        $c = $date instanceof DateTimeInterface ? Carbon::instance($date) : Carbon::parse($date);

        return $c->format('d') . ' ' . self::BULAN[(int) $c->format('n')] . ' ' . $c->format('Y');
    }

    public static function tanggalWaktu(DateTimeInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }
        $c = $date instanceof DateTimeInterface ? Carbon::instance($date) : Carbon::parse($date);

        return self::tanggal($c) . ', ' . $c->format('H:i') . ' WIB';
    }

    public static function sisaHari(DateTimeInterface|string|null $date): ?int
    {
        if (! $date) {
            return null;
        }
        $c = $date instanceof DateTimeInterface ? Carbon::instance($date) : Carbon::parse($date);

        return (int) now()->startOfDay()->diffInDays($c->copy()->startOfDay(), false);
    }

    public static function labelSisaHari(DateTimeInterface|string|null $date): string
    {
        $days = self::sisaHari($date);
        if ($days === null) {
            return '-';
        }

        return $days . ' hari';
    }
}
