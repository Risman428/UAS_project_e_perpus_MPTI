<?php

namespace App\Enums;

// "Terlambat" tidak disimpan, dihitung dari due_date.
enum LoanStatus: string
{
    case Pending = 'menunggu';
    case Rejected = 'ditolak';
    case Borrowed = 'dipinjam';
    case Returned = 'dikembalikan';
}
