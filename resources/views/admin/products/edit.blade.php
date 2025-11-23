@extends('layouts.app')

@section('title', 'Edit Produk - Admin')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}" 
           class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium mb-4 transition duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali ke Daftar Produk
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Edit Produk</h1>
        <p class="text-gray-600">Perbarui informasi produk "{{ $product->name }}"</p>
    </div>

    <!-- Form Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Form Header -->
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-edit text-blue-600 mr-3"></i>
                Form Edit Produk
            </h2>
        </div>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <!-- Product Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-tag text-blue-500 mr-2"></i>
                            Nama Produk *
                        </label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $product->name) }}" 
                               required 
                               class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                               placeholder="Masukkan nama produk">
                        @error('name')
                            <div class="flex items-center mt-2 text-red-500 text-sm">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-folder text-blue-500 mr-2"></i>
                            Kategori *
                        </label>
                        <select name="category_id" 
                                required 
                                class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="flex items-center mt-2 text-red-500 text-sm">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Price & Stock -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-dollar-sign text-blue-500 mr-2"></i>
                                Harga *
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                <input type="number" 
                                       name="price" 
                                       value="{{ old('price', $product->price) }}" 
                                       required 
                                       min="0" 
                                       step="0.01"
                                       class="w-full p-4 pl-12 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       placeholder="0">
                            </div>
                            @error('price')
                                <div class="flex items-center mt-2 text-red-500 text-sm">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-boxes text-blue-500 mr-2"></i>
                                Stok *
                            </label>
                            <input type="number" 
                                   name="stock" 
                                   value="{{ old('stock', $product->stock) }}" 
                                   required 
                                   min="0"
                                   class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                   placeholder="0">
                            @error('stock')
                                <div class="flex items-center mt-2 text-red-500 text-sm">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-align-left text-blue-500 mr-2"></i>
                            Deskripsi Produk *
                        </label>
                        <textarea name="description" 
                                  required 
                                  rows="6"
                                  class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-none"
                                  placeholder="Masukkan deskripsi lengkap produk">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="flex items-center mt-2 text-red-500 text-sm">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Image Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-image text-blue-500 mr-2"></i>
                            Gambar Produk
                        </label>
                        
                        <!-- Current Image -->
                        @if($product->image)
                            <div class="mb-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                                <p class="text-sm font-medium text-gray-700 mb-3">Gambar Saat Ini:</p>
                                <div class="flex items-center space-x-4">
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-20 h-20 object-cover rounded-lg border-2 border-blue-200">
                                    <div class="text-sm text-gray-600">
                                        <p class="font-medium">{{ $product->name }}</p>
                                        <p class="text-gray-500">Gambar saat ini</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- File Upload -->
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition duration-200">
                            <input type="file" 
                                   name="image" 
                                   accept="image/*"
                                   class="hidden" 
                                   id="image-upload">
                            <label for="image-upload" class="cursor-pointer">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-3"></i>
                                <p class="text-sm text-gray-600 font-medium">Klik untuk upload gambar baru</p>
                                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF (Maks. 2MB)</p>
                                <p class="text-xs text-gray-400 mt-2">Biarkan kosong jika tidak ingin mengubah gambar</p>
                            </label>
                        </div>
                        <div id="file-name" class="text-sm text-green-600 mt-2 hidden"></div>
                        @error('image')
                            <div class="flex items-center mt-2 text-red-500 text-sm">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Product Info Summary -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-4">
                <h3 class="font-semibold text-blue-800 mb-3 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    Informasi Produk Saat Ini
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-blue-700">
                    <div class="flex items-center">
                        <i class="fas fa-calendar mr-2 text-blue-500"></i>
                        <span>Dibuat: {{ $product->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-2 text-blue-500"></i>
                        <span>Diupdate: {{ $product->updated_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-link mr-2 text-blue-500"></i>
                        <span>Slug: {{ $product->slug }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 pt-6 mt-6 border-t border-gray-200">
                <a href="{{ route('admin.products.index') }}" 
                   class="flex-1 bg-gray-500 text-white text-center py-4 px-6 rounded-xl hover:bg-gray-600 transition duration-200 font-semibold flex items-center justify-center order-2 sm:order-1">
                    <i class="fas fa-times mr-3"></i>
                    Batal
                </a>
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 px-6 rounded-xl hover:shadow-lg transition duration-200 font-semibold text-lg flex items-center justify-center order-1 sm:order-2">
                    <i class="fas fa-save mr-3"></i>
                    Update Produk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// File upload preview
document.getElementById('image-upload').addEventListener('change', function(e) {
    const fileName = document.getElementById('file-name');
    if (this.files.length > 0) {
        fileName.textContent = 'File terpilih: ' + this.files[0].name;
        fileName.classList.remove('hidden');
        
        // Show image preview
        const reader = new FileReader();
        reader.onload = function(e) {
            // Remove existing preview if any
            const existingPreview = document.getElementById('image-preview');
            if (existingPreview) {
                existingPreview.remove();
            }
            
            // Create new preview
            const preview = document.createElement('div');
            preview.id = 'image-preview';
            preview.className = 'mt-4 p-4 bg-green-50 rounded-xl border border-green-200';
            preview.innerHTML = `
                <p class="text-sm font-medium text-green-700 mb-2">Preview Gambar Baru:</p>
                <img src="${e.target.result}" 
                     alt="Preview" 
                     class="w-20 h-20 object-cover rounded-lg border-2 border-green-200">
            `;
            
            document.querySelector('input[name="image"]').parentNode.appendChild(preview);
        };
        reader.readAsDataURL(this.files[0]);
    } else {
        fileName.classList.add('hidden');
        const existingPreview = document.getElementById('image-preview');
        if (existingPreview) {
            existingPreview.remove();
        }
    }
});

// Form validation enhancement
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('input[required], textarea[required], select[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('border-red-500', 'ring-2', 'ring-red-200');
                    
                    // Remove error styling after 2 seconds
                    setTimeout(() => {
                        field.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
                    }, 2000);
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                // Focus on first invalid field
                const firstInvalid = this.querySelector('.border-red-500');
                if (firstInvalid) {
                    firstInvalid.focus();
                }
            }
        });
    }
});
</script>

<style>
/* Custom styling for better UX */
input:focus, textarea:focus, select:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Smooth transitions */
* {
    transition: all 0.2s ease-in-out;
}

/* Hide number input arrows */
input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type="number"] {
    -moz-appearance: textfield;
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