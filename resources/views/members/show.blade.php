@extends('layouts.app')

@section('title', 'Detail Anggota - ' . $member->name)

@section('breadcrumbs')
    / <a href="{{ route('members.index') }}">Anggota</a>
    / <span>{{ $member->name }}</span>
@endsection

@section('content')
<div class="content-header flex justify-between items-center">
    <div>
        <h1 class="content-title">{{ $member->name }}</h1>
        <p class="text-secondary">Detail dan riwayat peminjaman anggota</p>
    </div>
    <div class="flex gap-md">
        <a href="{{ route('members.edit', $member) }}" class="btn btn-secondary">
            <i data-lucide="edit"></i>
            Edit
        </a>
    </div>
</div>

<div class="grid grid-cols-3 mb-xl">
    <!-- Member Info Card -->
    <div>
        <div class="card">
            <h3 class="card-title mb-lg">Informasi Anggota</h3>
            
            <div style="margin-bottom: var(--spacing-lg); padding-bottom: var(--spacing-lg); border-bottom: 1px solid var(--glass-border);">
                <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: var(--spacing-xs);">Kode Anggota</div>
                <div style="font-size: 1.25rem; font-weight: 700; font-family: 'Courier New', monospace; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $member->member_code }}</div>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: var(--spacing-md);">
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: var(--spacing-xs);">Email</div>
                    <div style="color: var(--text-primary);">{{ $member->email }}</div>
                </div>
                
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: var(--spacing-xs);">Telepon</div>
                    <div style="color: var(--text-primary);">{{ $member->phone }}</div>
                </div>
                
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: var(--spacing-xs);">Alamat</div>
                    <div style="color: var(--text-primary);">{{ $member->address ?? 'Tidak ada' }}</div>
                </div>
                
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: var(--spacing-xs);">Tanggal Bergabung</div>
                    <div style="color: var(--text-primary);">{{ $member->join_date->format('d F Y') }}</div>
                </div>
                
                <div>
                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: var(--spacing-xs);">Status</div>
                    <div>
                        @if($member->status == 'active')
                            <span class="badge badge-green">Aktif</span>
                        @else
                            <span class="badge badge-red">Tidak Aktif</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Borrowing Stats -->
    <div style="grid-column: span 2;">
        <div class="grid grid-cols-2 gap-lg mb-xl">
            <div class="stat-card">
                <div class="stat-card-content">
                    <div class="stat-card-info">
                        <h3>Peminjaman Aktif</h3>
                        <p>{{ $activeBorrowings->count() }}</p>
                    </div>
                    <div class="stat-card-icon" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(59, 130, 246, 0.1)); color: #60a5fa;">
                        <i data-lucide="book-copy"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-content">
                    <div class="stat-card-info">
                        <h3>Total Riwayat</h3>
                        <p>{{ $borrowingHistory->count() }}</p>
                    </div>
                    <div class="stat-card-icon" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(16, 185, 129, 0.1)); color: #34d399;">
                        <i data-lucide="history"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Active Borrowings -->
        @if($activeBorrowings->count() > 0)
            <div class="card mb-xl">
                <div class="card-header">
                    <h3 class="card-title">Peminjaman Aktif</h3>
                    <span class="badge badge-blue">{{ $activeBorrowings->count() }}</span>
                </div>
                <div style="display: flex; flex-direction: column; gap: var(--spacing-sm);">
                    @foreach($activeBorrowings as $borrowing)
                        <div class="flex justify-between items-center" style="padding: var(--spacing-md); background: var(--glass-bg); border-radius: var(--radius-lg);">
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">{{ $borrowing->book->title }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">
                                    Dipinjam: {{ $borrowing->borrow_date->format('d M Y') }} • 
                                    Jatuh Tempo: {{ $borrowing->due_date->format('d M Y') }}
                                </div>
                            </div>
                            <div class="flex gap-sm items-center">
                                <span class="badge badge-{{ $borrowing->status_label['color'] }}">{{ $borrowing->status_label['text'] }}</span>
                                <a href="{{ route('borrowings.return', $borrowing) }}" class="btn btn-success btn-sm">
                                    <i data-lucide="corner-down-left"></i>
                                    Kembalikan
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <!-- Borrowing History -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Peminjaman</h3>
            </div>
            @if($borrowingHistory->count() > 0)
                <div class="table-container" style="border: none; background: transparent;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrowingHistory->take(10) as $borrowing)
                                <tr>
                                    <td><strong style="color: var(--text-primary);">{{ $borrowing->book->title }}</strong></td>
                                    <td>{{ $borrowing->borrow_date->format('d M Y') }}</td>
                                    <td>{{ $borrowing->return_date->format('d M Y') }}</td>
                                    <td>
                                        @if($borrowing->fine_amount > 0)
                                            <span class="badge badge-red">Rp {{ number_format($borrowing->fine_amount, 0, ',', '.') }}</span>
                                        @else
                                            <span class="badge badge-green">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="text-align: center; color: var(--text-muted); padding: var(--spacing-xl);">Belum ada riwayat peminjaman</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    lucide.createIcons();
</script>
@endpush
