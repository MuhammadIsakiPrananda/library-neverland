<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'isbn',
        'title',
        'author',
        'publisher',
        'publish_year',
        'category',
        'quantity',
        'available',
        'cover_image',
        'description',
    ];

    protected $casts = [
        'publish_year' => 'integer',
        'quantity' => 'integer',
        'available' => 'integer',
    ];

    /**
     * Relationship to borrowings
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Get active borrowings (not yet returned)
     */
    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->whereIn('status', ['borrowed', 'overdue']);
    }

    /**
     * Check if book is available for borrowing
     */
    public function getIsAvailableAttribute()
    {
        return $this->available > 0;
    }

    /**
     * Get availability status label
     */
    public function getAvailabilityStatusAttribute()
    {
        if ($this->available > 0) {
            return "Tersedia ({$this->available} dari {$this->quantity})";
        }
        return 'Tidak Tersedia';
    }

    /**
     * Decrease available count when borrowed
     */
    public function decreaseAvailable()
    {
        if ($this->available > 0) {
            $this->decrement('available');
            return true;
        }
        return false;
    }

    /**
     * Increase available count when returned
     */
    public function increaseAvailable()
    {
        if ($this->available < $this->quantity) {
            $this->increment('available');
            return true;
        }
        return false;
    }
}
