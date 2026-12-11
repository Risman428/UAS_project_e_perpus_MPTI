<?php

namespace Database\Seeders;

use App\Enums\LoanStatus;
use App\Enums\PaymentStatus;
use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        if (Loan::exists()) {
            return; // jangan gandakan data contoh
        }

        $admin = User::where('username', 'admin')->firstOrFail();

        // [NIM, judul, status, diajukan berapa hari lalu, lama pinjam, kembali berapa hari lalu]
        $samples = [
            ['24110001', 'Dasar Pemrograman Web', LoanStatus::Pending, 0, 3, null],
            ['24110009', 'Perancangan Basis Data', LoanStatus::Borrowed, 2, 7, null],
            ['24110000', 'Belajar Laravel dari Nol', LoanStatus::Borrowed, 10, 5, null], // terlambat
            ['24110000', 'Algoritma untuk Pemula', LoanStatus::Returned, 20, 7, 10],   // telat 3 hari
        ];

        foreach ($samples as [$nim, $title, $status, $daysAgo, $duration, $returnedAgo]) {
            $date = today()->subDays($daysAgo);
            $approved = $status !== LoanStatus::Pending;
            $book = Book::where('title', $title)->firstOrFail();

            $loan = Loan::create([
                'user_id' => User::where('username', $nim)->firstOrFail()->id,
                'request_date' => $date,
                'duration_days' => $duration,
                'status' => $status,
                'approved_by' => $approved ? $admin->id : null,
                'approved_at' => $approved ? $date : null,
                'loan_date' => $approved ? $date : null,
                'due_date' => $approved ? $date->copy()->addDays($duration) : null,
            ]);

            $returnedAt = $returnedAgo === null ? null : today()->subDays($returnedAgo);
            $detail = $loan->details()->create(['book_id' => $book->id, 'returned_at' => $returnedAt]);

            if ($status === LoanStatus::Borrowed) {
                $book->decrement('stock');
            }

            if ($returnedAt && $returnedAt->gt($loan->due_date)) {
                $lateDays = (int) $loan->due_date->diffInDays($returnedAt);
                $detail->fine()->create([
                    'late_days' => $lateDays,
                    'amount' => Fine::amountFor($lateDays),
                    'payment_status' => PaymentStatus::Unpaid,
                ]);
            }
        }
    }
}
