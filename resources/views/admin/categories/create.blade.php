@extends('layouts.app')

@section('title', 'Tambah Kategori - Admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.categories.index') }}" 
           class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium mb-4 transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Kategori
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Tambah Kategori Baru</h1>
        <p class="text-gray-600">Buat kategori baru untuk mengorganisir produk Anda</p>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Form Header -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-plus-circle text-blue-600 mr-3"></i>
                Form Tambah Kategori
            </h2>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="p-6">
            @csrf
            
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
                               value="{{ old('name') }}"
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
                    <p class="text-sm text-gray-500 mt-2">
                        Nama kategori akan digunakan untuk mengelompokkan produk
                    </p>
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
                                  placeholder="Masukkan deskripsi kategori (opsional)">{{ old('description') }}</textarea>
                    </div>
                    @error('description')
                        <div class="flex items-center mt-2 text-red-500 text-sm">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </div>
                    @enderror
                    <p class="text-sm text-gray-500 mt-2">
                        Deskripsi membantu memahami tujuan dan cakupan kategori
                    </p>
                </div>

                <!-- Auto-generated Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                    <h3 class="font-semibold text-blue-800 mb-2 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Informasi Otomatis
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-blue-700">
                        <div class="flex items-center">
                            <i class="fas fa-link mr-2 text-blue-500"></i>
                            <span>Slug akan dibuat otomatis dari nama kategori</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2 text-blue-500"></i>
                            <span>Tanggal dibuat: {{ now()->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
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
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>

    <!-- Tips Section -->
    <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-2xl p-6">
        <h3 class="font-semibold text-yellow-800 mb-3 flex items-center">
            <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
            Tips untuk Kategori yang Baik
        </h3>
        <ul class="text-sm text-yellow-700 space-y-2 list-disc list-inside">
            <li>Gunakan nama yang jelas dan mudah dipahami</li>
            <li>Hindari nama yang terlalu panjang atau kompleks</li>
            <li>Pastikan kategori tidak tumpang tindih dengan yang lain</li>
            <li>Gunakan deskripsi untuk memberikan konteks tambahan</li>
        </ul>
    </div>
</div>

<script>
// Real-time slug generation preview (optional enhancement)
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const slugPreview = document.createElement('div');
    slugPreview.className = 'text-sm text-gray-500 mt-2';
    slugPreview.innerHTML = '<i class="fas fa-link mr-1"></i> Slug akan menjadi: <span class="font-mono text-blue-600" id="slug-preview"></span>';
    
    if (nameInput) {
        nameInput.parentNode.appendChild(slugPreview);
        
        nameInput.addEventListener('input', function() {
            const slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9 -]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            
            document.getElementById('slug-preview').textContent = slug || '-';
        });
        
        // Trigger initial update
        nameInput.dispatchEvent(new Event('input'));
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
                nameInput.classList.add('border-red-500');
                setTimeout(() => {
                    nameInput.classList.remove('border-red-500');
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