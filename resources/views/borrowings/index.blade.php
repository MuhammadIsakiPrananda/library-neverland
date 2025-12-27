@extends('layouts.app')

@section('title', 'Daftar Peminjaman - Library Neverland')

@section('breadcrumbs')
    / <span>Peminjaman</span>
@endsection

@push('styles')
@vite(['resources/css/books-clean.css', 'resources/css/books-modern.css'])
@endpush

@section('content')
<div class="content-header">
    <h1 class="content-title">📚 Daftar Peminjaman</h1>
    <p class="text-secondary">Kelola transaksi peminjaman buku perpustakaan</p>
</div>

<!-- Quick Stats -->
<div class="stats-grid">
    <div class="stat-card-premium stat-gradient-blue">
        <i data-lucide="book-open" class="stat-icon"></i>
        <div class="stat-value">{{ $totalBorrowings }}</div>
        <div class="stat-label">Total Peminjaman</div>
    </div>
    
    <div class="stat-card-premium stat-gradient-cyan">
        <i data-lucide="clock" class="stat-icon"></i>
        <div class="stat-value">{{ $activeBorrowings }}</div>
        <div class="stat-label">Sedang Dipinjam</div>
    </div>
    
    <div class="stat-card-premium stat-gradient-green">
        <i data-lucide="check-circle" class="stat-icon"></i>
        <div class="stat-value">{{ $returnedBorrowings }}</div>
        <div class="stat-label">Sudah Kembali</div>
    </div>
    
    <div class="stat-card-premium stat-gradient-red">
        <i data-lucide="alert-circle" class="stat-icon"></i>
        <div class="stat-value">{{ $overdueBorrowings }}</div>
        <div class="stat-label">Terlambat</div>
    </div>
</div>

<!-- Filters -->
<div class="books-toolbar-modern">
    <div class="search-box-modern">
        <i data-lucide="search" class="search-icon"></i>
        <input type="text" id="searchInput" class="search-input" placeholder="Cari berdasarkan kode peminjaman, nama anggota, atau judul buku...">
    </div>
    
    <div class="toolbar-actions">
        <div class="filter-dropdown">
            <button class="btn-filter-modern" id="statusFilterBtn">
                <i data-lucide="filter"></i>
                <span>{{ request('status') ? ucfirst(request('status')) : 'Semua Status' }}</span>
                <i data-lucide="chevron-down"></i>
            </button>
            <div class="filter-dropdown-menu" id="statusFilterMenu">
                <a href="{{ route('borrowings.index') }}" class="filter-option {{ !request('status') ? 'active' : '' }}">
                    <i data-lucide="list"></i>
                    Semua
                </a>
                <a href="{{ route('borrowings.index', ['status' => 'borrowed']) }}" class="filter-option {{ request('status') == 'borrowed' ? 'active' : '' }}">
                    <i data-lucide="book-open"></i>
                    Sedang Dipinjam
                </a>
                <a href="{{ route('borrowings.index', ['status' => 'returned']) }}" class="filter-option {{ request('status') == 'returned' ? 'active' : '' }}">
                    <i data-lucide="check-circle"></i>
                    Sudah Dikembalikan
                </a>
                <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}" class="filter-option {{ request('status') == 'overdue' ? 'active' : '' }}">
                    <i data-lucide="alert-circle"></i>
                    Terlambat
                </a>
            </div>
        </div>
        
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
            <i data-lucide="plus"></i>
            Pinjam Buku
        </a>
    </div>
</div>

<!-- Borrowings Grid -->
<div class="books-grid-modern" id="borrowingsGrid">
    @forelse($borrowings as $borrowing)
        <div class="book-item-modern member-card-modern borrowing-card-premium" data-search="{{ strtolower($borrowing->borrow_code . ' ' . $borrowing->member->name . ' ' . $borrowing->book->title) }}">
            <!-- Cover/Header Section -->
            <div class="book-cover-modern member-avatar-section borrowing-header-section">
                <div class="book-cover-overlay">
                    @if($borrowing->status == 'borrowed')
                        <a href="{{ route('borrowings.return', $borrowing) }}" class="overlay-btn overlay-btn-view">
                            <i data-lucide="check-circle"></i>
                            Kembalikan
                        </a>
                    @endif
                </div>
                
                <!-- Borrow Code Badge -->
                <div class="book-category-badge member-code-badge" style="margin-bottom: 1rem;">
                    {{ $borrowing->borrow_code }}
                </div>
                
                <!-- Status Badge -->
                @php
                    $statusClass = match($borrowing->status) {
                        'borrowed' => 'active',
                        'returned' => 'inactive',
                        'overdue' => 'inactive',
                        default => 'active'
                    };
                    
                    $statusColor = match($borrowing->status) {
                        'borrowed' => 'linear-gradient(135deg, rgba(59, 130, 246, 0.9) 0%, rgba(96, 165, 250, 0.85) 100%)',
                        'returned' => 'linear-gradient(135deg, rgba(16, 185, 129, 0.9) 0%, rgba(52, 211, 153, 0.85) 100%)',
                        'overdue' => 'linear-gradient(135deg, rgba(239, 68, 68, 0.9) 0%, rgba(248, 113, 113, 0.85) 100%)',
                        default => 'linear-gradient(135deg, rgba(59, 130, 246, 0.9) 0%, rgba(96, 165, 250, 0.85) 100%)'
                    };
                    
                    $statusIcon = match($borrowing->status) {
                        'borrowed' => 'book-open',
                        'returned' => 'check-circle',
                        'overdue' => 'alert-circle',
                        default => 'book-open'
                    };
                @endphp
                
                <div class="member-status-badge {{ $statusClass }}" style="background: {{ $statusColor }} !important;">
                    <i data-lucide="{{ $statusIcon }}"></i>
                    {{ $borrowing->status_label['text'] }}
                </div>
            </div>
            
            <!-- Details Section -->
            <div class="book-details-modern">
                <!-- Member Info -->
                <div class="book-title-modern" style="font-size: 1.125rem; margin: 0.75rem 0 0.5rem 0;">
                    {{ $borrowing->member->name }}
                </div>
                
                <div class="book-author-modern" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <i data-lucide="credit-card" style="width: 16px; height: 16px;"></i>
                    <span>{{ $borrowing->member->member_code }}</span>
                </div>
                
                <div class="book-publisher-modern" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                    <i data-lucide="phone" style="width: 16px; height: 16px;"></i>
                    <span>{{ $borrowing->member->phone }}</span>
                </div>
                
                <hr style="border: none; border-top: 1px solid rgba(0, 0, 0, 0.06); margin: 1rem 0;">
                
                <!-- Book Info -->
                <div class="book-author-modern" style="font-weight: 700; color: #3b82f6; margin-bottom: 0.5rem;">
                    <i data-lucide="book-open" style="width: 16px; height: 16px; display: inline; margin-right: 0.5rem;"></i>
                    {{ $borrowing->book->title }}
                </div>
                
                <div class="book-publisher-modern" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <i data-lucide="pen-tool" style="width: 16px; height: 16px;"></i>
                    <span>{{ $borrowing->book->author }}</span>
                </div>
                
                <!-- Stock Info -->
                <div class="book-stock-modern" style="margin-top: 1rem;">
                    <div class="stock-row">
                        <div class="stock-item">
                            <div class="stock-label">
                                <i data-lucide="calendar-plus"></i>
                                <span>Tanggal Pinjam</span>
                            </div>
                            <div class="stock-value">{{ $borrowing->borrow_date->format('d M Y') }}</div>
                        </div>
                        
                        <div class="stock-item">
                            <div class="stock-label">
                                <i data-lucide="calendar-clock"></i>
                                <span>Jatuh Tempo</span>
                            </div>
                            <div class="stock-value" style="color: {{ $borrowing->status == 'overdue' ? '#ef4444' : '#64748b' }};">
                                {{ $borrowing->due_date->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                    
                    @if($borrowing->return_date)
                        <div class="stock-row" style="margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid rgba(0, 0, 0, 0.06);">
                            <div class="stock-item">
                                <div class="stock-label">
                                    <i data-lucide="check-circle"></i>
                                    <span>Dikembalikan</span>
                                </div>
                                <div class="stock-value" style="color: #10b981;">{{ $borrowing->return_date->format('d M Y') }}</div>
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Actions -->
                <div class="book-actions-modern" style="margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid rgba(0, 0, 0, 0.06);">
                    @if($borrowing->status == 'borrowed')
                        <a href="{{ route('borrowings.return', $borrowing) }}" class="action-btn-modern btn-info">
                            <i data-lucide="check-circle"></i>
                            Kembalikan
                        </a>
                    @endif
                    
                    <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn-modern btn-danger" onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                            <i data-lucide="trash-2"></i>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state-modern" style="grid-column: 1 / -1;">
            <div class="empty-icon">
                <i data-lucide="inbox"></i>
            </div>
            <h3 class="empty-title">Belum Ada Data Peminjaman</h3>
            <p class="empty-text">Belum ada transaksi peminjaman yang tercatat dalam sistem</p>
            <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
                <i data-lucide="plus"></i>
                Tambah Peminjaman Pertama
            </a>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($borrowings->hasPages())
    <div class="pagination-wrapper">
        {{ $borrowings->links() }}
    </div>
@endif
@endsection

@push('scripts')
<script>
// Search functionality
document.getElementById('searchInput')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.borrowing-card-premium[data-search]');
    
    cards.forEach(card => {
        const searchData = card.getAttribute('data-search');
        if (searchData.includes(searchTerm)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
});

// Filter dropdown toggle
document.getElementById('statusFilterBtn')?.addEventListener('click', function() {
    const menu = document.getElementById('statusFilterMenu');
    menu.classList.toggle('show');
});

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const filterBtn = document.getElementById('statusFilterBtn');
    const filterMenu = document.getElementById('statusFilterMenu');
    
    if (filterBtn && filterMenu && !filterBtn.contains(e.target) && !filterMenu.contains(e.target)) {
        filterMenu.classList.remove('show');
    }
});

// Initialize Lucide icons
if (typeof lucide !== 'undefined') {
    lucide.createIcons();
}
</script>
@endpush
