@extends('layouts.app')

@section('title', 'Pinjam Buku - Library Neverland')

@section('breadcrumbs')
    / <a href="{{ route('borrowings.index') }}">Peminjaman</a>
    / <span>Pinjam Buku</span>
@endsection

@push('styles')
@vite(['resources/css/books-clean.css', 'resources/css/books-modern.css'])
@endpush

@section('content')
<div class="content-header">
    <h1 class="content-title">📖 Pinjam Buku Baru</h1>
    <p class="text-secondary">Catat transaksi peminjaman buku baru</p>
</div>

<div class="grid grid-cols-3">
    <div style="grid-column: span 2;">
        <div class="card">
            <form action="{{ route('borrowings.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Pilih Anggota *</label>
                    <select name="member_id" class="form-control @error('member_id') border-danger @enderror" required id="memberSelect">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->member_code }} - {{ $member->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('member_id')
                        <small style="color: var(--danger); font-size: 0.75rem; margin-top: 4px; display: block;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Pilih Buku *</label>
                    <select name="book_id" class="form-control @error('book_id') border-danger @enderror" required id="bookSelect">
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }} 
                                    data-available="{{ $book->available }}" data-title="{{ $book->title }}">
                                {{ $book->title }} - {{ $book->author }} (Tersedia: {{ $book->available }})
                            </option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <small style="color: var(--danger); font-size: 0.75rem; margin-top: 4px; display: block;">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Lama Peminjaman (Hari) *</label>
                    <input type="number" name="borrow_days" class="form-control @error('borrow_days') border-danger @enderror" 
                           value="{{ old('borrow_days', 14) }}" min="1" max="30" required id="borrowDays">
                    @error('borrow_days')
                        <small style="color: var(--danger); font-size: 0.75rem; margin-top: 4px; display: block;">{{ $message }}</small>
                    @enderror
                    <small style="color: var(--text-muted); font-size: 0.75rem; margin-top: 4px; display: block;">Maksimal 30 hari</small>
                </div>
                
                <!-- Due Date Preview -->
                <div class="alert alert-info">
                    <i data-lucide="calendar"></i>
                    <div>
                        <strong>Tanggal Pengembalian:</strong>
                        <span id="dueDatePreview">-</span>
                    </div>
                </div>
                
                <div class="flex gap-md" style="justify-content: flex-end; margin-top: var(--spacing-xl);">
                    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
                        <i data-lucide="x"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="check-circle"></i>
                        Proses Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar Info -->
    <div>
        <div class="card mb-lg">
            <h3 class="card-title mb-lg">Informasi Peminjaman</h3>
            <div style="display: flex; flex-direction: column; gap: var(--spacing-md);">
                <div style="padding: var(--spacing-md); background: var(--glass-bg); border-radius: var(--radius-lg);">
                    <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <i data-lucide="clock" style="width: 16px; height: 16px; color: var(--info);"></i>
                        <strong style="font-size: 0.875rem;">Durasi</strong>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0;">Peminjaman standar adalah 14 hari</p>
                </div>
                
                <div style="padding: var(--spacing-md); background: var(--glass-bg); border-radius: var(--radius-lg);">
                    <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <i data-lucide="alert-triangle" style="width: 16px; height: 16px; color: var(--warning);"></i>
                        <strong style="font-size: 0.875rem;">Denda</strong>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0;">Rp 1.000 per hari keterlambatan</p>
                </div>
                
                <div style="padding: var(--spacing-md); background: var(--glass-bg); border-radius: var(--radius-lg);">
                    <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                        <i data-lucide="book" style="width: 16px; height: 16px; color: var(--primary);"></i>
                        <strong style="font-size: 0.875rem;">Maksimal</strong>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin: 0;">3 buku per anggota</p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h3 class="card-title mb-lg">Perhatian</h3>
            <p style="font-size: 0.875rem; color: var(--text-muted); line-height: 1.6;">
                Pastikan buku dalam kondisi baik dan anggota memiliki kartu keanggotaan aktif sebelum melakukan peminjaman.
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Calculate due date
function calculateDueDate() {
    const days = parseInt(document.getElementById('borrowDays').value) || 14;
    const dueDate = new Date();
    dueDate.setDate(dueDate.getDate() + days);
    
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('dueDatePreview').textContent = dueDate.toLocaleDateString('id-ID', options);
}

document.getElementById('borrowDays').addEventListener('input', calculateDueDate);
calculateDueDate();

// Book availability check
document.getElementById('bookSelect').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const available = parseInt(selected.dataset.available);
    
    if (available <= 0) {
        alert('⚠️ Buku ini tidak tersedia untuk dipinjam saat ini');
        this.value = '';
    }
});

// Initialize Lucide icons
if (typeof lucide !== 'undefined') {
    lucide.createIcons();
}
</script>
@endpush
@endsection
