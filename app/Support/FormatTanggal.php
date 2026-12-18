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

    public static function bulanTahun(DateTimeInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }
        $c = $date instanceof DateTimeInterface ? Carbon::instance($date) : Carbon::parse($date);

        return self::BULAN[(int) $c->format('n')] . ' ' . $c->format('Y');
    }

    /**
     * Hasilkan daftar opsi periode bulanan (terbaru -> terlama) secara dinamis:
     * - Selalu menyertakan bulan berjalan saat ini (otomatis bertambah setiap ganti bulan).
     * - Menyertakan seluruh bulan yang memiliki data (dan opsional data bulan mendatang).
     * - Mengisi otomatis bulan berurutan antara data terakhir sampai bulan berjalan (serta
     *   celah <= 2 bulan antar data) tanpa memunculkan rentang bulan kosong panjang.
     *
     * @param  iterable<int|string, DateTimeInterface|string|null>  $dates
     * @return array<int, array{value: string, label: string}>
     */
    public static function periodeBulanOptions(iterable $dates = [], bool $includeFutureData = false): array
    {
        $currentMonth = now()->startOfMonth();
        $monthSet = [$currentMonth->format('Y-m') => true];
        $maxPastOrCurrent = null;

        foreach ($dates as $d) {
            if (! $d) {
                continue;
            }
            try {
                $parsed = $d instanceof DateTimeInterface ? Carbon::instance($d) : Carbon::parse($d);
                $m = $parsed->copy()->startOfMonth();
            } catch (\Throwable) {
                continue;
            }

            if ($m->gt($currentMonth) && ! $includeFutureData) {
                continue;
            }

            $ym = $m->format('Y-m');
            $monthSet[$ym] = true;

            if ($m->lte($currentMonth) && ($maxPastOrCurrent === null || $m->gt($maxPastOrCurrent))) {
                $maxPastOrCurrent = $m->copy();
            }
        }

        // Pastikan seluruh bulan dari bulan data terakhir s/d bulan berjalan terisi berurutan
        // (sehingga saat kalender memasuki bulan baru, bulan baru selalu otomatis tampil).
        if ($maxPastOrCurrent !== null && $maxPastOrCurrent->lt($currentMonth)) {
            $cursor = $maxPastOrCurrent->copy()->addMonthNoOverflow();
            while ($cursor->lte($currentMonth)) {
                $monthSet[$cursor->format('Y-m')] = true;
                $cursor->addMonthNoOverflow();
            }
        }

        // Isi celah pendek (<= 2 bulan) di antara bulan-bulan yang memiliki data.
        $sortedAsc = array_keys($monthSet);
        sort($sortedAsc);
        for ($i = 0; $i < count($sortedAsc) - 1; $i++) {
            $a = Carbon::createFromFormat('Y-m', $sortedAsc[$i])->startOfMonth();
            $b = Carbon::createFromFormat('Y-m', $sortedAsc[$i + 1])->startOfMonth();
            $diffMonths = (int) $a->diffInMonths($b);
            if ($diffMonths > 1 && $diffMonths <= 3) {
                $c = $a->copy()->addMonthNoOverflow();
                while ($c->lt($b)) {
                    $monthSet[$c->format('Y-m')] = true;
                    $c->addMonthNoOverflow();
                }
            }
        }

        $keys = array_keys($monthSet);
        rsort($keys);

        $options = [];
        foreach ($keys as $ym) {
            [$year, $month] = explode('-', $ym);
            $options[] = [
                'value' => $ym,
                'label' => self::BULAN[(int) $month] . ' ' . $year,
            ];
        }

        return $options;
    }
}
