<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Update overdue status (only if table exists)
        if (Schema::hasTable('borrowings')) {
            Borrowing::updateOverdueStatus();
        }

        // Basic Statistics
        $totalBooks = Book::count();
        $totalMembers = Member::where('status', 'active')->count();
        $activeBorrowings = Borrowing::whereIn('status', ['borrowed', 'overdue'])->count();
        $overdueCount = Borrowing::where('status', 'overdue')->count();
        
        // Additional Statistics
        $availableBooks = Book::sum('quantity') - $activeBorrowings;
        $returnedThisMonth = Borrowing::where('status', 'returned')
            ->whereMonth('return_date', Carbon::now()->month)
            ->whereYear('return_date', Carbon::now()->year)
            ->count();
        
        $totalBooksQuantity = Book::sum('quantity');
        $newMembersThisMonth = Member::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        // Growth Calculations
        $lastMonthBorrowings = Borrowing::whereMonth('borrow_date', Carbon::now()->subMonth()->month)
            ->whereYear('borrow_date', Carbon::now()->subMonth()->year)
            ->count();
        $thisMonthBorrowings = Borrowing::whereMonth('borrow_date', Carbon::now()->month)
            ->whereYear('borrow_date', Carbon::now()->year)
            ->count();
        
        $borrowingGrowth = $lastMonthBorrowings > 0 
            ? round((($thisMonthBorrowings - $lastMonthBorrowings) / $lastMonthBorrowings) * 100, 1)
            : 0;

        // Books to be returned today
        $dueTodayBorrowings = Borrowing::with(['book', 'member'])
            ->where('due_date', Carbon::today())
            ->whereIn('status', ['borrowed', 'overdue'])
            ->get();
        
        // Overdue borrowings
        $overdueBorrowings = Borrowing::with(['book', 'member'])
            ->where('status', 'overdue')
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        // Popular books (most borrowed) - last 3 months
        $popularBooks = Book::withCount(['borrowings' => function($query) {
            $query->where('created_at', '>=', Carbon::now()->subMonths(3));
        }])
        ->having('borrowings_count', '>', 0)
        ->orderBy('borrowings_count', 'desc')
        ->limit(5)
        ->get();

        // Recent borrowings
        $recentBorrowings = Borrowing::with(['book', 'member'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Borrowings per month (last 6 months) for chart
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = Borrowing::whereYear('borrow_date', $month->year)
                ->whereMonth('borrow_date', $month->month)
                ->count();
            
            $returned = Borrowing::where('status', 'returned')
                ->whereYear('return_date', $month->year)
                ->whereMonth('return_date', $month->month)
                ->count();
            
            $monthlyStats[] = [
                'month' => $month->format('M Y'),
                'count' => $count,
                'returned' => $returned
            ];
        }
        
        // Daily stats for this week
        $weeklyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Borrowing::whereDate('borrow_date', $date)->count();
            
            $weeklyStats[] = [
                'day' => $date->format('D'),
                'count' => $count
            ];
        }

        // Category distribution
        $categoryStats = Book::selectRaw('category, COUNT(*) as count, SUM(quantity) as total_books')
            ->groupBy('category')
            ->get();
        
        // Top members (most active)
        $topMembers = Member::withCount(['borrowings' => function($query) {
            $query->where('created_at', '>=', Carbon::now()->subMonths(3));
        }])
        ->having('borrowings_count', '>', 0)
        ->orderBy('borrowings_count', 'desc')
        ->limit(5)
        ->get();
        
        // Status distribution
        $statusDistribution = Borrowing::selectRaw('status, COUNT(*) as count')
            ->whereIn('status', ['borrowed', 'returned', 'overdue'])
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        return view('dashboard', compact(
            'totalBooks',
            'totalMembers',
            'activeBorrowings',
            'overdueCount',
            'availableBooks',
            'returnedThisMonth',
            'totalBooksQuantity',
            'newMembersThisMonth',
            'borrowingGrowth',
            'dueTodayBorrowings',
            'overdueBorrowings',
            'popularBooks',
            'recentBorrowings',
            'monthlyStats',
            'weeklyStats',
            'categoryStats',
            'topMembers',
            'statusDistribution'
        ));
    }
}
