<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Filter by availability
        if ($request->has('availability')) {
            if ($request->availability == 'available') {
                $query->where('available', '>', 0);
            } elseif ($request->availability == 'unavailable') {
                $query->where('available', 0);
            }
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(12);
        $categories = Book::distinct()->pluck('category');

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        return view('books.form', ['book' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'required|unique:books,isbn',
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'publisher' => 'nullable|max:255',
            'publish_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'category' => 'required|max:100',
            'quantity' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable',
        ]);

        $validated['available'] = $validated['quantity'];

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $validated['cover_image'] = $path;
        }

        Book::create($validated);

        // Create notification
        Notification::create([
            'title' => 'Buku Baru Ditambahkan',
            'message' => "Buku '{$validated['title']}' telah ditambahkan ke koleksi",
            'type' => 'success',
            'data' => ['book_id' => $validated['isbn']]
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        return view('books.form', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'isbn' => 'required|unique:books,isbn,' . $book->id,
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'publisher' => 'nullable|max:255',
            'publish_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'category' => 'required|max:100',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Calculate available based on the change in quantity
        $quantityDiff = $validated['quantity'] - $book->quantity;
        $validated['available'] = max(0, $book->available + $quantityDiff);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old image
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $path = $request->file('cover_image')->store('covers', 'public');
            $validated['cover_image'] = $path;
        }

        $book->update($validated);

        // Create notification
        Notification::create([
            'title' => 'Buku Diperbarui',
            'message' => "Buku '{$book->title}' telah diperbarui",
            'type' => 'info',
            'data' => ['book_id' => $book->id]
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        // Check if book has active borrowings
        if ($book->activeBorrowings()->count() > 0) {
            return redirect()->route('books.index')->with('error', 'Buku tidak dapat dihapus karena masih dipinjam!');
        }

        // Delete cover image
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        // Create notification
        Notification::create([
            'title' => 'Buku Dihapus',
            'message' => "Buku '{$book->title}' telah dihapus dari koleksi",
            'type' => 'warning',
            'data' => ['book_title' => $book->title]
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }
}
