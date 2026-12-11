<?php

namespace App\Models;

use App\Enums\LoanStatus;
use App\Enums\Role;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const MAX_BOOKS = 2;

    protected $fillable = ['username', 'name', 'email', 'study_program', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'is_active' => 'boolean',
        ];
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // Buku yang menunggu persetujuan + belum dikembalikan.
    public function activeBooksCount(): int
    {
        return LoanDetail::whereNull('returned_at')
            ->whereHas('loan', fn ($query) => $query
                ->where('user_id', $this->id)
                ->whereIn('status', [LoanStatus::Pending, LoanStatus::Borrowed]))
            ->count();
    }
}
