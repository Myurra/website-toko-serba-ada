@extends('layouts.app')

@section('title', 'Edit Kategori - Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.categories.index') }}" 
           class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium mb-4 transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Kategori
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Kategori</h1>
        <p class="text-gray-600">Perbarui informasi kategori "{{ $category->name }}"</p>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Form Header -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-edit text-blue-600 mr-3"></i>
                Form Edit Kategori
            </h2>
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Name Field -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-tag text-blue-500 mr-2"></i>
                        Nama Kategori *
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $category->name) }}"
                               required 
                               class="w-full p-4 pl-11 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                               placeholder="Contoh: Elektronik, Pakaian, Makanan">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-font text-gray-400"></i>
                        </div>
                    </div>
                    @error('name')
                        <div class="flex items-center mt-2 text-red-500 text-sm">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Description Field -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-align-left text-blue-500 mr-2"></i>
                        Deskripsi Kategori
                    </label>
                    <div class="relative">
                        <textarea name="description" 
                                  rows="4"
                                  class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-none"
                                  placeholder="Masukkan deskripsi kategori (opsional)">{{ old('description', $category->description) }}</textarea>
                    </div>
                    @error('description')
                        <div class="flex items-center mt-2 text-red-500 text-sm">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Category Info Summary -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                    <h3 class="font-semibold text-blue-800 mb-3 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Informasi Kategori Saat Ini
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-700">
                        <div class="flex items-center">
                            <i class="fas fa-link mr-2 text-blue-500"></i>
                            <span>Slug: <code class="bg-blue-100 px-2 py-1 rounded text-blue-800 font-mono">{{ $category->slug }}</code></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-cube mr-2 text-blue-500"></i>
                            <span>Jumlah Produk: <strong>{{ $category->products_count ?? $category->products()->count() }}</strong></span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2 text-blue-500"></i>
                            <span>Dibuat: {{ $category->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-2 text-blue-500"></i>
                            <span>Diupdate: {{ $category->updated_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Slug Update Warning -->
                @if(old('name') && old('name') !== $category->name)
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-500 mr-3 text-lg"></i>
                        <div>
                            <p class="font-semibold text-yellow-800">Perubahan Slug</p>
                            <p class="text-yellow-700 text-sm mt-1">
                                Mengubah nama kategori akan mengubah slug secara otomatis. 
                                Pastikan ini tidak mempengaruhi URL yang sudah ada.
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6 mt-6 border-t border-gray-200">
                <a href="{{ route('admin.categories.index') }}" 
                   class="flex-1 bg-gray-500 text-white text-center py-4 px-6 rounded-xl hover:bg-gray-600 transition duration-200 font-semibold flex items-center justify-center order-2 sm:order-1">
                    <i class="fas fa-times mr-3"></i>
                    Batal
                </a>
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 px-6 rounded-xl hover:shadow-lg transition duration-200 font-semibold text-lg flex items-center justify-center order-1 sm:order-2">
                    <i class="fas fa-save mr-3"></i>
                    Update Kategori
                </button>
            </div>
        </form>
    </div>

    <!-- Danger Zone -->
    <div class="mt-8 bg-red-50 border border-red-200 rounded-2xl p-6">
        <h3 class="font-semibold text-red-800 mb-3 flex items-center">
            <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i>
            Zona Berbahaya
        </h3>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex-1">
                <p class="text-red-700 text-sm mb-2">
                    <strong>Hapus Kategori</strong> - Tindakan ini tidak dapat dibatalkan
                </p>
                <p class="text-red-600 text-xs">
                    Semua produk dalam kategori ini akan menjadi tidak terkategori
                </p>
            </div>
            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" 
                  onsubmit="return confirmDelete()" class="flex-shrink-0">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition duration-200 font-semibold text-sm flex items-center">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus Kategori
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete() {
    const productCount = {{ $category->products_count ?? $category->products()->count() }};
    let message = 'Apakah Anda yakin ingin menghapus kategori "{{ $category->name }}"?';
    
    if (productCount > 0) {
        message += `\n\nPERINGATAN: Kategori ini memiliki ${productCount} produk. ` +
                  'Semua produk akan menjadi tidak terkategori setelah penghapusan.';
    }
    
    message += '\n\nTindakan ini tidak dapat dibatalkan.';
    
    return confirm(message);
}

// Real-time slug update preview
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const currentSlug = '{{ $category->slug }}';
    
    if (nameInput) {
        // Create slug preview element
        const slugPreview = document.createElement('div');
        slugPreview.className = 'text-sm text-gray-500 mt-2';
        slugPreview.innerHTML = `
            <i class="fas fa-link mr-1"></i> 
            Slug saat ini: <code class="bg-gray-100 px-2 py-1 rounded text-gray-700 font-mono">${currentSlug}</code>
            <br>
            <span class="text-blue-600" id="slug-preview-text">Slug baru akan muncul di sini saat Anda mengubah nama</span>
        `;
        
        nameInput.parentNode.appendChild(slugPreview);
        
        nameInput.addEventListener('input', function() {
            const newName = this.value.trim();
            const slugPreviewText = document.getElementById('slug-preview-text');
            
            if (newName && newName !== '{{ $category->name }}') {
                const newSlug = newName
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
                
                slugPreviewText.innerHTML = `Slug baru: <code class="bg-blue-100 px-2 py-1 rounded text-blue-800 font-mono">${newSlug}</code>`;
            } else {
                slugPreviewText.textContent = 'Slug baru akan muncul di sini saat Anda mengubah nama';
            }
        });
        
        // Trigger initial update if name is different from original
        if (nameInput.value !== '{{ $category->name }}') {
            nameInput.dispatchEvent(new Event('input'));
        }
    }

    // Form validation enhancement
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const nameInput = this.querySelector('input[name="name"]');
            if (nameInput && !nameInput.value.trim()) {
                e.preventDefault();
                nameInput.focus();
                
                // Add visual feedback
                nameInput.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                setTimeout(() => {
                    nameInput.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                }, 2000);
            }
        });
    }
});
</script>

<style>
/* Custom styling for better UX */
input:focus, textarea:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Smooth transitions */
* {
    transition: all 0.2s ease-in-out;
}

/* Code styling */
code {
    font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
    font-size: 0.875em;
}

/* Custom placeholder styling */
::placeholder {
    color: #9ca3af;
}

/* Focus states */
input:focus::placeholder,
textarea:focus::placeholder {
    color: #d1d5db;
}
</style>
@endsection