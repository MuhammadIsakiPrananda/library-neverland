<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrow_code',
        'member_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'fine_amount',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'fine_amount' => 'decimal:2',
    ];

    /**
     * Relationship to member
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Relationship to book
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Generate unique borrow code
     */
    public static function generateBorrowCode()
    {
        $date = date('Ymd');
        $lastBorrowing = self::whereDate('borrow_date', today())
            ->orderBy('id', 'desc')
            ->first();

        if ($lastBorrowing) {
            $lastNumber = (int) substr($lastBorrowing->borrow_code, -3);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return 'BRW' . $date . $newNumber;
    }

    /**
     * Calculate fine amount (Rp 1,000 per day)
     */
    public function calculateFine()
    {
        if (!$this->return_date) {
            $returnDate = Carbon::today();
        } else {
            $returnDate = Carbon::parse($this->return_date);
        }

        $dueDate = Carbon::parse($this->due_date);

        if ($returnDate->greaterThan($dueDate)) {
            $daysLate = $returnDate->diffInDays($dueDate);
            return $daysLate * 1000; // Rp 1,000 per hari
        }

        return 0;
    }

    /**
     * Check if borrowing is overdue
     */
    public function getIsOverdueAttribute()
    {
        if ($this->status === 'returned') {
            return false;
        }

        return Carbon::today()->greaterThan($this->due_date);
    }

    /**
     * Get days until due or days overdue
     */
    public function getDaysRemainingAttribute()
    {
        if ($this->status === 'returned') {
            return null;
        }

        $today = Carbon::today();
        $dueDate = Carbon::parse($this->due_date);

        return $today->diffInDays($dueDate, false); // Negative if overdue
    }

    /**
     * Get status label with color
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'borrowed' => ['text' => 'Dipinjam', 'color' => 'blue'],
            'returned' => ['text' => 'Dikembalikan', 'color' => 'green'],
            'overdue' => ['text' => 'Terlambat', 'color' => 'red'],
            default => ['text' => 'Unknown', 'color' => 'gray'],
        };
    }

    /**
     * Update status to overdue if needed
     */
    public static function updateOverdueStatus()
    {
        try {
            self::where('status', 'borrowed')
                ->where('due_date', '<', Carbon::today())
                ->update(['status' => 'overdue']);
        } catch (\Exception $e) {
            // Silently fail if table doesn't exist (during migrations)
            return;
        }
    }
}
