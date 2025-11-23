@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm">
            <li>
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 transition duration-200">
                    <i class="fas fa-home mr-1"></i>
                    Beranda
                </a>
            </li>
            <li class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800 transition duration-200">
                    Produk
                </a>
            </li>
            <li class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                <span class="text-gray-600">{{ $product->category->name ?? 'Uncategorized' }}</span>
            </li>
            <li class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                <span class="text-gray-900 font-medium truncate max-w-xs">{{ $product->name }}</span>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <!-- Product Image -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="relative">
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-96 object-cover rounded-xl shadow-sm">
                <!-- Stock Badge -->
                @if($product->stock <= 0)
                    <div class="absolute top-4 left-4 bg-red-500 text-white px-4 py-2 rounded-full font-semibold text-sm">
                        <i class="fas fa-times-circle mr-1"></i>
                        Stok Habis
                    </div>
                @elseif($product->stock <= 5)
                    <div class="absolute top-4 left-4 bg-yellow-500 text-white px-4 py-2 rounded-full font-semibold text-sm">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Stok Terbatas
                    </div>
                @else
                    <div class="absolute top-4 left-4 bg-green-500 text-white px-4 py-2 rounded-full font-semibold text-sm">
                        <i class="fas fa-check-circle mr-1"></i>
                        Tersedia
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <!-- Category -->
            <div class="mb-4">
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $product->category->name ?? 'Uncategorized' }}
                </span>
            </div>

            <!-- Product Name -->
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>

            <!-- Description -->
            <div class="prose max-w-none mb-6">
                <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
            </div>

            <!-- Price & Stock -->
            <div class="flex items-center justify-between mb-6 p-4 bg-gray-50 rounded-xl">
                <div>
                    <span class="text-3xl font-bold text-blue-600">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                    <span class="ml-4 text-sm font-medium px-3 py-1 rounded-full 
                                {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : 
                                   ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        <i class="fas fa-box mr-1"></i>
                        @if($product->stock > 10)
                            Stok: {{ $product->stock }}
                        @elseif($product->stock > 0)
                            Stok terbatas: {{ $product->stock }}
                        @else
                            Stok habis
                        @endif
                    </span>
                </div>
            </div>

            <!-- Add to Cart Form -->
            @if($product->stock > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="space-y-4">
                @csrf
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-semibold text-gray-700">Jumlah:</label>
                    <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                        <button type="button" 
                                onclick="decreaseQuantity()" 
                                class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition duration-200">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" 
                               name="quantity" 
                               id="quantity" 
                               value="1" 
                               min="1" 
                               max="{{ $product->stock }}"
                               class="w-16 text-center border-0 focus:ring-0 focus:outline-none">
                        <button type="button" 
                                onclick="increaseQuantity()" 
                                class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition duration-200">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <span class="text-sm text-gray-500">Maks: {{ $product->stock }}</span>
                </div>
                <button type="submit"
                        class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-4 px-6 rounded-xl hover:shadow-lg transition duration-200 font-semibold text-lg flex items-center justify-center">
                    <i class="fas fa-cart-plus mr-3 text-lg"></i>
                    Tambah ke Keranjang
                </button>
            </form>
            @else
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-center">
                <i class="fas fa-times-circle text-red-500 text-xl mr-3"></i>
                <div>
                    <p class="text-red-800 font-semibold">Stok habis</p>
                    <p class="text-red-600 text-sm">Produk ini sedang tidak tersedia</p>
                </div>
            </div>
            @endif

            <!-- Product Features -->
            <div class="grid grid-cols-2 gap-4 mt-6 text-sm">
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-shipping-fast text-blue-500 mr-3"></i>
                    <span>Gratis Ongkir</span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-shield-alt text-blue-500 mr-3"></i>
                    <span>Garansi 30 Hari</span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-undo-alt text-blue-500 mr-3"></i>
                    <span>Pengembalian Mudah</span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-headset text-blue-500 mr-3"></i>
                    <span>Bantuan 24/7</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Details Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-12">
        <div class="border-b border-gray-200">
            <div class="px-6 py-4">
                <h2 class="text-xl font-semibold text-gray-900">Detail Produk</h2>
            </div>
        </div>
        <div class="p-6">
            <div class="prose max-w-none">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Lengkap</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    {{ $product->description }}
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div class="space-y-2">
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Kategori</span>
                            <span class="font-medium">{{ $product->category->name ?? 'Uncategorized' }}</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Berat</span>
                            <span class="font-medium">500 gram</span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Merek</span>
                            <span class="font-medium">Toserba Brand</span>
                        </div>
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="text-gray-600">Garansi</span>
                            <span class="font-medium">30 Hari</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mb-12">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Produk Terkait</h2>
            <a href="{{ route('products.index') }}" 
               class="text-blue-600 hover:text-blue-800 font-semibold flex items-center transition duration-200">
                Lihat Semua
                <i class="fas fa-arrow-right ml-2 text-sm"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $relatedProduct)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                <div class="relative">
                    <img src="{{ asset('storage/' . $relatedProduct->image) }}"
                         alt="{{ $relatedProduct->name }}"
                         class="w-full h-48 object-cover">
                    @if($relatedProduct->stock <= 0)
                        <div class="absolute top-3 right-3 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-bold">
                            Stok Habis
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ $relatedProduct->name }}</h3>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-lg font-bold text-blue-600">
                            Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-gray-500">
                            Stok: {{ $relatedProduct->stock }}
                        </span>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('products.show', $relatedProduct->slug) }}"
                           class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-xl text-center hover:bg-blue-700 transition duration-200 font-medium text-sm">
                            <i class="fas fa-eye mr-1"></i>
                            Detail
                        </a>
                        @if($relatedProduct->stock > 0)
                        <form action="{{ route('cart.add', $relatedProduct->id) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit"
                                    class="w-full bg-green-600 text-white py-2 px-4 rounded-xl hover:bg-green-700 transition duration-200 font-medium text-sm">
                                <i class="fas fa-cart-plus mr-1"></i>
                                Beli
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
// Quantity functions
function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const maxStock = {{ $product->stock }};
    if (parseInt(quantityInput.value) < maxStock) {
        quantityInput.value = parseInt(quantityInput.value) + 1;
    }
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    if (parseInt(quantityInput.value) > 1) {
        quantityInput.value = parseInt(quantityInput.value) - 1;
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Quantity input validation
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        quantityInput.addEventListener('input', function() {
            const maxStock = {{ $product->stock }};
            let value = parseInt(this.value);
            
            if (isNaN(value) || value < 1) {
                this.value = 1;
            } else if (value > maxStock) {
                this.value = maxStock;
            }
        });
    }

    // Add hover effects to cards
    const cards = document.querySelectorAll('.card-hover');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
});
</script>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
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
</style>
@endsection