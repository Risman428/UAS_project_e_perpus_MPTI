<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Enums\LoanStatus;
use App\Enums\PaymentStatus;
use App\Models\Book;
use App\Models\Fine;
use App\Models\LoanDetail;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $userId = $request->user()->id;

        $active = LoanDetail::with(['book', 'loan'])->whereNull('returned_at')
            ->whereHas('loan', fn ($q) => $q->where('user_id', $userId)->where('status', LoanStatus::Borrowed))
            ->get();

        $late = $active->filter(fn ($d) => $d->loan->isOverdue());

        // Denda yang sudah tercatat dan belum dibayar.
        $unpaid = Fine::where('payment_status', PaymentStatus::Unpaid)
            ->whereHas('loanDetail.loan', fn ($q) => $q->where('user_id', $userId))
            ->sum('amount');

        // Perkiraan untuk buku terlambat yang belum dikembalikan.
        $estimate = $late->sum(fn ($d) => Fine::amountFor((int) $d->loan->due_date->diffInDays(today())));

        $newBooks = Book::latest('id')->take(4)->get();

        return view('student.dashboard', compact('active', 'late', 'unpaid', 'estimate', 'newBooks'));
    }
}
