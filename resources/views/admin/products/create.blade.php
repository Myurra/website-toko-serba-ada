<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        
        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        .form-input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
        }
        
        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            border: 2px dashed #d1d5db;
            border-radius: 0.5rem;
            background-color: #f9fafb;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-upload-label:hover {
            border-color: #3b82f6;
            background-color: #f0f9ff;
        }
        
        .file-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        /* Warna tema dari form edit */
        .header-bg {
            background: linear-gradient(135deg, #0C2B4E 0%, #1A3D64 100%);
        }
        
        .section-header {
            background: linear-gradient(to right, #f8fafc, #f1f5f9);
            border-bottom: 1px solid #e5e7eb;
        }
        
        .icon-bg {
            background-color: #3b82f6;
        }
        
        .btn-primary {
            background: linear-gradient(to right, #3b82f6, #2563eb);
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, #2563eb, #1d4ed8);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        
        .info-panel {
            background-color: #dbeafe;
            border: 1px solid #bfdbfe;
        }
        
        .info-panel-icon {
            color: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="header-bg text-white py-6 px-4">
            <div class="container mx-auto">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold">Tambah Produk Baru</h1>
                        <p class="text-blue-100 mt-1">Lengkapi informasi produk di bawah ini</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.products.index') }}" class="flex items-center text-white hover:text-blue-200 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali ke Daftar Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="container mx-auto px-4 py-8 max-w-4xl">
            <div class="bg-white rounded-xl card-shadow overflow-hidden">
                <!-- Form Header -->
                <div class="section-header px-6 py-4">
                    <div class="flex items-center">
                        <div class="p-2 rounded-lg icon-bg text-white mr-3">
                            <i class="fas fa-cube text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">Informasi Produk</h2>
                            <p class="text-sm text-gray-600">Masukkan detail produk yang akan ditambahkan</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama Produk -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                <span class="flex items-center">
                                    <i class="fas fa-tag icon-bg text-white p-1 rounded mr-2 text-xs"></i>
                                    Nama Produk
                                </span>
                            </label>
                            <div class="relative">
                                <input type="text" name="name" required 
                                       class="w-full p-3 border border-gray-300 rounded-lg form-input focus:border-blue-500 transition-colors"
                                       placeholder="Masukkan nama produk">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <i class="fas fa-asterisk text-red-500 text-xs"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Kategori -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                <span class="flex items-center">
                                    <i class="fas fa-layer-group icon-bg text-white p-1 rounded mr-2 text-xs"></i>
                                    Kategori
                                </span>
                            </label>
                            <div class="relative">
                                <select name="category_id" required 
                                        class="w-full p-3 border border-gray-300 rounded-lg form-input focus:border-blue-500 appearance-none transition-colors">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                <span class="flex items-center">
                                    <i class="fas fa-align-left icon-bg text-white p-1 rounded mr-2 text-xs"></i>
                                    Deskripsi Produk
                                </span>
                            </label>
                            <textarea name="description" required rows="4"
                                      class="w-full p-3 border border-gray-300 rounded-lg form-input focus:border-blue-500 transition-colors"
                                      placeholder="Jelaskan detail produk..."></textarea>
                        </div>

                        <!-- Harga -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                <span class="flex items-center">
                                    <i class="fas fa-money-bill-wave icon-bg text-white p-1 rounded mr-2 text-xs"></i>
                                    Harga
                                </span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500">Rp</span>
                                </div>
                                <input type="number" name="price" required min="0" step="0.01"
                                       class="w-full pl-10 p-3 border border-gray-300 rounded-lg form-input focus:border-blue-500 transition-colors"
                                       placeholder="0.00">
                            </div>
                        </div>

                        <!-- Stok -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                <span class="flex items-center">
                                    <i class="fas fa-boxes icon-bg text-white p-1 rounded mr-2 text-xs"></i>
                                    Stok
                                </span>
                            </label>
                            <input type="number" name="stock" required min="0"
                                   class="w-full p-3 border border-gray-300 rounded-lg form-input focus:border-blue-500 transition-colors"
                                   placeholder="Jumlah stok">
                        </div>

                        <!-- Upload Gambar -->
                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                <span class="flex items-center">
                                    <i class="fas fa-image icon-bg text-white p-1 rounded mr-2 text-xs"></i>
                                    Gambar Produk
                                </span>
                            </label>
                            <div class="file-upload">
                                <label class="file-upload-label" id="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt text-3xl icon-bg text-white p-2 rounded-full mb-2"></i>
                                    <span class="text-sm font-medium text-gray-700">Klik untuk mengunggah gambar</span>
                                    <span class="text-xs text-gray-500 mt-1">PNG, JPG, JPEG (Maks. 5MB)</span>
                                </label>
                                <input type="file" name="image" required accept="image/*" class="file-input" id="file-input">
                            </div>
                            <div id="file-name" class="text-sm text-gray-600 mt-2 hidden">
                                <i class="fas fa-check text-green-500 mr-1"></i>
                                <span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 pt-6 border-t border-gray-200 flex flex-col sm:flex-row justify-between space-y-4 sm:space-y-0">
                        <div class="text-sm text-gray-500 flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            Pastikan semua informasi sudah benar sebelum menyimpan
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.products.index') }}" 
                               class="flex items-center justify-center px-5 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit" 
                                    class="flex items-center justify-center px-5 py-3 btn-primary text-white rounded-lg transition-colors shadow-sm">
                                <i class="fas fa-save mr-2"></i>
                                Simpan Produk
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Info Panel -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="info-panel p-4 rounded-lg card-shadow border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-2 rounded-lg icon-bg text-white mr-3">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Tips Nama Produk</h3>
                            <p class="text-sm text-gray-600">Gunakan nama yang deskriptif dan mudah diingat</p>
                        </div>
                    </div>
                </div>
                
                <div class="info-panel p-4 rounded-lg card-shadow border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-2 rounded-lg icon-bg text-white mr-3">
                            <i class="fas fa-camera"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Gambar Berkualitas</h3>
                            <p class="text-sm text-gray-600">Gunakan gambar dengan resolusi tinggi dan pencahayaan baik</p>
                        </div>
                    </div>
                </div>
                
                <div class="info-panel p-4 rounded-lg card-shadow border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-2 rounded-lg icon-bg text-white mr-3">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Kategori Tepat</h3>
                            <p class="text-sm text-gray-600">Pilih kategori yang paling relevan dengan produk</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // File upload preview
        document.getElementById('file-input').addEventListener('change', function(e) {
            const fileName = document.getElementById('file-name');
            const fileLabel = document.getElementById('file-upload-label');
            
            if (this.files && this.files[0]) {
                fileName.querySelector('span').textContent = this.files[0].name;
                fileName.classList.remove('hidden');
                
                // Change upload area appearance
                fileLabel.innerHTML = `
                    <i class="fas fa-file-image text-2xl text-green-500 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">Gambar dipilih</span>
                    <span class="text-xs text-gray-500 mt-1">Klik untuk mengganti gambar</span>
                `;
                fileLabel.style.borderColor = '#10b981';
                fileLabel.style.backgroundColor = '#f0fdf4';
            }
        });
    </script>
</body>
</html>