# Contributing to Library Neverland

Terima kasih telah tertarik untuk berkontribusi pada Library Neverland! 🎉

## 📋 Code of Conduct

Dengan berpartisipasi dalam proyek ini, Anda diharapkan untuk menjaga lingkungan yang ramah dan profesional.

## 🚀 Cara Berkontribusi

### Melaporkan Bug

Sebelum membuat bug report:
1. Pastikan bug belum dilaporkan dengan mencari di [Issues](https://github.com/yourusername/library-neverland/issues)
2. Gunakan template bug report yang disediakan
3. Sertakan informasi:
   - Langkah-langkah untuk reproduce bug
   - Perilaku yang diharapkan vs aktual
   - Screenshot jika relevan
   - Environment details (OS, PHP version, dll)

### Mengajukan Fitur Baru

1. Cek [Issues](https://github.com/yourusername/library-neverland/issues) untuk fitur serupa
2. Buat issue baru dengan label `enhancement`
3. Jelaskan:
   - Masalah yang ingin dipecahkan
   - Solusi yang diusulkan
   - Alternatif yang sudah dipertimbangkan

### Pull Request Process

#### 1. Fork & Setup

```bash
# Fork repository
# Clone fork Anda
git clone https://github.com/your-username/library-neverland.git
cd library-neverland

# Add upstream remote
git remote add upstream https://github.com/original/library-neverland.git

# Install dependencies
composer install
npm install
```

#### 2. Create Branch

```bash
# Update main branch
git checkout main
git pull upstream main

# Create feature branch
git checkout -b feature/your-feature-name

# Atau untuk bug fix
git checkout -b fix/bug-description
```

#### 3. Make Changes

- Ikuti Laravel coding standards
- Tulis kode yang clean dan readable
- Tambahkan comments untuk logic yang kompleks
- Update dokumentasi jika perlu

#### 4. Testing

```bash
# Run tests
composer test

# Check code style
./vendor/bin/pint

# Fix code style
./vendor/bin/pint
```

#### 5. Commit

Gunakan conventional commit messages:

```bash
git add .
git commit -m "feat: add book export feature"
```

**Commit Types:**
- `feat:` - Fitur baru
- `fix:` - Bug fix
- `docs:` - Perubahan dokumentasi
- `style:` - Formatting (tidak mengubah logic)
- `refactor:` - Refactoring code
- `test:` - Menambah/update tests
- `chore:` - Maintenance tasks
- `perf:` - Performance improvements

**Examples:**
```
feat: add PDF export for borrowing reports
fix: resolve book search autocomplete issue
docs: update API documentation for members endpoint
style: fix indentation in BookController
refactor: extract validation logic to form request
test: add unit tests for Book model
chore: update dependencies
perf: optimize database queries in dashboard
```

#### 6. Push & Create PR

```bash
# Push ke fork Anda
git push origin feature/your-feature-name

# Buat Pull Request di GitHub
```

**PR Guidelines:**
- Gunakan PR template yang disediakan
- Jelaskan perubahan yang dibuat
- Reference related issues
- Tambahkan screenshot untuk UI changes
- Pastikan semua tests passed

## 💻 Development Guidelines

### Code Style

Kami menggunakan Laravel Pint untuk code formatting:

```bash
# Format semua files
./vendor/bin/pint

# Format specific file
./vendor/bin/pint app/Models/Book.php

# Check tanpa auto-fix
./vendor/bin/pint --test
```

### Naming Conventions

#### Controllers
```php
// Singular, PascalCase
BookController.php
MemberController.php
```

#### Models
```php
// Singular, PascalCase
Book.php
Member.php
Borrowing.php
```

#### Migrations
```php
// Plural for table creation
2024_01_01_000000_create_books_table.php

// Descriptive for alterations
2024_01_01_000001_add_isbn_to_books_table.php
```

#### Views
```php
// kebab-case
books/index.blade.php
books/create-or-edit.blade.php
```

#### Routes
```php
// kebab-case, plural
/books
/members
/borrowings
```

### Database

#### Migrations
```php
// Use descriptive column names
$table->string('member_code');
$table->date('borrow_date');

// Add indexes for foreign keys
$table->foreignId('book_id')->index();

// Use appropriate data types
$table->decimal('fine_amount', 10, 2);
```

#### Model Relationships
```php
// Use type hints
public function borrowings(): HasMany
{
    return $this->hasMany(Borrowing::class);
}
```

### Frontend

#### CSS Classes
```css
/* Use kebab-case */
.book-card {}
.member-list {}

/* Use BEM for complex components */
.card__header {}
.card__body {}
.card__footer {}
```

#### JavaScript
```javascript
// Use camelCase for variables and functions
const bookTitle = 'Example';
function searchBooks() {}

// Use PascalCase for classes
class AdvancedSearch {}
```

## 🧪 Testing

### Writing Tests

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_books_list(): void
    {
        // Arrange
        Book::factory()->count(5)->create();

        // Act
        $response = $this->get('/books');

        // Assert
        $response->assertStatus(200);
        $response->assertViewHas('books');
    }

    public function test_user_can_create_book(): void
    {
        $bookData = [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'isbn' => '1234567890',
            'stock' => 5
        ];

        $response = $this->post('/books', $bookData);

        $response->assertRedirect('/books');
        $this->assertDatabaseHas('books', ['title' => 'Test Book']);
    }
}
```

### Test Coverage

Usahakan untuk:
- Test semua controller methods
- Test model relationships
- Test validation rules
- Test edge cases

## 📝 Documentation

### Code Comments

```php
/**
 * Calculate fine amount for overdue borrowing
 *
 * @param  int  $daysOverdue  Number of days overdue
 * @return float  Fine amount in currency
 */
public function calculateFine(int $daysOverdue): float
{
    // Fine rate: 1000 per day
    return $daysOverdue * 1000;
}
```

### API Documentation

Update API docs ketika menambah/mengubah endpoints:

```php
/**
 * @api {get} /api/books/:id Get Book Detail
 * @apiName GetBook
 * @apiGroup Books
 *
 * @apiParam {Number} id Book's unique ID
 *
 * @apiSuccess {Object} book Book object
 * @apiSuccess {Number} book.id Book ID
 * @apiSuccess {String} book.title Book title
 */
```

## 🔍 Review Process

### PR Review Checklist

Reviewer akan memeriksa:
- [ ] Code follows project conventions
- [ ] Tests are added/updated
- [ ] Documentation is updated
- [ ] No breaking changes (atau dijelaskan)
- [ ] Performance considerations
- [ ] Security implications
- [ ] Code is readable and maintainable

### Mendapatkan Feedback

- Bersikap terbuka terhadap kritik konstruktif
- Respond to review comments
- Update PR based on feedback
- Mark conversations as resolved

## 🆘 Butuh Bantuan?

- 📖 Baca [Documentation](README.md)
- 💬 Join [Discussions](https://github.com/yourusername/library-neverland/discussions)
- 🐛 Check existing [Issues](https://github.com/yourusername/library-neverland/issues)
- 📧 Email: your.email@example.com

## 📜 License

Dengan berkontribusi, Anda setuju bahwa kontribusi Anda akan dilisensikan di bawah MIT License.

---

**Terima kasih atas kontribusi Anda! 🙏**
