<?php

namespace App\Services;

use App\Enums\LoanStatus;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public function request(User $user, array $bookIds, int $days): Loan
    {
        return DB::transaction(function () use ($user, $bookIds, $days) {
            // Kunci baris user agar klik ganda tidak menembus batas.
            User::whereKey($user->id)->lockForUpdate()->first();

            if ($user->activeBooksCount() + count($bookIds) > User::MAX_BOOKS) {
                $this->fail('Maksimal '.User::MAX_BOOKS.' buku, termasuk pengajuan yang masih menunggu.');
            }

            $books = Book::whereIn('id', $bookIds)->get();

            if ($books->count() !== count($bookIds) || $books->contains(fn ($b) => $b->stock < 1)) {
                $this->fail('Stok buku yang dipilih tidak tersedia.');
            }

            $alreadyHeld = $user->loans()
                ->whereIn('status', [LoanStatus::Pending, LoanStatus::Borrowed])
                ->whereHas('details', fn ($q) => $q->whereNull('returned_at')->whereIn('book_id', $bookIds))
                ->exists();

            if ($alreadyHeld) {
                $this->fail('Buku ini sedang Anda ajukan atau pinjam.');
            }

            $loan = $user->loans()->create([
                'request_date' => today(),
                'duration_days' => $days,
                'status' => LoanStatus::Pending,
            ]);

            foreach ($bookIds as $bookId) {
                $loan->details()->create(['book_id' => $bookId]);
            }

            return $loan;
        });
    }

    public function approve(Loan $loan, User $admin): void
    {
        DB::transaction(function () use ($loan, $admin) {
            $loan = $this->lockPending($loan);

            if ($loan->user->activeBooksCount() > User::MAX_BOOKS) {
                $this->fail('Mahasiswa melebihi batas buku.');
            }

            foreach ($loan->details as $detail) {
                $book = Book::whereKey($detail->book_id)->lockForUpdate()->first();

                // null berarti buku sudah dihapus.
                if (! $book || $book->stock < 1) {
                    $this->fail('Stok tidak cukup atau buku sudah dihapus.');
                }

                $book->decrement('stock');
            }

            $loan->update([
                'status' => LoanStatus::Borrowed,
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'loan_date' => today(),
                'due_date' => today()->addDays($loan->duration_days),
            ]);
        });
    }

    public function reject(Loan $loan, User $admin, string $reason): void
    {
        DB::transaction(fn () => $this->lockPending($loan)->update([
            'status' => LoanStatus::Rejected,
            'approved_by' => $admin->id,
            'rejection_reason' => $reason,
        ]));
    }

    // Mencegah satu pengajuan diproses dua kali.
    private function lockPending(Loan $loan): Loan
    {
        $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

        if ($loan->status !== LoanStatus::Pending) {
            $this->fail('Pengajuan ini sudah diproses.');
        }

        return $loan;
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['book_id' => $message]);
    }
}
