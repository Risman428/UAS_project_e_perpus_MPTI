<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoanDetail extends Model
{
    protected $fillable = ['loan_id', 'book_id', 'returned_at'];

    protected function casts(): array
    {
        return ['returned_at' => 'date'];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function book(): BelongsTo
    {
        // Riwayat tetap menampilkan buku yang sudah dihapus.
        return $this->belongsTo(Book::class)->withTrashed();
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }
}
