<?php

namespace App\Services;

use App\Models\LoanDetail;

class MonthlyStats
{
    // Buku dipinjam dan dikembalikan selama 6 bulan terakhir.
    public static function chart(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => today()->startOfMonth()->subMonths($i));

        $count = fn ($query, string $column, $month) => $query
            ->whereYear($column, $month->year)->whereMonth($column, $month->month)->count();

        return [
            'labels' => $months->map(fn ($m) => $m->translatedFormat('M Y'))->all(),
            'datasets' => [
                [
                    'label' => 'Dipinjam',
                    'backgroundColor' => '#5b3fd9',
                    'data' => $months->map(fn ($m) => LoanDetail::whereHas('loan', fn ($q) => $q->whereYear('loan_date', $m->year)->whereMonth('loan_date', $m->month))->count())->all(),
                ],
                [
                    'label' => 'Dikembalikan',
                    'backgroundColor' => '#ffc83d',
                    'data' => $months->map(fn ($m) => $count(LoanDetail::query(), 'returned_at', $m))->all(),
                ],
            ],
        ];
    }
}
