<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Notification API Routes
Route::prefix('notifications')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::get('/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::post('/{id}/mark-read', [NotificationController::class, 'markAsRead']);
    Route::delete('/{id}', [NotificationController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/**
 * Activity Feed API
 * Returns recent library activities
 */
Route::get('/activities', function (Request $request) {
    $limit = $request->get('limit', 10);
    
    // Get recent borrowings with related data
    $borrowings = Borrowing::with(['book', 'member', 'user'])
        ->orderBy('created_at', 'desc')
        ->limit($limit * 2) // Get more to have variety
        ->get();
    
    $activities = [];
    
    foreach ($borrowings as $borrowing) {
        // Borrowing created activity
        if ($borrowing->created_at) {
            $activities[] = [
                'type' => 'borrowing_created',
                'user' => $borrowing->member->name,
                'book' => [
                    'title' => $borrowing->book->title,
                    'author' => $borrowing->book->author
                ],
                'timestamp' => $borrowing->created_at->toISOString(),
                'icon' => 'book-copy',
                'color' => 'blue'
            ];
        }
        
        // Return activity
        if ($borrowing->return_date && $borrowing->status === 'returned') {
            $activities[] = [
                'type' => 'borrowing_returned',
                'user' => $borrowing->member->name,
                'book' => [
                    'title' => $borrowing->book->title,
                    'author' => $borrowing->book->author
                ],
                'timestamp' => $borrowing->return_date->toISOString(),
                'icon' => 'check',
                'color' => 'green'
            ];
        }
        
        // Overdue activity
        if ($borrowing->status === 'overdue') {
            $activities[] = [
                'type' => 'borrowing_overdue',
                'user' => $borrowing->member->name,
                'book' => [
                    'title' => $borrowing->book->title,
                    'author' => $borrowing->book->author
                ],
                'timestamp' => $borrowing->due_date->toISOString(),
                'icon' => 'alert-circle',
                'color' => 'red'
            ];
        }
    }
    
    // Get recent books
    $recentBooks = Book::orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
    
    foreach ($recentBooks as $book) {
        $activities[] = [
            'type' => 'book_added',
            'title' => 'Buku baru ditambahkan',
            'book' => [
                'title' => $book->title,
                'author' => $book->author
            ],
            'timestamp' => $book->created_at->toISOString(),
            'icon' => 'book',
            'color' => 'blue'
        ];
    }
    
    // Get recent members
    $recentMembers = Member::orderBy('created_at', 'desc')
        ->limit(3)
        ->get();
    
    foreach ($recentMembers as $member) {
        $activities[] = [
            'type' => 'member_added',
            'title' => 'Anggota baru bergabung',
            'member' => [
                'name' => $member->name,
                'email' => $member->email
            ],
            'timestamp' => $member->created_at->toISOString(),
            'icon' => 'user',
            'color' => 'green'
        ];
    }
    
    // Sort by timestamp desc
    usort($activities, function($a, $b) {
        return strtotime($b['timestamp']) - strtotime($a['timestamp']);
    });
    
    // Limit to requested amount
    $activities = array_slice($activities, 0, $limit);
    
    return response()->json([
        'activities' => $activities,
        'count' => count($activities)
    ]);
});

/**
 * Books Search API (for autocomplete)
 */
Route::get('/books/search', function (Request $request) {
    $query = $request->get('q', '');
    
    if (strlen($query) < 2) {
        return response()->json([]);
    }
    
    $books = Book::where('title', 'like', "%{$query}%")
        ->orWhere('author', 'like', "%{$query}%")
        ->orWhere('isbn', 'like', "%{$query}%")
        ->limit(10)
        ->get();
    
    return response()->json($books->map(function($book) {
        return [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'category' => $book->category,
            'subtitle' => $book->author . ' • ' . $book->category,
            'url' => route('books.show', $book)
        ];
    }));
});
