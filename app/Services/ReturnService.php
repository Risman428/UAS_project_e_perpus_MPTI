<?php

namespace App\Services;

use App\Enums\LoanStatus;
use App\Enums\PaymentStatus;
use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\LoanDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnService
{
    public function process(LoanDetail $detail, Carbon $returnedAt): ?Fine
    {
        return DB::transaction(function () use ($detail, $returnedAt) {
            // Kunci pinjaman dulu agar dua proses pengembalian berjalan bergantian.
            $loan = Loan::whereKey($detail->loan_id)->lockForUpdate()->firstOrFail();
            $detail = LoanDetail::whereKey($detail->id)->lockForUpdate()->firstOrFail();

            if ($loan->status !== LoanStatus::Borrowed || $detail->returned_at) {
                $this->fail('Buku ini tidak sedang dipinjam.');
            }

            if ($returnedAt->lt($loan->loan_date) || $returnedAt->gt(today())) {
                $this->fail('Tanggal kembali harus antara tanggal pinjam dan hari ini.');
            }

            $detail->update(['returned_at' => $returnedAt]);
            Book::withTrashed()->whereKey($detail->book_id)->increment('stock');

            $lateDays = $returnedAt->gt($loan->due_date) ? (int) $loan->due_date->diffInDays($returnedAt) : 0;

            $fine = $lateDays ? $detail->fine()->create([
                'late_days' => $lateDays,
                'amount' => Fine::amountFor($lateDays),
                'payment_status' => PaymentStatus::Unpaid,
            ]) : null;

            if (! $loan->details()->whereNull('returned_at')->exists()) {
                $loan->update(['status' => LoanStatus::Returned]);
            }

            return $fine;
        });
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['return' => $message]);
    }
}
