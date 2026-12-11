<?php

namespace App\Http\Controllers\Head;

use App\Enums\LoanStatus;
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Services\MonthlyStats;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $borrowed = LoanDetail::whereNull('returned_at')
            ->whereHas('loan', fn ($q) => $q->where('status', LoanStatus::Borrowed))->count();

        $stats = [
            ['Judul koleksi', Book::count(), 'book-open'],
            ['Total eksemplar', Book::sum('stock') + $borrowed, 'library'],
            ['Buku dipinjamkan', LoanDetail::whereHas('loan', fn ($q) => $q->whereNotNull('loan_date'))->count(), 'book-up'],
            ['Buku dikembalikan', LoanDetail::whereNotNull('returned_at')->count(), 'undo-2'],
            ['Total denda', 'Rp'.number_format(Fine::sum('amount'), 0, ',', '.'), 'banknote'],
        ];

        $recent = Loan::with('user')->latest('updated_at')->take(5)->get();
        $chart = MonthlyStats::chart();

        return view('head.dashboard', compact('stats', 'recent', 'chart'));
    }
}
