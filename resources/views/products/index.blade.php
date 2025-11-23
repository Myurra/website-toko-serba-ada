@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Katalog Produk</h1>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto">
            Temukan berbagai kebutuhan sehari-hari dengan kualitas terbaik dan harga terjangkau
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Filter -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">Filter Produk</h3>
                    @if(request('search') || request('category') != 'all')
                    <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Reset
                    </a>
                    @endif
                </div>
                
                <!-- Search Form -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Cari Produk</label>
                    <form action="{{ route('products.index') }}" method="GET" id="filterForm">
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}" 
                                   placeholder="Ketik nama produk..."
                                   class="w-full p-3 pl-10 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Category Filter -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Kategori</label>
                    <form action="{{ route('products.index') }}" method="GET" id="categoryForm">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        <select name="category" onchange="document.getElementById('categoryForm').submit()" 
                                class="w-full p-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                            <option value="all" {{ request('category') == 'all' || !request('category') ? 'selected' : '' }}>
                                Semua Kategori
                            </option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <!-- Quick Stats -->
                <div class="bg-gray-50 rounded-xl p-4">
                    <h4 class="font-semibold text-gray-900 mb-3">Info Produk</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Produk</span>
                            <span class="font-semibold text-blue-600">{{ $products->total() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tersedia</span>
                            <span class="font-semibold text-green-600">{{ $products->total() - $products->where('stock', 0)->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Habis</span>
                            <span class="font-semibold text-red-600">{{ $products->where('stock', 0)->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="lg:col-span-3">
            <!-- Filter Info & Results -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="flex-1">
                        <h2 class="text-lg font-semibold text-gray-900 mb-2">
                            Hasil Pencarian
                            <span class="text-blue-600">({{ $products->count() }})</span>
                        </h2>
                        
                        @if(request('search') || (request('category') && request('category') != 'all'))
                        <div class="flex flex-wrap gap-2">
                            @if(request('search'))
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                <i class="fas fa-search mr-2 text-xs"></i>
                                "{{ request('search') }}"
                                <button onclick="removeSearch()" class="ml-2 hover:text-blue-900">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </span>
                            @endif
                            @if(request('category') && request('category') != 'all')
                            @php
                                $selectedCategory = $categories->where('id', request('category'))->first();
                            @endphp
                            @if($selectedCategory)
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium flex items-center">
                                <i class="fas fa-tag mr-2 text-xs"></i>
                                {{ $selectedCategory->name }}
                                <button onclick="removeCategory()" class="ml-2 hover:text-green-900">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </span>
                            @endif
                            @endif
                        </div>
                        @else
                        <p class="text-gray-600 text-sm">Menampilkan semua produk terbaik kami</p>
                        @endif
                    </div>
                    
                    <!-- Sort Options (Optional) -->
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">Urutkan:</span>
                        <select class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option>Terbaru</option>
                            <option>Harga Terendah</option>
                            <option>Harga Tertinggi</option>
                            <option>Nama A-Z</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                    <div class="relative">
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-48 object-cover">
                        <!-- Stock Badge -->
                        @if($product->stock <= 0)
                            <div class="absolute top-3 right-3 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                <i class="fas fa-times-circle mr-1"></i>
                                Habis
                            </div>
                        @elseif($product->stock <= 5)
                            <div class="absolute top-3 right-3 bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Terbatas
                            </div>
                        @else
                            <div class="absolute top-3 right-3 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                <i class="fas fa-check-circle mr-1"></i>
                                Tersedia
                            </div>
                        @endif
                        
                        <!-- Category Badge -->
                        <div class="absolute top-3 left-3">
                            <span class="bg-black bg-opacity-50 text-white px-2 py-1 rounded-full text-xs">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-3 leading-relaxed line-clamp-2">
                            {{ $product->description }}
                        </p>
                        
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xl font-bold text-blue-600">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-gray-500">
                                Stok: {{ $product->stock }}
                            </span>
                        </div>
                        
                        <!-- Action Buttons -->
                        @if($product->stock > 0)
                            <div class="flex space-x-2">
                                <a href="{{ route('products.show', $product->slug) }}" 
                                   class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-xl text-center hover:bg-blue-700 transition duration-200 font-medium text-sm flex items-center justify-center">
                                    <i class="fas fa-eye mr-2"></i>
                                    Detail
                                </a>
                                @auth
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" 
                                            class="w-full bg-green-600 text-white py-2 px-4 rounded-xl hover:bg-green-700 transition duration-200 font-medium text-sm flex items-center justify-center">
                                        <i class="fas fa-cart-plus mr-2"></i>
                                        Beli
                                    </button>
                                </form>
                                @else
                                <a href="{{ route('login') }}" 
                                   class="flex-1 bg-green-600 text-white py-2 px-4 rounded-xl text-center hover:bg-green-700 transition duration-200 font-medium text-sm flex items-center justify-center">
                                    <i class="fas fa-cart-plus mr-2"></i>
                                    Beli
                                </a>
                                @endauth
                            </div>
                        @else
                            <div class="w-full bg-gray-100 text-gray-500 py-3 px-4 rounded-xl text-center font-semibold cursor-not-allowed flex items-center justify-center">
                                <i class="fas fa-times-circle mr-2"></i>
                                Stok Habis
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @else
            <!-- No Products Found -->
            <div class="text-center py-12 bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-search text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Produk Tidak Ditemukan</h3>
                <p class="text-gray-600 mb-6 max-w-md mx-auto">
                    Maaf, kami tidak dapat menemukan produk yang sesuai dengan kriteria pencarian Anda.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('products.index') }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition duration-200 font-medium">
                        <i class="fas fa-redo mr-2"></i>
                        Tampilkan Semua Produk
                    </a>
                    <button onclick="clearAllFilters()" 
                            class="border border-gray-300 text-gray-700 px-6 py-3 rounded-xl hover:bg-gray-50 transition duration-200 font-medium">
                        <i class="fas fa-times mr-2"></i>
                        Hapus Semua Filter
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
// Auto submit search form dengan debounce
let searchTimeout;
document.querySelector('input[name="search"]').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('filterForm').submit();
    }, 800);
});

// Remove individual filters
function removeSearch() {
    const url = new URL(window.location.href);
    url.searchParams.delete('search');
    window.location.href = url.toString();
}

function removeCategory() {
    const url = new URL(window.location.href);
    url.searchParams.delete('category');
    window.location.href = url.toString();
}

function clearAllFilters() {
    window.location.href = "{{ route('products.index') }}";
}

// Add hover effects to cards
document.addEventListener('DOMContentLoaded', function() {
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

/* Custom pagination styles */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
}

.pagination li {
    display: inline-block;
}

.pagination li a,
.pagination li span {
    padding: 0.5rem 1rem;
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    color: #6b7280;
    text-decoration: none;
    transition: all 0.2s;
}

.pagination li a:hover {
    background-color: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.pagination li.active span {
    background-color: #3b82f6;
    color: white;
    border-color: #3b82f6;
}
</style>
@endsection