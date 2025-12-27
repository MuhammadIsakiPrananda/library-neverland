@extends('layouts.app')

@section('title', isset($book) ? 'Edit Buku' : 'Tambah Buku')

@section('breadcrumbs')
    / <a href="{{ route('books.index') }}">Buku</a>
    / <span>{{ isset($book) ? 'Edit' : 'Tambah' }}</span>
@endsection

@section('content')
<style>
    /* Clean Form Styles - Dashboard Consistent */
    .form-container { max-width: 900px; margin: 0 auto; }
    .form-section { display: grid; gap: 1rem; }
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.5rem; }
    .form-label { font-size: 0.875rem; font-weight: 600; color: var(--text-primary); display: flex; align-items: center; gap: 0.375rem; }
    .required { color: #ef4444; }
    .form-input, .form-textarea { 
        width: 100%; 
        padding: 0.75rem 1rem; 
        border: 2px solid rgba(26, 77, 122, 0.15); 
        border-radius: 0.75rem; 
        font-size: 0.9375rem; 
        transition: all 0.3s ease; 
        background: white; 
        font-family: inherit;
    }
    .form-input:focus, .form-textarea:focus { 
        outline: none; 
        border-color: var(--primary-light); 
        box-shadow: 0 0 0 4px rgba(26, 77, 122, 0.08); 
        transform: translateY(-1px);
    }
    .form-textarea { min-height: 120px; resize: vertical; line-height: 1.6; }
    .form-hint { font-size: 0.8125rem; color: var(--text-muted); }
    .form-error { color: #ef4444; font-size: 0.8125rem; margin-top: 0.25rem; display: flex; align-items: center; gap: 0.375rem; }
    .form-actions { 
        display: flex; 
        gap: 1rem; 
        margin-top: 2rem; 
        padding-top: 2rem; 
        border-top: 2px solid rgba(26, 77, 122, 0.08); 
    }
    .image-preview { 
        margin-top: 1rem; 
        border-radius: 1rem; 
        overflow: hidden; 
        border: 2px solid rgba(26, 77, 122, 0.1); 
        max-width: 300px; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }
    .image-preview img { width: 100%; height: auto; display: block; }
    .file-input-wrapper { position: relative; display: inline-block; width: 100%; }
    .file-input-wrapper input[type="file"] { position: absolute; opacity: 0; width: 0.1px; height: 0.1px; }
    .file-input-label { 
        display: inline-flex; 
        align-items: center; 
        gap: 0.625rem; 
        padding: 0.875rem 1.5rem; 
        background: linear-gradient(135deg, #1a4d7a 0%, #2563eb 100%); 
        color: white; 
        border-radius: 0.75rem; 
        cursor: pointer; 
        font-weight: 600; 
        font-size: 0.9375rem; 
        transition: all 0.3s ease; 
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.25); 
    }
    .file-input-label:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4); 
    }
    .file-name { 
        margin-top: 0.75rem; 
        font-size: 0.875rem; 
        color: var(--text-secondary); 
        padding: 0.75rem 1rem; 
        background: rgba(26, 77, 122, 0.05); 
        border-radius: 0.625rem; 
        border: 2px dashed rgba(26, 77, 122, 0.2); 
    }
    .file-name.empty { color: var(--text-muted); font-style: italic; }
    
    /* Dark Mode Support */
    [data-theme="dark"] .form-input, [data-theme="dark"] .form-textarea { 
        background: var(--bg-tertiary); 
        border-color: var(--glass-border); 
        color: var(--text-primary); 
    }
    [data-theme="dark"] .form-input:focus, [data-theme="dark"] .form-textarea:focus { 
        border-color: #3b82f6; 
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); 
    }
    [data-theme="dark"] .file-input-label { 
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); 
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3); 
    }
    [data-theme="dark"] .file-input-label:hover { box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5); }
    [data-theme="dark"] .file-name { background: var(--bg-tertiary); border-color: var(--glass-border); }
    @media (max-width: 768px) { .form-row-2 { grid-template-columns: 1fr; } .form-actions { flex-direction: column; } }
</style>

<div class="dashboard-container">
    <div class="form-container">
        <!-- Header -->
        <div class="welcome-header">
            <div class="welcome-content">
                <h1 class="welcome-title">{{ isset($book) ? '✏️ Edit Buku' : '➕ Tambah Buku' }}</h1>
                <p class="welcome-subtitle">{{ isset($book) ? 'Perbarui informasi buku' : 'Isi formulir di bawah ini untuk menambahkan buku baru' }}</p>
            </div>
        </div>
        
        <!-- Form Card -->
        <div class="modern-card">
            <div class="card-body-modern">
                <form action="{{ isset($book) ? route('books.update', $book) : route('books.store') }}" method="POST" enctype="multipart/form-data" id="bookForm">
            @csrf
            @if(isset($book))
                @method('PUT')
            @endif
            
            <div class="form-section">
                <!-- ISBN & Category -->
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label">
                            <i data-lucide="hash" style="width: 16px; height: 16px;"></i>
                            ISBN <span class="required">*</span>
                        </label>
                        <input type="text" name="isbn" class="form-input @error('isbn') border-red-500 @enderror" value="{{ old('isbn', $book->isbn ?? '') }}" placeholder="978-3-16-148410-0" required>
                        @error('isbn')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i data-lucide="tag" style="width: 16px; height: 16px;"></i>
                            Kategori <span class="required">*</span>
                        </label>
                        <input type="text" name="category" class="form-input @error('category') border-red-500 @enderror" value="{{ old('category', $book->category ?? '') }}" placeholder="Fiction, Science, History..." required>
                        @error('category')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                    </div>
                </div>
                
                <!-- Title -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="book-open" style="width: 16px; height: 16px;"></i>
                        Judul Buku <span class="required">*</span>
                    </label>
                    <input type="text" name="title" class="form-input @error('title') border-red-500 @enderror" value="{{ old('title', $book->title ?? '') }}" placeholder="Masukkan judul buku..." required>
                    @error('title')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                </div>
                
                <!-- Author -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="user" style="width: 16px; height: 16px;"></i>
                        Penulis <span class="required">*</span>
                    </label>
                    <input type="text" name="author" class="form-input @error('author') border-red-500 @enderror" value="{{ old('author', $book->author ?? '') }}" placeholder="Masukkan nama penulis..." required>
                    @error('author')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                </div>
                
                <!-- Publisher & Year -->
                <div class="form-row-2">
                    <div class="form-group">
                        <label class="form-label">
                            <i data-lucide="building" style="width: 16px; height: 16px;"></i>
                            Penerbit
                        </label>
                        <input type="text" name="publisher" class="form-input @error('publisher') border-red-500 @enderror" value="{{ old('publisher', $book->publisher ?? '') }}" placeholder="Nama penerbit...">
                        @error('publisher')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i data-lucide="calendar" style="width: 16px; height: 16px;"></i>
                            Tahun Terbit
                        </label>
                        <input type="number" name="publish_year" class="form-input @error('publish_year') border-red-500 @enderror" value="{{ old('publish_year', $book->publish_year ?? '') }}" min="1000" max="{{ date('Y') }}" placeholder="{{ date('Y') }}">
                        @error('publish_year')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                    </div>
                </div>
                
                <!-- Quantity -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="package" style="width: 16px; height: 16px;"></i>
                        Jumlah Buku <span class="required">*</span>
                    </label>
                    <input type="number" name="quantity" class="form-input @error('quantity') border-red-500 @enderror" value="{{ old('quantity', $book->quantity ?? 1) }}" min="1" placeholder="1" required>
                    <div class="form-hint"><i data-lucide="info" style="width: 14px; height: 14px;"></i> Total buku yang tersedia</div>
                    @error('quantity')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                </div>
                
                <!-- Cover Image -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="image" style="width: 16px; height: 16px;"></i>
                        Cover Buku
                    </label>
                    <div class="file-input-wrapper">
                        <input type="file" name="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp" id="coverInput">
                        <label for="coverInput" class="file-input-label">
                            <i data-lucide="upload" style="width: 18px; height: 18px;"></i>
                            Pilih Gambar
                        </label>
                        <div id="fileName" class="file-name empty">Belum ada file dipilih</div>
                    </div>
                    <div class="form-hint"><i data-lucide="image" style="width: 14px; height: 14px;"></i> Format: JPG, PNG, WEBP (Max: 2MB)</div>
                    @error('cover_image')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                    <div id="imagePreview" class="image-preview" style="display: none;"><img id="previewImg" style="width: 100%; height: auto;"></div>
                </div>
                
                <!-- Description -->
                <div class="form-group">
                    <label class="form-label">
                        <i data-lucide="file-text" style="width: 16px; height: 16px;"></i>
                        Deskripsi
                    </label>
                    <textarea name="description" class="form-textarea @error('description') border-red-500 @enderror" placeholder="Deskripsi singkat tentang buku...">{{ old('description', $book->description ?? '') }}</textarea>
                    @error('description')<div class="form-error"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> {{ $message }}</div>@enderror
                </div>
                
                <!-- Actions -->
                <div class="form-actions">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">
                        <i data-lucide="x-circle"></i>
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="{{ isset($book) ? 'save' : 'plus-circle' }}"></i>
                        <span>{{ isset($book) ? 'Simpan Perubahan' : 'Tambah Buku' }}</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
    // Image preview and filename display
    document.getElementById('coverInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const fileNameDiv = document.getElementById('fileName');
        
        if (file) {
            // Update filename display
            fileNameDiv.textContent = file.name;
            fileNameDiv.classList.remove('empty');
            
            // Image preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                const previewImg = document.getElementById('previewImg');
                preview.style.display = 'block';
                previewImg.src = e.target.result;
            }
            reader.readAsDataURL(file);
        } else {
            fileNameDiv.textContent = 'Belum ada file dipilih';
            fileNameDiv.classList.add('empty');
            document.getElementById('imagePreview').style.display = 'none';
        }
    });
    
    // Form validation enhancement
    const form = document.getElementById('bookForm');
    form.addEventListener('submit', function(e) {
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i data-lucide="loader" style="animation: spin 1s linear infinite;"></i><span>Menyimpan...</span>';
    });
    
    // Initialize icons
    lucide.createIcons();
</script>

<style>
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>
@endpush
