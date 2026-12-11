<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    public const PER_DAY = 1000;
    public const MAX_AMOUNT = 10000;

    protected $fillable = ['loan_detail_id', 'late_days', 'amount', 'payment_status', 'paid_at'];

    protected function casts(): array
    {
        return ['payment_status' => PaymentStatus::class, 'paid_at' => 'datetime'];
    }

    public static function amountFor(int $lateDays): int
    {
        return min(max($lateDays, 0) * self::PER_DAY, self::MAX_AMOUNT);
    }

    public function loanDetail(): BelongsTo
    {
        return $this->belongsTo(LoanDetail::class);
    }
}
