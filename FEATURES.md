# Modern Library Features - Usage Guide

## 🎨 Features Implemented

### 1. Toast Notification System
**Location**: `resources/js/toast.js`

**Usage**:
```javascript
// Success notification
window.toast.success('Data berhasil disimpan!');

// Error notification
window.toast.error('Terjadi kesalahan saat menyimpan data');

// Warning notification
window.toast.warning('Peringatan: Batas waktu hampir habis');

// Info notification
window.toast.info('Informasi: Update tersedia');

// Loading toast with updates
const loadingToast = window.toast.loading('Memproses data...');
// Update message
loadingToast.update('Hampir selesai...');
// Success
loadingToast.success('Selesai!');
// Or error
loadingToast.error('Gagal memproses');
```

### 2. Dark Mode Toggle
**Location**: `resources/js/darkmode.js`

**Features**:
- Auto-detects system theme preference
- Persists user choice in localStorage
- Smooth color transitions
- Toggle button in sidebar

**Usage**:
```javascript
// Toggle theme
window.darkMode.toggle();

// Set specific theme
window.darkMode.setTheme('light'); // or 'dark'

// Get current theme
const theme = window.darkMode.getTheme();
```

### 3. Dashboard Enhancements
**Location**: `resources/js/dashboard.js`

#### Animated Counters
```html
<p data-count="1250" data-duration="2000">0</p>
```

#### Confirmation Dialog
```javascript
// Basic confirmation
const confirmed = await ConfirmDialog.show({
    title: 'Konfirmasi',
    message: 'Apakah Anda yakin?',
    confirmText: 'Ya',
    cancelText: 'Tidak',
    type: 'warning'
});

if (confirmed) {
    // User clicked "Ya"
}

// Delete confirmation
const deleteConfirmed = await ConfirmDialog.confirmDelete('buku ini');
if (deleteConfirmed) {
    // Proceed with deletion
}
```

#### Skeleton Loaders
```javascript
// Show loading state
SkeletonLoader.show(element);

// Hide loading state
SkeletonLoader.hide(element);
```

#### Search with Debounce
```javascript
const searchInput = document.getElementById('search');
new SearchHandler(searchInput, (query) => {
    // Handle search
    console.log('Searching for:', query);
}, 500); // 500ms delay
```

### 4. Advanced Search System
**Location**: `resources/js/search.js`

#### Autocomplete Search
```javascript
const search = new AdvancedSearch({
    input: document.getElementById('search-input'),
    url: '/api/books/search',
    minChars: 2,
    debounceDelay: 300,
    onSelect: (item) => {
        console.log('Selected:', item);
        // Navigate or do something with selected item
    }
});

// Custom result formatting
search.formatResult = (item) => {
    return `
        <div class="result-title">${item.title}</div>
        <div class="result-subtitle">${item.author} • ${item.year}</div>
    `;
};
```

#### Filter Manager
```javascript
const filterManager = new FilterManager({
    filters: {
        category: {
            type: 'select',
            label: 'Kategori',
            options: [
                { value: 'fiction', label: 'Fiksi' },
                { value: 'non-fiction', label: 'Non-Fiksi' }
            ]
        },
        available: {
            type: 'checkbox',
            label: 'Tersedia'
        }
    },
    onChange: (filters) => {
        console.log('Active filters:', filters);
        // Apply filters to your data
    }
});
```

## 🎯 Quick Action Buttons

Quick action cards are automatically styled with glow effects:

```html
<div class="quick-action-grid">
    <a href="/books/create" class="quick-action-card glow-on-hover">
        <div class="quick-action-icon">
            <i data-lucide="plus"></i>
        </div>
        <span class="quick-action-text">Tambah Buku</span>
    </a>
</div>
```

## 🎨 CSS Classes Available

### Loading States
- `.loading` - Shimmer loading animation
- `.skeleton` - Skeleton loader element
- `.skeleton-text` - Text skeleton
- `.skeleton-header` - Header skeleton

### Utility Classes
- `.glow-on-hover` - Adds glow effect on hover
- `.stat-pulse` - Pulsing animation for stats
- `.searching` - Search input loading indicator

### Search & Filter
- `.search-wrapper` - Search container
- `.search-results` - Autocomplete dropdown
- `.search-result-item` - Individual result
- `.filter-container` - Filter group container
- `.filter-group` - Individual filter
- `.filter-badge` - Active filter badge

## 📱 Responsive Design

All features are mobile-responsive:
- Toast notifications adjust to screen size
- Quick actions grid becomes single column on mobile
- Sidebar becomes toggle-able on tablets/mobile
- Search results full-width on small screens

## 🔧 Integration with Laravel

### Flash Messages to Toast
Add in your controller:
```php
return redirect()->route('books.index')
    ->with('success', 'Buku berhasil ditambahkan!');
```

The layout will automatically convert it to a toast notification.

### Search API Example
```php
// BooksController.php
public function search(Request $request)
{
    $query = $request->get('q');
    
    $books = Book::where('title', 'like', "%{$query}%")
        ->orWhere('author', 'like', "%{$query}%")
        ->limit(10)
        ->get();
    
    return response()->json($books->map(function($book) {
        return [
            'id' => $book->id,
            'title' => $book->title,
            'subtitle' => $book->author . ' • ' . $book->publisher,
            'url' => route('books.show', $book)
        ];
    }));
}
```

## 🎉 Browser Compatibility

All features include Safari compatibility with `-webkit-` prefixes for:
- backdrop-filter effects
- CSS transitions
- Modern JavaScript features

Tested on:
- Chrome/Edge (latest)
- Firefox (latest)
- Safari 14+
- Mobile browsers (iOS Safari, Chrome Mobile)

## 💡 Tips

1. **Toast Notifications**: Keep messages concise (under 100 characters)
2. **Confirmation Dialogs**: Use sparingly for destructive actions only
3. **Animated Counters**: Better UX when numbers are significant (> 100)
4. **Search Autocomplete**: Set minChars to 2-3 for better performance
5. **Dark Mode**: Test all custom colors in both themes
