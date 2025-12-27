@extends('layouts.app')

@section('title', isset($member) ? 'Edit Anggota' : 'Tambah Anggota')

@section('breadcrumbs')
    / <a href="{{ route('members.index') }}">Anggota</a>
    / <span>{{ isset($member) ? 'Edit' : 'Tambah' }}</span>
@endsection

@push('styles')
@vite(['resources/css/books-clean.css', 'resources/css/books-modern.css'])
<style>
    /* ============================================
       MODERN FORM STYLES - EYE-CATCHING
       ============================================ */
    
    .form-container-modern {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    /* Header with Gradient Animation */
    .form-header-premium {
        background: linear-gradient(135deg, 
            #667eea 0%, 
            #3b82f6 50%, 
            #764ba2 100%);
        border-radius: 1.25rem;
        padding: 2.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .form-header-premium::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: pulse-wave 4s ease-in-out infinite;
    }
    
    @keyframes pulse-wave {
        0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.3; }
        50% { transform: scale(1.2) rotate(180deg); opacity: 0.6; }
    }
    
    .form-header-premium h1 {
        font-size: 2rem;
        font-weight: 800;
        margin: 0 0 0.75rem;
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .form-header-premium p {
        opacity: 0.95;
        margin: 0;
        font-size: 1rem;
        position: relative;
        z-index: 1;
        font-weight: 500;
    }
    
    /* Form Card - Premium */
    .form-card-premium {
        background: white;
        border-radius: 1.25rem;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(59, 130, 246, 0.1);
        transition: all 0.3s ease;
    }
    
    .form-card-premium:hover {
        box-shadow: 0 15px 40px rgba(59, 130, 246, 0.15);
        transform: translateY(-2px);
    }
    
    /* Input Groups with Icons */
    .input-group-modern {
        margin-bottom: 1.75rem;
        position: relative;
    }
    
    .input-label-premium {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.625rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .input-label-premium i {
        color: #3b82f6;
    }
    
    .input-wrapper {
        position: relative;
    }
    
    .input-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        transition: all 0.3s ease;
        pointer-events: none;
    }
    
    .form-input-premium {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid rgba(148, 163, 184, 0.2);
        border-radius: 0.75rem;
        font-size: 1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: white;
        font-weight: 500;
    }
    
    .form-input-premium:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        transform: translateY(-2px);
    }
    
    .form-input-premium:focus ~ .input-icon {
        color: #3b82f6;
        transform: translateY(-50%) scale(1.1);
    }
    
    .form-input-premium.no-icon {
        padding-left: 1rem;
    }
    
    /* Textarea */
    textarea.form-input-premium {
        resize: vertical;
        min-height: 120px;
        padding-top: 1rem;
    }
    
    /* Select with Custom Arrow */
    select.form-input-premium {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%233b82f6' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 20px;
        padding-right: 3rem;
    }
    
    /* Helper Text */
    .helper-text {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8125rem;
        color: var(--text-muted);
        margin-top: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: rgba(59, 130, 246, 0.05);
        border-radius: 0.5rem;
        border-left: 3px solid #3b82f6;
    }
    
    .helper-text i {
        flex-shrink: 0;
    }
    
    /* Error Messages */
    .error-message {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #ef4444;
        font-size: 0.8125rem;
        margin-top: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: rgba(239, 68, 68, 0.05);
        border-radius: 0.5rem;
        border-left: 3px solid #ef4444;
        font-weight: 500;
    }
    
    /* Action Buttons - Premium */
    .form-actions-premium {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 2px solid rgba(148, 163, 184, 0.1);
    }
    
    .btn-premium {
        padding: 1rem 2rem;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        cursor: pointer;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }
    
    .btn-premium::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .btn-premium:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-premium.primary {
        background: linear-gradient(135deg, #667eea 0%, #3b82f6 50%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
    }
    
    .btn-premium.primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
    }
    
    .btn-premium.secondary {
        background: white;
        color: var(--text-secondary);
        border: 2px solid rgba(148, 163, 184, 0.3);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .btn-premium.secondary:hover {
        background: rgba(59, 130, 246, 0.05);
        border-color: #3b82f6;
        color: #3b82f6;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }
    
    .btn-premium i {
        position: relative;
        z-index: 1;
    }
    
    .btn-premium span {
        position: relative;
        z-index: 1;
    }
    
    /* Info Sidebar - Premium */
    .info-sidebar-premium {
        background: linear-gradient(135deg, 
            rgba(99, 102, 241, 0.08) 0%, 
            rgba(59, 130, 246, 0.08) 100%);
        border-radius: 1.25rem;
        padding: 2rem;
        border: 2px solid rgba(59, 130, 246, 0.1);
        backdrop-filter: blur(10px);
    }
    
    .info-sidebar-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }
    
    .info-card-premium {
        background: white;
        padding: 1.5rem;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(59, 130, 246, 0.1);
        margin-bottom: 1.25rem;
        transition: all 0.3s ease;
    }
    
    .info-card-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.15);
    }
    
    .info-card-premium:last-child {
        margin-bottom: 0;
    }
    
    .info-card-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }
    
    .info-icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    }
    
    .info-card-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .info-card-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: #3b82f6;
        margin-top: 0.5rem;
    }
    
    .info-card-description {
        font-size: 0.8125rem;
        color: var(--text-muted);
        margin: 0;
        line-height: 1.5;
    }
    
    /* Grid System */
    .form-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        align-items: start;
    }
    
    @media (max-width: 1024px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
    
    /* ============================================
       DARK MODE
       ============================================ */
    
    [data-theme="dark"] .form-header-premium {
        background: linear-gradient(135deg, #5b21b6 0%, #2563eb 50%, #7c3aed 100%);
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
    }
    
    [data-theme="dark"] .form-card-premium {
        background: var(--bg-secondary);
        border-color: var(--glass-border);
    }
    
    [data-theme="dark"] .form-input-premium {
        background: var(--bg-tertiary);
        border-color: var(--glass-border);
        color: var(--text-primary);
    }
    
    [data-theme="dark"] .form-input-premium:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
    }
    
    [data-theme="dark"] .helper-text {
        background: rgba(59, 130, 246, 0.1);
    }
    
    [data-theme="dark"] .error-message {
        background: rgba(239, 68, 68, 0.1);
    }
    
    [data-theme="dark"] .btn-premium.primary {
        background: linear-gradient(135deg, #5b21b6 0%, #2563eb 50%, #7c3aed 100%);
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.5);
    }
    
    [data-theme="dark"] .btn-premium.secondary {
        background: var(--bg-tertiary);
        color: var(--text-primary);
        border-color: var(--glass-border);
    }
    
    [data-theme="dark"] .info-sidebar-premium {
        background: linear-gradient(135deg, 
            rgba(30, 58, 138, 0.15) 0%, 
            rgba(59, 130, 246, 0.15) 100%);
        border-color: rgba(59, 130, 246, 0.2);
    }
    
    [data-theme="dark"] .info-card-premium {
        background: var(--bg-tertiary);
        border-color: var(--glass-border);
    }
    
    [data-theme="dark"] .info-icon-circle {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    }
    
    [data-theme="dark"] .info-card-value {
        color: #60a5fa;
    }
</style>
@endpush

@section('content')

<div class="dashboard-container form-container-modern">
    {{-- Premium Header --}}
    <div class="form-header-premium">
        <h1>
            <i data-lucide="{{ isset($member) ? 'user-cog' : 'user-plus' }}" style="width: 32px; height: 32px;"></i>
            {{ isset($member) ? 'Edit Anggota' : 'Tambah Anggota Baru' }}
        </h1>
        <p>{{ isset($member) ? 'Update informasi anggota perpustakaan' : 'Daftarkan anggota baru untuk sistem perpustakaan' }}</p>
    </div>

    <div class="form-grid">
        {{-- Main Form Section --}}
        <div>
            <div class="form-card-premium">
                <form action="{{ isset($member) ? route('members.update', $member) : route('members.store') }}" method="POST">
                    @csrf
                    @if(isset($member))
                        @method('PUT')
                    @endif
                    
                    {{-- Full Name --}}
                    <div class="input-group-modern">
                        <label class="input-label-premium">
                            <i data-lucide="user" style="width: 16px; height: 16px;"></i>
                            Nama Lengkap *
                        </label>
                        <div class="input-wrapper">
                            <input type="text" 
                                   name="name" 
                                   class="form-input-premium @error('name') border-danger @enderror" 
                                   value="{{ old('name', $member->name ?? '') }}" 
                                   placeholder="Masukkan nama lengkap anggota"
                                   required>
                            <i data-lucide="user" class="input-icon" style="width: 20px; height: 20px;"></i>
                        </div>
                        @error('name')
                            <div class="error-message">
                                <i data-lucide="alert-circle" style="width: 16px; height: 16px;"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    
                    {{-- Email & Phone Grid --}}
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.75rem;">
                        {{-- Email --}}
                        <div class="input-group-modern" style="margin-bottom: 0;">
                            <label class="input-label-premium">
                                <i data-lucide="mail" style="width: 16px; height: 16px;"></i>
                                Email *
                            </label>
                            <div class="input-wrapper">
                                <input type="email" 
                                       name="email" 
                                       class="form-input-premium @error('email') border-danger @enderror" 
                                       value="{{ old('email', $member->email ?? '') }}" 
                                       placeholder="contoh@email.com"
                                       required>
                                <i data-lucide="mail" class="input-icon" style="width: 20px; height: 20px;"></i>
                            </div>
                            @error('email')
                                <div class="error-message">
                                    <i data-lucide="alert-circle" style="width: 16px; height: 16px;"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                        
                        {{-- Phone --}}
                        <div class="input-group-modern" style="margin-bottom: 0;">
                            <label class="input-label-premium">
                                <i data-lucide="phone" style="width: 16px; height: 16px;"></i>
                                Telepon *
                            </label>
                            <div class="input-wrapper">
                                <input type="text" 
                                       name="phone" 
                                       class="form-input-premium @error('phone') border-danger @enderror" 
                                       value="{{ old('phone', $member->phone ?? '') }}" 
                                       placeholder="08xxxxxxxxxx"
                                       required>
                                <i data-lucide="phone" class="input-icon" style="width: 20px; height: 20px;"></i>
                            </div>
                            @error('phone')
                                <div class="error-message">
                                    <i data-lucide="alert-circle" style="width: 16px; height: 16px;"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>
                    
                    {{-- Address --}}
                    <div class="input-group-modern">
                        <label class="input-label-premium">
                            <i data-lucide="map-pin" style="width: 16px; height: 16px;"></i>
                            Alamat Lengkap
                        </label>
                        <div class="input-wrapper">
                            <textarea name="address" 
                                      class="form-input-premium no-icon @error('address') border-danger @enderror" 
                                      rows="4"
                                      placeholder="Masukkan alamat lengkap anggota...">{{ old('address', $member->address ?? '') }}</textarea>
                        </div>
                        @error('address')
                            <div class="error-message">
                                <i data-lucide="alert-circle" style="width: 16px; height: 16px;"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    
                    {{-- Status --}}
                    <div class="input-group-modern">
                        <label class="input-label-premium">
                            <i data-lucide="check-circle" style="width: 16px; height: 16px;"></i>
                            Status Anggota *
                        </label>
                        <div class="input-wrapper">
                            <select name="status" 
                                    class="form-input-premium @error('status') border-danger @enderror" 
                                    required>
                                <option value="active" {{ old('status', $member->status ?? 'active') == 'active' ? 'selected' : '' }}>
                                    Aktif - Dapat meminjam buku
                                </option>
                                <option value="inactive" {{ old('status', $member->status ?? '') == 'inactive' ? 'selected' : '' }}>
                                    Tidak Aktif - Tidak dapat meminjam
                                </option>
                            </select>
                            <i data-lucide="shield" class="input-icon" style="width: 20px; height: 20px;"></i>
                        </div>
                        @error('status')
                            <div class="error-message">
                                <i data-lucide="alert-circle" style="width: 16px; height: 16px;"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @else
                            <div class="helper-text">
                                <i data-lucide="info" style="width: 16px; height: 16px;"></i>
                                <span>Anggota dengan status tidak aktif tidak dapat melakukan peminjaman buku</span>
                            </div>
                        @enderror
                    </div>
                    
                    {{-- Action Buttons --}}
                    <div class="form-actions-premium">
                        <a href="{{ route('members.index') }}" class="btn-premium secondary">
                            <i data-lucide="x" style="width: 20px; height: 20px;"></i>
                            <span>Batal</span>
                        </a>
                        <button type="submit" class="btn-premium primary">
                            <i data-lucide="save" style="width: 20px; height: 20px;"></i>
                            <span>{{ isset($member) ? 'Update Anggota' : 'Simpan Anggota' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        {{-- Info Sidebar --}}
        <div>
            <div class="info-sidebar-premium">
                <h3 class="info-sidebar-title">
                    <i data-lucide="info" style="width: 24px; height: 24px;"></i>
                    {{ isset($member) ? 'Informasi Anggota' : 'Informasi' }}
                </h3>
                
                @if(isset($member))
                    {{-- Member Code --}}
                    <div class="info-card-premium">
                        <div class="info-card-header">
                            <div class="info-icon-circle">
                                <i data-lucide="hash" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div style="flex: 1;">
                                <div class="info-card-label">Kode Anggota</div>
                            </div>
                        </div>
                        <div class="info-card-value" style="font-family: 'Courier New', monospace;">
                            {{ $member->member_code }}
                        </div>
                    </div>
                    
                    {{-- Join Date --}}
                    <div class="info-card-premium">
                        <div class="info-card-header">
                            <div class="info-icon-circle" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                                <i data-lucide="calendar" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div style="flex: 1;">
                                <div class="info-card-label">Tanggal Bergabung</div>
                            </div>
                        </div>
                        <div class="info-card-value" style="font-size: 1rem; color: var(--text-primary);">
                            {{ $member->join_date->format('d F Y') }}
                        </div>
                        <p class="info-card-description" style="margin-top: 0.5rem;">
                            {{ $member->join_date->diffForHumans() }}
                        </p>
                    </div>
                    
                    {{-- Active Borrowings --}}
                    <div class="info-card-premium">
                        <div class="info-card-header">
                            <div class="info-icon-circle" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                                <i data-lucide="book-open" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div style="flex: 1;">
                                <div class="info-card-label">Peminjaman Aktif</div>
                            </div>
                        </div>
                        <div class="info-card-value">
                            {{ $member->activeBorrowings()->count() }} Buku
                        </div>
                        <p class="info-card-description" style="margin-top: 0.5rem;">
                            @if($member->activeBorrowings()->count() > 0)
                                Sedang meminjam {{ $member->activeBorrowings()->count() }} buku
                            @else
                                Tidak ada peminjaman aktif
                            @endif
                        </p>
                    </div>
                @else
                    {{-- Auto Code Info --}}
                    <div class="info-card-premium">
                        <div class="info-card-header">
                            <div class="info-icon-circle">
                                <i data-lucide="sparkles" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div style="flex: 1;">
                                <strong style="font-size: 1rem; color: var(--text-primary);">Kode Otomatis</strong>
                            </div>
                        </div>
                        <p class="info-card-description" style="margin-top: 0.75rem;">
                            Kode anggota akan dibuat secara otomatis oleh sistem saat menyimpan data.
                        </p>
                    </div>
                    
                    {{-- Default Active Status --}}
                    <div class="info-card-premium">
                        <div class="info-card-header">
                            <div class="info-icon-circle" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                                <i data-lucide="user-check" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div style="flex: 1;">
                                <strong style="font-size: 1rem; color: var(--text-primary);">Status Aktif</strong>
                            </div>
                        </div>
                        <p class="info-card-description" style="margin-top: 0.75rem;">
                            Anggota baru secara default akan memiliki status aktif dan dapat langsung meminjam buku.
                        </p>
                    </div>
                    
                    {{-- Quick Tips --}}
                    <div class="info-card-premium">
                        <div class="info-card-header">
                            <div class="info-icon-circle" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
                                <i data-lucide="lightbulb" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div style="flex: 1;">
                                <strong style="font-size: 1rem; color: var(--text-primary);">Tips</strong>
                            </div>
                        </div>
                        <p class="info-card-description" style="margin-top: 0.75rem;">
                            Pastikan data yang dimasukkan akurat dan lengkap untuk memudahkan proses peminjaman.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    lucide.createIcons();
</script>
@endpush
