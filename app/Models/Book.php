<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'isbn',
        'description',
        'published_year',
        'author_id',
        'category_id',
        'stock_quantity',
        'cover_image',
    ];

    protected $casts = [
        'published_year' => 'integer',
        'stock_quantity' => 'integer',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function getAvailableStockAttribute(): int
    {
        $borrowedCount = $this->loans()->where('status', 'borrowed')->count();
        return $this->stock_quantity - $borrowedCount;
    }

    public function isAvailable(): bool
    {
        return $this->available_stock > 0;
    }
}
