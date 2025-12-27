<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_code',
        'name',
        'email',
        'phone',
        'address',
        'join_date',
        'status',
    ];

    protected $casts = [
        'join_date' => 'date',
    ];

    /**
     * Relationship to borrowings
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Get active borrowings
     */
    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->whereIn('status', ['borrowed', 'overdue']);
    }

    /**
     * Get borrowing history
     */
    public function borrowingHistory()
    {
        return $this->hasMany(Borrowing::class)->where('status', 'returned');
    }

    /**
     * Generate unique member code
     */
    public static function generateMemberCode()
    {
        $year = date('Y');
        $lastMember = self::whereYear('join_date', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastMember) {
            $lastNumber = (int) substr($lastMember->member_code, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return 'MBR' . $year . $newNumber;
    }

    /**
     * Check if member can borrow (active and no overdue books)
     */
    public function canBorrow()
    {
        if ($this->status !== 'active') {
            return false;
        }

        $hasOverdue = $this->activeBorrowings()
            ->where('status', 'overdue')
            ->exists();

        return !$hasOverdue;
    }
}
