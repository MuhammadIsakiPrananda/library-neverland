@extends('layouts.app')

@section('title', 'Pengembalian Buku - Library Neverland')

@section('breadcrumbs')
    / <a href="{{ route('borrowings.index') }}">Peminjaman</a>
    / <span>Pengembalian</span>
@endsection

@push('styles')
@vite(['resources/css/books-clean.css', 'resources/css/books-modern.css'])
@endpush

@section('content')
<div class="content-header">
    <h1 class="content-title">↩️ Pengembalian Buku</h1>
    <p class="text-secondary">Proses pengembalian buku yang dipinjam</p>
</div>

<div class="grid grid-cols-3">
    <div style="grid-column: span 2;">
        <div class="card">
            <div class="card-header" style="border-bottom: 1px solid var(--border-color); padding-bottom: var(--spacing-lg); margin-bottom: var(--spacing-xl);">
                <h2 class="card-title">Detail Peminjaman</h2>
            </div>
            
            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <!-- Member & Book Info -->
                <div class="grid grid-cols-2 mb-xl">
                    <div>
                        <label class="form-label">Anggota</label>
                        <div style="display: flex; align-items: center; gap: var(--spacing-md); padding: var(--spacing-md); background: var(--glass-bg); border-radius: var(--radius-lg);">
                            <div style="width: 48px; height: 48px; border-radius: var(--radius-full); background: linear-gradient(135deg, var(--primary-light), var(--primary)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; flex-shrink: 0;">
                                {{ strtoupper(substr($borrowing->member->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight: 600; color: var(--text-primary);">{{ $borrowing->member->name }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $borrowing->member->member_code }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="form-label">Buku</label>
                        <div style="padding: var(--spacing-md); background: var(--glass-bg); border-radius: var(--radius-lg);">
                            <div style="font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">{{ $borrowing->book->title }}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $borrowing->book->author }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Timeline -->
                <div class="mb-xl">
                    <label class="form-label">Timeline Peminjaman</label>
                    <div style="display: flex; gap: var(--spacing-lg); align-items: center; padding: var(--spacing-lg); background: var(--glass-bg); border-radius: var(--radius-lg);">
                        <div style="flex: 1; text-align: center;">
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 4px;">Dipinjam</div>
                            <div style="font-weight: 600; color: var(--success);">
                                {{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}
                            </div>
                        </div>
                        
                        <div style="flex: 0 0 48px; height: 2px; background: linear-gradient(90deg, var(--success), var(--warning)); position: relative;">
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 8px; height: 8px; background: var(--primary); border-radius: 50%;"></div>
                        </div>
                        
                        <div style="flex: 1; text-align: center;">
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 4px;">Jatuh Tempo</div>
                            <div style="font-weight: 600; color: {{ $isOverdue ? 'var(--danger)' : 'var(--warning)' }};">
                                {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d M Y') }}
                            </div>
                        </div>
                        
                        <div style="flex: 0 0 48px; height: 2px; background: {{ $isOverdue ? 'var(--danger)' : 'var(--success)' }};"></div>
                        
                        <div style="flex: 1; text-align: center;">
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 4px;">Dikembalikan</div>
                            <div style="font-weight: 600; color: var(--primary);">
                                {{ now()->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Duration & Fine -->
                <div class="grid grid-cols-3 mb-xl">
                    <div style="padding: var(--spacing-lg); background: var(--glass-bg); border-radius: var(--radius-lg);">
                        <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                            <i data-lucide="calendar" style="width: 20px; height: 20px; color: var(--info);"></i>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Durasi</span>
                        </div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);">
                            {{ $daysElapsed }} Hari
                        </div>
                    </div>
                    
                    <div style="padding: var(--spacing-lg); background: var(--glass-bg); border-radius: var(--radius-lg);">
                        <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                            <i data-lucide="alert-circle" style="width: 20px; height: 20px; color: {{ $isOverdue ? 'var(--danger)' : 'var(--success)' }};"></i>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Keterlambatan</span>
                        </div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: {{ $isOverdue ? 'var(--danger)' : 'var(--success)' }};">
                            {{ $isOverdue ? $overdueDays : 0 }} Hari
                        </div>
                    </div>
                    
                    <div style="padding: var(--spacing-lg); background: {{ $fine > 0 ? 'linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05))' : 'var(--glass-bg)' }}; border-radius: var(--radius-lg); border: 1px solid {{ $fine > 0 ? 'rgba(239, 68, 68, 0.2)' : 'transparent' }};">
                        <div style="display: flex; align-items: center; gap: var(--spacing-sm); margin-bottom: var(--spacing-sm);">
                            <i data-lucide="dollar-sign" style="width: 20px; height: 20px; color: {{ $fine > 0 ? 'var(--danger)' : 'var(--success)' }};"></i>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">Denda</span>
                        </div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: {{ $fine > 0 ? 'var(--danger)' : 'var(--success)' }};">
                            Rp {{ number_format($fine, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                
                @if($fine > 0)
                <div class="alert alert-warning mb-xl">
                    <i data-lucide="alert-triangle"></i>
                    <div>
                        <strong>Perhatian!</strong>
                        <p style="margin: 4px 0 0 0; font-size: 0.875rem;">
                            Terdapat denda keterlambatan sebesar Rp {{ number_format($fine, 0, ',', '.') }}. 
                            Pastikan anggota telah melakukan pembayaran sebelum menyelesaikan pengembalian.
                        </p>
                    </div>
                </div>
                @else
                <div class="alert alert-success mb-xl">
                    <i data-lucide="check-circle"></i>
                    <div>
                        <strong>Tepat Waktu!</strong>
                        <p style="margin: 4px 0 0 0; font-size: 0.875rem;">
                            Buku dikembalikan tepat waktu. Tidak ada denda yang perlu dibayarkan.
                        </p>
                    </div>
                </div>
                @endif
                
                <!-- Condition Check -->
                <div class="form-group">
                    <label class="form-label">Kondisi Buku</label>
                    <div style="display: flex; gap: var(--spacing-md);">
                        <label style="flex: 1; display: flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-md); background: var(--glass-bg); border: 2px solid var(--border-color); border-radius: var(--radius-lg); cursor: pointer; transition: all 0.3s ease;">
                            <input type="radio" name="condition" value="good" checked style="width: 18px; height: 18px;">
                            <div>
                                <div style="font-weight: 600; color: var(--text-primary);">Baik</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Tidak ada kerusakan</div>
                            </div>
                        </label>
                        <label style="flex: 1; display: flex; align-items: center; gap: var(--spacing-sm); padding: var(--spacing-md); background: var(--glass-bg); border: 2px solid var(--border-color); border-radius: var(--radius-lg); cursor: pointer; transition: all 0.3s ease;">
                            <input type="radio" name="condition" value="damaged" style="width: 18px; height: 18px;">
                            <div>
                                <div style="font-weight: 600; color: var(--text-primary);">Rusak</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Ada kerusakan</div>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan jika ada kerusakan atau hal lain yang perlu dicatat...">{{ old('notes') }}</textarea>
                </div>
                
                <div class="flex gap-md" style="justify-content: flex-end; margin-top: var(--spacing-xl); padding-top: var(--spacing-xl); border-top: 1px solid var(--border-color);">
                    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
                        <i data-lucide="x"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="check-circle"></i>
                        Konfirmasi Pengembalian
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Sidebar Info -->
    <div>
        <div class="card mb-lg">
            <h3 class="card-title mb-lg">Riwayat Peminjaman</h3>
            <div style="display: flex; flex-direction: column; gap: var(--spacing-md);">
                @php
                    $memberHistory = \App\Models\Borrowing::where('member_id', $borrowing->member_id)
                        ->where('id', '!=', $borrowing->id)
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                
                @forelse($memberHistory as $history)
                <div style="padding: var(--spacing-md); background: var(--glass-bg); border-radius: var(--radius-lg); border-left: 3px solid {{ $history->status === 'returned' ? 'var(--success)' : 'var(--warning)' }};">
                    <div style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin-bottom: 4px;">
                        {{ $history->book->title }}
                    </div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                        {{ \Carbon\Carbon::parse($history->borrow_date)->format('d M Y') }}
                        @if($history->status === 'returned')
                            <span style="color: var(--success);">• Dikembalikan</span>
                        @else
                            <span style="color: var(--warning);">• Dipinjam</span>
                        @endif
                    </div>
                </div>
                @empty
                <p style="font-size: 0.875rem; color: var(--text-muted); text-align: center; padding: var(--spacing-lg);">
                    Belum ada riwayat lain
                </p>
                @endforelse
            </div>
        </div>
        
        <div class="card">
            <h3 class="card-title mb-lg">Informasi Denda</h3>
            <div style="padding: var(--spacing-md); background: var(--glass-bg); border-radius: var(--radius-lg); margin-bottom: var(--spacing-md);">
                <div style="display: flex; justify-content: space-between; margin-bottom: var(--spacing-sm);">
                    <span style="font-size: 0.875rem; color: var(--text-muted);">Denda per hari</span>
                    <span style="font-weight: 600; color: var(--text-primary);">Rp 1.000</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="font-size: 0.875rem; color: var(--text-muted);">Maksimal denda</span>
                    <span style="font-weight: 600; color: var(--text-primary);">Rp 50.000</span>
                </div>
            </div>
            <p style="font-size: 0.75rem; color: var(--text-muted); line-height: 1.6;">
                Denda keterlambatan dihitung otomatis berdasarkan jumlah hari keterlambatan. Maksimal denda adalah Rp 50.000 per buku.
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Radio button styling
document.querySelectorAll('input[name="condition"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('input[name="condition"]').forEach(r => {
            const label = r.closest('label');
            if (r.checked) {
                label.style.borderColor = 'var(--primary)';
                label.style.background = 'rgba(59, 130, 246, 0.1)';
            } else {
                label.style.borderColor = 'var(--border-color)';
                label.style.background = 'var(--glass-bg)';
            }
        });
    });
});

// Initialize checked state
document.querySelector('input[name="condition"]:checked').dispatchEvent(new Event('change'));

// Initialize Lucide icons
if (typeof lucide !== 'undefined') {
    lucide.createIcons();
}
</script>
@endpush
@endsection
