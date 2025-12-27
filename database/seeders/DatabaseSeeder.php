<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Books
        $books = [
            // Fantasy & Adventure
            ['isbn' => '978-0-545-01022-1', 'title' => 'Harry Potter and the Deathly Hallows', 'author' => 'J.K. Rowling', 'publisher' => 'Scholastic', 'publish_year' => 2007, 'category' => 'Fantasy', 'quantity' => 5, 'available' => 5, 'description' => 'The seventh and final novel in the Harry Potter series.'],
            ['isbn' => '978-0-618-34625-9', 'title' => 'The Hobbit', 'author' => 'J.R.R. Tolkien', 'publisher' => 'Houghton Mifflin', 'publish_year' => 1937, 'category' => 'Fantasy', 'quantity' => 4, 'available' => 4, 'description' => 'A fantasy novel and children\'s book.'],
            ['isbn' => '978-0-553-21311-7', 'title' => 'A Game of Thrones', 'author' => 'George R.R. Martin', 'publisher' => 'Bantam', 'publish_year' => 1996, 'category' => 'Fantasy', 'quantity' => 4, 'available' => 3, 'description' => 'First book in A Song of Ice and Fire series.'],
            ['isbn' => '978-0-06-112241-5', 'title' => 'The Lion, the Witch and the Wardrobe', 'author' => 'C.S. Lewis', 'publisher' => 'HarperCollins', 'publish_year' => 1950, 'category' => 'Fantasy', 'quantity' => 3, 'available' => 3, 'description' => 'A classic fantasy novel set in Narnia.'],
            
            // Science Fiction
            ['isbn' => '978-0-7432-7356-5', 'title' => '1984', 'author' => 'George Orwell', 'publisher' => 'Signet Classic', 'publish_year' => 1949, 'category' => 'Science Fiction', 'quantity' => 4, 'available' => 3, 'description' => 'A dystopian social science fiction novel.'],
            ['isbn' => '978-0-439-02348-1', 'title' => 'The Hunger Games', 'author' => 'Suzanne Collins', 'publisher' => 'Scholastic', 'publish_year' => 2008, 'category' => 'Science Fiction', 'quantity' => 5, 'available' => 4, 'description' => 'A dystopian novel for young adults.'],
            ['isbn' => '978-0-345-39180-3', 'title' => 'Dune', 'author' => 'Frank Herbert', 'publisher' => 'Ace Books', 'publish_year' => 1965, 'category' => 'Science Fiction', 'quantity' => 3, 'available' => 3, 'description' => 'A science fiction novel about politics and religion on a desert planet.'],
            ['isbn' => '978-0-553-38256-3', 'title' => 'Foundation', 'author' => 'Isaac Asimov', 'publisher' => 'Spectra', 'publish_year' => 1951, 'category' => 'Science Fiction', 'quantity' => 2, 'available' => 2, 'description' => 'A science fiction novel about the fall and rise of civilizations.'],
            
            // Classic Fiction
            ['isbn' => '978-0-06-112008-4', 'title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'publisher' => 'Harper Perennial', 'publish_year' => 1960, 'category' => 'Fiction', 'quantity' => 3, 'available' => 3, 'description' => 'A classic of modern American literature.'],
            ['isbn' => '978-0-14-028329-5', 'title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'publisher' => 'Penguin Books', 'publish_year' => 1925, 'category' => 'Fiction', 'quantity' => 3, 'available' => 2, 'description' => 'A novel set in the Jazz Age.'],
            ['isbn' => '978-0-375-50167-0', 'title' => 'The Road', 'author' => 'Cormac McCarthy', 'publisher' => 'Knopf', 'publish_year' => 2006, 'category' => 'Fiction', 'quantity' => 2, 'available' => 2, 'description' => 'A post-apocalyptic novel.'],
            ['isbn' => '978-0-316-76948-0', 'title' => 'The Catcher in the Rye', 'author' => 'J.D. Salinger', 'publisher' => 'Little, Brown', 'publish_year' => 1951, 'category' => 'Fiction', 'quantity' => 3, 'available' => 3, 'description' => 'A story about teenage rebellion.'],
            ['isbn' => '978-0-06-093546-7', 'title' => 'The Alchemist', 'author' => 'Paulo Coelho', 'publisher' => 'HarperOne', 'publish_year' => 1988, 'category' => 'Fiction', 'quantity' => 4, 'available' => 4, 'description' => 'A philosophical book about following your dreams.'],
            
            // Mystery & Thriller
            ['isbn' => '978-0-7434-3487-9', 'title' => 'The Da Vinci Code', 'author' => 'Dan Brown', 'publisher' => 'Doubleday', 'publish_year' => 2003, 'category' => 'Mystery', 'quantity' => 3, 'available' => 2, 'description' => 'A mystery thriller novel.'],
            ['isbn' => '978-0-316-01617-0', 'title' => 'The Girl with the Dragon Tattoo', 'author' => 'Stieg Larsson', 'publisher' => 'Vintage Crime', 'publish_year' => 2005, 'category' => 'Mystery', 'quantity' => 3, 'available' => 3, 'description' => 'A psychological thriller mystery novel.'],
            ['isbn' => '978-0-385-53785-8', 'title' => 'Gone Girl', 'author' => 'Gillian Flynn', 'publisher' => 'Crown', 'publish_year' => 2012, 'category' => 'Mystery', 'quantity' => 2, 'available' => 1, 'description' => 'A psychological thriller about a missing wife.'],
            
            // Romance
            ['isbn' => '978-0-452-28423-4', 'title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'publisher' => 'Penguin Classics', 'publish_year' => 1813, 'category' => 'Romance', 'quantity' => 3, 'available' => 3, 'description' => 'A romantic novel of manners.'],
            ['isbn' => '978-0-14-303999-0', 'title' => 'Jane Eyre', 'author' => 'Charlotte Brontë', 'publisher' => 'Penguin Classics', 'publish_year' => 1847, 'category' => 'Romance', 'quantity' => 2, 'available' => 2, 'description' => 'A coming-of-age story and romance.'],
            ['isbn' => '978-0-14-062426-4', 'title' => 'Wuthering Heights', 'author' => 'Emily Brontë', 'publisher' => 'Penguin Classics', 'publish_year' => 1847, 'category' => 'Romance', 'quantity' => 2, 'available' => 2, 'description' => 'A tale of passion and revenge.'],
            
            // Non-Fiction
            ['isbn' => '978-0-14-118280-3', 'title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'publisher' => 'Harper', 'publish_year' => 2011, 'category' => 'Non-Fiction', 'quantity' => 5, 'available' => 4, 'description' => 'A brief history of humankind.'],
            ['isbn' => '978-0-307-58837-1', 'title' => 'Educated', 'author' => 'Tara Westover', 'publisher' => 'Random House', 'publish_year' => 2018, 'category' => 'Biography', 'quantity' => 3, 'available' => 3, 'description' => 'A memoir about education and self-discovery.'],
            ['isbn' => '978-1-84668-292-6', 'title' => 'Atomic Habits', 'author' => 'James Clear', 'publisher' => 'Avery', 'publish_year' => 2018, 'category' => 'Self-Help', 'quantity' => 4, 'available' => 4, 'description' => 'An easy and proven way to build good habits.'],
            ['isbn' => '978-0-06-231609-7', 'title' => 'Thinking, Fast and Slow', 'author' => 'Daniel Kahneman', 'publisher' => 'Farrar', 'publish_year' => 2011, 'category' => 'Psychology', 'quantity' => 2, 'available' => 2, 'description' => 'A book about decision making and cognitive biases.'],
            
            // Children's Books
            ['isbn' => '978-0-439-13959-0', 'title' => 'The Giving Tree', 'author' => 'Shel Silverstein', 'publisher' => 'Harper Collins', 'publish_year' => 1964, 'category' => 'Children', 'quantity' => 6, 'available' => 6, 'description' => 'A children\'s picture book.'],
            ['isbn' => '978-0-06-440055-8', 'title' => 'Where the Wild Things Are', 'author' => 'Maurice Sendak', 'publisher' => 'HarperCollins', 'publish_year' => 1963, 'category' => 'Children', 'quantity' => 5, 'available' => 5, 'description' => 'A beloved children\'s fantasy story.'],
            ['isbn' => '978-0-06-025373-3', 'title' => 'Charlotte\'s Web', 'author' => 'E.B. White', 'publisher' => 'HarperCollins', 'publish_year' => 1952, 'category' => 'Children', 'quantity' => 4, 'available' => 4, 'description' => 'A story about friendship and loyalty.'],
            
            // History & Philosophy
            ['isbn' => '978-0-14-044792-5', 'title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'publisher' => 'Bantam', 'publish_year' => 1988, 'category' => 'Science', 'quantity' => 2, 'available' => 2, 'description' => 'A landmark volume in science writing.'],
            ['isbn' => '978-0-14-303994-5', 'title' => 'Meditations', 'author' => 'Marcus Aurelius', 'publisher' => 'Penguin Classics', 'publish_year' => 180, 'category' => 'Philosophy', 'quantity' => 2, 'available' => 2, 'description' => 'Personal writings by the Roman Emperor.'],
            ['isbn' => '978-0-14-044913-4', 'title' => 'The Republic', 'author' => 'Plato', 'publisher' => 'Penguin Classics', 'publish_year' => -380, 'category' => 'Philosophy', 'quantity' => 2, 'available' => 2, 'description' => 'Plato\'s influential philosophical work.'],
            
            // Contemporary Popular
            ['isbn' => '978-0-316-01584-5', 'title' => 'The Fault in Our Stars', 'author' => 'John Green', 'publisher' => 'Dutton Books', 'publish_year' => 2012, 'category' => 'Young Adult', 'quantity' => 4, 'available' => 3, 'description' => 'A novel about two teens with cancer.'],
            ['isbn' => '978-0-06-243517-9', 'title' => 'Becoming', 'author' => 'Michelle Obama', 'publisher' => 'Crown', 'publish_year' => 2018, 'category' => 'Biography', 'quantity' => 3, 'available' => 3, 'description' => 'The memoir of former First Lady Michelle Obama.'],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Seed Members
        $members = [
            ['member_code' => 'MBR20250001', 'name' => 'Ahmad Rizki', 'email' => 'ahmad.rizki@email.com', 'phone' => '081234567890', 'address' => 'Jl. Merdeka No. 123, Jakarta', 'join_date' => '2025-01-15', 'status' => 'active'],
            ['member_code' => 'MBR20250002', 'name' => 'Siti Nurhaliza', 'email' => 'siti.nur@email.com', 'phone' => '081234567891', 'address' => 'Jl. Sudirman No. 45, Bandung', 'join_date' => '2025-02-10', 'status' => 'active'],
            ['member_code' => 'MBR20250003', 'name' => 'Budi Santoso', 'email' => 'budi.santoso@email.com', 'phone' => '081234567892', 'address' => 'Jl. Ahmad Yani No. 78, Surabaya', 'join_date' => '2025-03-05', 'status' => 'active'],
            ['member_code' => 'MBR20250004', 'name' => 'Dewi Lestari', 'email' => 'dewi.lestari@email.com', 'phone' => '081234567893', 'address' => 'Jl. Gatot Subroto No. 90, Medan', 'join_date' => '2025-04-20', 'status' => 'active'],
            ['member_code' => 'MBR20250005', 'name' => 'Eko Prasetyo', 'email' => 'eko.prasetyo@email.com', 'phone' => '081234567894', 'address' => 'Jl. Diponegoro No. 12, Yogyakarta', 'join_date' => '2025-05-15', 'status' => 'active'],
            ['member_code' => 'MBR20250006', 'name' => 'Fitri Handayani', 'email' => 'fitri.handa@email.com', 'phone' => '081234567895', 'address' => 'Jl. Pemuda No. 33, Semarang', 'join_date' => '2025-06-01', 'status' => 'active'],
            ['member_code' => 'MBR20250007', 'name' => 'Gunawan Wijaya', 'email' => 'gunawan.w@email.com', 'phone' => '081234567896', 'address' => 'Jl. Kartini No. 56, Malang', 'join_date' => '2025-07-12', 'status' => 'inactive'],
            ['member_code' => 'MBR20250008', 'name' => 'Hani Permata', 'email' => 'hani.permata@email.com', 'phone' => '081234567897', 'address' => 'Jl. Veteran No. 67, Makassar', 'join_date' => '2025-08-08', 'status' => 'active'],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }

        // Seed Borrowings (some active, some returned, some overdue)
        $borrowings = [
            // Active borrowing
            ['borrow_code' => 'BRW202512150001', 'member_id' => 1, 'book_id' => 3, 'borrow_date' => Carbon::now()->subDays(5), 'due_date' => Carbon::now()->addDays(9), 'return_date' => null, 'status' => 'borrowed', 'fine_amount' => 0],
            ['borrow_code' => 'BRW202512160001', 'member_id' => 2, 'book_id' => 7, 'borrow_date' => Carbon::now()->subDays(3), 'due_date' => Carbon::now()->addDays(11), 'return_date' => null, 'status' => 'borrowed', 'fine_amount' => 0],
            
            // Overdue borrowing
            ['borrow_code' => 'BRW202512010001', 'member_id' => 3, 'book_id' => 1, 'borrow_date' => Carbon::now()->subDays(20), 'due_date' => Carbon::now()->subDays(6), 'return_date' => null, 'status' => 'overdue', 'fine_amount' => 6000],
            
            // Returned borrowing
            ['borrow_code' => 'BRW202511200001', 'member_id' => 4, 'book_id' => 5, 'borrow_date' => Carbon::now()->subDays(30), 'due_date' => Carbon::now()->subDays(16), 'return_date' => Carbon::now()->subDays(18), 'status' => 'returned', 'fine_amount' => 0],
            ['borrow_code' => 'BRW202511250001', 'member_id' => 5, 'book_id' => 8, 'borrow_date' => Carbon::now()->subDays(25), 'due_date' => Carbon::now()->subDays(11), 'return_date' => Carbon::now()->subDays(12), 'status' => 'returned', 'fine_amount' => 0],
            ['borrow_code' => 'BRW202512050001', 'member_id' => 6, 'book_id' => 10, 'borrow_date' => Carbon::now()->subDays(15), 'due_date' => Carbon::now()->subDays(1), 'return_date' => Carbon::now()->subDays(3), 'status' => 'returned', 'fine_amount' => 2000], // Returned late
        ];

        foreach ($borrowings as $borrowing) {
            Borrowing::create($borrowing);
        }

        $this->command->info('Database seeded successfully!');
    }
}
