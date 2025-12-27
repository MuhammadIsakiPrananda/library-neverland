@extends('layouts.app')

@section('title', 'Koleksi Buku - Library Neverland')

@section('breadcrumbs')
    / <span>Buku</span>
@endsection

@push('styles')
@vite(['resources/css/books-clean.css', 'resources/css/books-modern.css'])
@endpush

@section('content')
<div class="dashboard-container">
    {{-- Header --}}
    <div class="welcome-header">
        <div class="welcome-content">
            <h1 class="welcome-title">📚 Koleksi Buku</h1>
            <p class="welcome-subtitle">Kelola dan pantau seluruh koleksi buku perpustakaan</p>
        </div>
        <div class="welcome-actions">
            <button class="action-btn" onclick="window.location.reload()" title="Refresh">
                <i data-lucide="refresh-cw"></i>
            </button>
            <a href="{{ route('books.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;">
                <i data-lucide="plus" style="width: 18px; height: 18px;"></i>
                <span>Tambah Buku</span>
            </a>
        </div>
    </div>

    {{-- Quick Stats - Clean & Simple --}}
    <div class="quick-stats">
        <div class="stat-box stat-blue">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="book-open"></i>
                </div>
                @if($books->total() > 0 && $categories->count() > 0)
                    <div class="stat-badge">
                        <i data-lucide="library"></i>
                        <span>{{ $categories->count() }} kategori</span>
                    </div>
                @endif
            </div>
            <div class="stat-body">
                <div class="stat-label">Total Judul</div>
                <div class="stat-number">{{ number_format($books->total()) }}</div>
                <div class="stat-description">Buku dalam koleksi</div>
            </div>
        </div>

        <div class="stat-box stat-green">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="package"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-label">Total Stok</div>
                <div class="stat-number">{{ number_format($books->sum('quantity')) }}</div>
                <div class="stat-description">Total eksemplar</div>
            </div>
        </div>

        <div class="stat-box stat-purple">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="check-circle"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-label">Tersedia</div>
                <div class="stat-number">{{ number_format($books->sum('available')) }}</div>
                <div class="stat-description">Siap dipinjam</div>
            </div>
        </div>

        <div class="stat-box stat-yellow">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="book-copy"></i>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-label">Dipinjam</div>
                <div class="stat-number">{{ number_format($books->sum('quantity') - $books->sum('available')) }}</div>
                <div class="stat-description">Sedang dipinjam</div>
            </div>
        </div>
    </div>

    {{-- Search & Filter --}}
    <div class="modern-card">
        <div class="card-header-modern">
            <div class="header-icon">
                <i data-lucide="search"></i>
            </div>
            <div class="header-content">
                <h3 class="card-title-modern">Pencarian Buku</h3>
                <p class="card-subtitle-modern">Temukan buku dengan mudah dan cepat</p>
            </div>
        </div>
        <div class="card-body-modern">
            <form method="GET" action="{{ route('books.index') }}" class="search-filter-form" id="searchForm">
                <div class="form-row">
                    {{-- Search Input --}}
                    <div class="form-group flex-1">
                        <label class="form-label" for="searchInput">
                            <i data-lucide="search"></i>
                            <span>Pencarian</span>
                        </label>
                        <input 
                            type="text" 
                            id="searchInput"
                            name="search" 
                            class="form-control" 
                            placeholder="Cari judul, penulis, penerbit, atau ISBN..." 
                            value="{{ request('search') }}"
                            autocomplete="off">
                    </div>
                    
                    {{-- Category Filter --}}
                    <div class="form-group">
                        <label class="form-label" for="categoryFilter">
                            <i data-lucide="tag"></i>
                            <span>Kategori</span>
                        </label>
                        <select name="category" id="categoryFilter" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    {{-- Availability Filter --}}
                    <div class="form-group">
                        <label class="form-label" for="availabilityFilter">
                            <i data-lucide="filter"></i>
                            <span>Ketersediaan</span>
                        </label>
                        <select name="availability" id="availabilityFilter" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>
                                Tersedia
                            </option>
                            <option value="unavailable" {{ request('availability') == 'unavailable' ? 'selected' : '' }}>
                                Tidak Tersedia
                            </option>
                        </select>
                    </div>
                </div>
                
                {{-- Action Buttons --}}
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="search"></i>
                        <span>Cari Buku</span>
                    </button>
                    
                    @if(request()->hasAny(['search', 'category', 'availability']))
                        <a href="{{ route('books.index') }}" class="btn btn-secondary">
                            <i data-lucide="rotate-ccw"></i>
                            <span>Reset Filter</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if($books->count() > 0)
        <div class="modern-card">
            <div class="card-header-modern">
                <div class="header-icon">
                    <i data-lucide="library"></i>
                </div>
                <div class="header-content">
                    <h3 class="card-title-modern">Daftar Buku</h3>
                    <p class="card-subtitle-modern">
                        {{ number_format($books->count()) }} dari {{ number_format($books->total()) }} buku
                        @if(request()->hasAny(['search', 'category', 'availability']))
                            • <span style="color: var(--primary-light);">Terfilter</span>
                        @endif
                    </p>
                </div>
            </div>
            <div class="card-body-modern">
                <div class="books-grid-modern">
                    @foreach($books as $book)
                        <div class="book-item-modern" data-book-id="{{ $book->id }}">
                            <div class="book-cover-modern">
                                @if($book->cover_image)
                                    <img 
                                        src="{{ asset('storage/' . $book->cover_image) }}" 
                                        alt="Cover - {{ $book->title }}" 
                                        class="book-image"
                                        loading="lazy">
                                @else
                                    <div class="book-placeholder">
                                        <i data-lucide="book-open"></i>
                                    </div>
                                @endif
                                
                                <div class="book-cover-overlay">
                                    <div class="overlay-actions">
                                        <a href="{{ route('books.edit', $book) }}" 
                                           class="overlay-btn overlay-btn-edit"
                                           title="Edit">
                                            <i data-lucide="edit-3"></i>
                                            <span>Edit</span>
                                        </a>
                                        
                                        <form action="{{ route('books.destroy', $book) }}" 
                                              method="POST" 
                                              class="inline-form"
                                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="overlay-btn overlay-btn-danger"
                                                    title="Hapus">
                                                <i data-lucide="trash-2"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="book-details-modern">
                                <div class="book-category-badge">
                                    <i data-lucide="tag"></i>
                                    <span>{{ $book->category }}</span>
                                </div>
                                
                                <h4 class="book-title-modern">{{ $book->title }}</h4>
                                
                                <p class="book-author-modern">
                                    <i data-lucide="user-circle"></i>
                                    <span>{{ $book->author }}</span>
                                </p>
                                
                                @if($book->publisher || $book->publish_year)
                                    <p class="book-publisher-modern">
                                        <i data-lucide="building-2"></i>
                                        <span>
                                            {{ $book->publisher ?? '-' }}
                                            @if($book->publish_year)
                                                <span class="year-badge">{{ $book->publish_year }}</span>
                                            @endif
                                        </span>
                                    </p>
                                @endif
                                
                                <p class="book-isbn-modern">
                                    <i data-lucide="hash"></i>
                                    <span>{{ $book->isbn }}</span>
                                </p>
                                
                                <div class="book-stock-modern">
                                    <div class="stock-item">
                                        <span class="stock-label">Stok</span>
                                        <span class="stock-value">{{ $book->quantity }}</span>
                                    </div>
                                    <div class="stock-divider"></div>
                                    <div class="stock-item">
                                        <span class="stock-label">Tersedia</span>
                                        <span class="stock-value stock-available">{{ $book->available }}</span>
                                    </div>
                                    <div class="stock-divider"></div>
                                    <div class="stock-item">
                                        <span class="stock-label">Pinjam</span>
                                        <span class="stock-value stock-borrowed">{{ $book->quantity - $book->available }}</span>
                                    </div>
                                </div>
                                
                                @if($book->available > 0)
                                    <span class="status-pill status-success">
                                        <i data-lucide="check-circle"></i>
                                        <span>Tersedia</span>
                                    </span>
                                @else
                                    <span class="status-pill status-danger">
                                        <i data-lucide="alert-circle"></i>
                                        <span>Tidak Tersedia</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($books->hasPages())
                    <div class="pagination-wrapper">
                        {{ $books->links() }}
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="modern-card">
            <div class="card-body-modern">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i data-lucide="book-x"></i>
                    </div>
                    
                    <h3 class="empty-title">
                        @if(request()->hasAny(['search', 'category', 'availability']))
                            Tidak Ada Hasil
                        @else
                            Belum Ada Buku
                        @endif
                    </h3>
                    
                    <p class="empty-description">
                        @if(request()->hasAny(['search', 'category', 'availability']))
                            Tidak ditemukan buku yang sesuai. Coba ubah kata kunci pencarian.
                        @else
                            Mulai tambahkan buku pertama untuk membangun koleksi perpustakaan.
                        @endif
                    </p>
                    
                    <div class="empty-actions">
                        @if(request()->hasAny(['search', 'category', 'availability']))
                            <a href="{{ route('books.index') }}" class="btn btn-primary">
                                <i data-lucide="refresh-ccw"></i>
                                <span>Lihat Semua</span>
                            </a>
                        @else
                            <a href="{{ route('books.create') }}" class="btn btn-primary">
                                <i data-lucide="plus-circle"></i>
                                <span>Tambah Buku</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    lucide.createIcons();
    
    // Scroll animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    
    document.querySelectorAll('.book-item-modern').forEach(card => observer.observe(card));
    
    // Form auto-trim
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('blur', function() {
            this.value = this.value.trim();
        });
    }
</script>
@endpush
@endsection
