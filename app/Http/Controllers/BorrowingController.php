<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['book', 'member']);

        // Update overdue status
        Borrowing::updateOverdueStatus();

        // Calculate statistics
        $totalBorrowings = Borrowing::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $returnedBorrowings = Borrowing::where('status', 'returned')->count();
        $overdueBorrowings = Borrowing::where('status', 'overdue')->count();

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('borrow_code', 'like', "%{$search}%")
                  ->orWhereHas('member', function($mq) use ($search) {
                      $mq->where('name', 'like', "%{$search}%")
                        ->orWhere('member_code', 'like', "%{$search}%");
                  })
                  ->orWhereHas('book', function($bq) use ($search) {
                      $bq->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('borrowings.index', compact(
            'borrowings',
            'totalBorrowings',
            'activeBorrowings',
            'returnedBorrowings',
            'overdueBorrowings'
        ));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->get();
        $books = Book::where('available', '>', 0)->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'borrow_days' => 'required|integer|min:1|max:30',
        ]);

        // Check member eligibility
        $member = Member::findOrFail($validated['member_id']);
        if (!$member->canBorrow()) {
            return back()->with('error', 'Anggota tidak dapat meminjam (status inactive atau memiliki peminjaman terlambat)!');
        }

        // Check book availability
        $book = Book::findOrFail($validated['book_id']);
        if (!$book->is_available) {
            return back()->with('error', 'Buku tidak tersedia untuk dipinjam!');
        }

        // Create borrowing
        $borrowing = new Borrowing();
        $borrowing->borrow_code = Borrowing::generateBorrowCode();
        $borrowing->member_id = $validated['member_id'];
        $borrowing->book_id = $validated['book_id'];
        $borrowing->borrow_date = Carbon::today();
        $borrowing->due_date = Carbon::today()->addDays($validated['borrow_days']);
        $borrowing->status = 'borrowed';
        $borrowing->save();

        // Decrease book availability
        $book->decreaseAvailable();

        // Create notification
        Notification::create([
            'title' => 'Peminjaman Baru',
            'message' => "{$member->name} meminjam buku '{$book->title}'",
            'type' => 'success',
            'data' => ['borrowing_id' => $borrowing->id, 'borrow_code' => $borrowing->borrow_code]
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function returnForm(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')->with('error', 'Buku sudah dikembalikan!');
        }

        $borrowing->load(['book', 'member']);
        $calculatedFine = $borrowing->calculateFine();

        return view('borrowings.return', compact('borrowing', 'calculatedFine'));
    }

    public function processReturn(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')->with('error', 'Buku sudah dikembalikan!');
        }

        $validated = $request->validate([
            'return_date' => 'required|date|after_or_equal:' . $borrowing->borrow_date,
            'notes' => 'nullable',
        ]);

        // Calculate fine
        $borrowing->return_date = $validated['return_date'];
        $borrowing->fine_amount = $borrowing->calculateFine();
        $borrowing->status = 'returned';
        $borrowing->notes = $validated['notes'] ?? null;
        $borrowing->save();

        // Increase book availability
        $borrowing->book->increaseAvailable();

        // Create notification
        $notificationType = $borrowing->fine_amount > 0 ? 'warning' : 'success';
        $fineMessage = $borrowing->fine_amount > 0 ? " (Denda: Rp " . number_format($borrowing->fine_amount, 0, ',', '.') . ")" : "";
        
        Notification::create([
            'title' => 'Buku Dikembalikan',
            'message' => "{$borrowing->member->name} mengembalikan '{$borrowing->book->title}'{$fineMessage}",
            'type' => $notificationType,
            'data' => ['borrowing_id' => $borrowing->id, 'fine' => $borrowing->fine_amount]
        ]);

        return redirect()->route('borrowings.index')->with('success', 'Pengembalian berhasil dicatat!');
    }

    public function destroy(Borrowing $borrowing)
    {
        // Only allow deletion if returned
        if ($borrowing->status !== 'returned') {
            return redirect()->route('borrowings.index')->with('error', 'Hanya buku yang sudah dikembalikan yang dapat dihapus!');
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
