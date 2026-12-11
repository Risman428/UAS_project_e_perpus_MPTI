<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\LoanStatus;
use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $borrowed = LoanDetail::whereNull('returned_at')->whereHas('loan', fn ($q) => $q->where('status', LoanStatus::Borrowed));

        $stats = [
            ['Judul buku', Book::count(), 'book-open'],
            ['Anggota', User::where('role', Role::Student)->count(), 'users'],
            ['Total peminjaman', Loan::whereIn('status', [LoanStatus::Borrowed, LoanStatus::Returned])->count(), 'clipboard-list'],
            ['Menunggu persetujuan', Loan::where('status', LoanStatus::Pending)->count(), 'clock'],
            ['Buku dipinjam', (clone $borrowed)->count(), 'book-up'],
            ['Buku terlambat', (clone $borrowed)->whereHas('loan', fn ($q) => $q->whereDate('due_date', '<', today()))->count(), 'clock-alert'],
            ['Denda belum dibayar', 'Rp'.number_format(Fine::where('payment_status', PaymentStatus::Unpaid)->sum('amount'), 0, ',', '.'), 'banknote'],
        ];

        $recent = Loan::with('user')->latest('updated_at')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
