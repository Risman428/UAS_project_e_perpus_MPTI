<?php

namespace App\Models;

use App\Enums\LoanStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    public const MAX_DAYS = 7;

    protected $fillable = ['user_id', 'request_date', 'duration_days', 'status', 'approved_by', 'approved_at', 'loan_date', 'due_date', 'rejection_reason'];

    protected function casts(): array
    {
        return [
            'status' => LoanStatus::class,
            'request_date' => 'date',
            'approved_at' => 'datetime',
            'loan_date' => 'date',
            'due_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function isOverdue(): bool
    {
        return $this->status === LoanStatus::Borrowed && $this->due_date->lt(today());
    }
}
