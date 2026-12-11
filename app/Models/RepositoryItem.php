<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepositoryItem extends Model
{
    protected $fillable = ['category_id', 'file_path', 'external_id', 'title', 'author', 'publication_date', 'abstract', 'source_url', 'metadata', 'is_simulation'];

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function casts(): array
    {
        return ['publication_date' => 'date', 'metadata' => 'array', 'is_simulation' => 'boolean'];
    }
}
