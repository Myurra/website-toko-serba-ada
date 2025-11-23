@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Keranjang Belanja</h1>
        <p class="text-gray-600">Review dan kelola produk dalam keranjang belanja Anda</p>
    </div>

    @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <!-- Cart Header -->
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-semibold text-gray-900">Item Belanja ({{ $cartItems->count() }})</h2>
                            <span class="text-sm text-gray-600">Total: {{ $cartItems->sum('quantity') }} item</span>
                        </div>
                    </div>

                    <!-- Cart Items List -->
                    <div class="divide-y divide-gray-200">
                        @foreach($cartItems as $item)
                        <div class="p-6 hover:bg-gray-50 transition duration-200">
                            <div class="flex items-start space-x-4">
                                <!-- Product Image -->
                                <div class="flex-shrink-0">
                                    <img src="{{ asset('storage/' . $item->product->image) }}" 
                                         alt="{{ $item->product->name }}" 
                                         class="w-20 h-20 object-cover rounded-xl shadow-sm">
                                </div>

                                <!-- Product Info -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $item->product->name }}</h3>
                                    <p class="text-gray-600 text-sm mb-2">{{ $item->product->category->name ?? 'Uncategorized' }}</p>
                                    <p class="text-xl font-bold text-blue-600">
                                        Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                    </p>
                                    @if($item->quantity > $item->product->stock)
                                    <div class="mt-2 flex items-center text-red-600 text-sm">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        Stok tersedia: {{ $item->product->stock }}
                                    </div>
                                    @endif
                                </div>

                                <!-- Quantity Controls -->
                                <div class="flex flex-col items-end space-y-3">
                                    <!-- Quantity Update Form -->
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center space-x-3">
                                        @csrf
                                        @method('PUT')
                                        <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                                            <button type="button" 
                                                    onclick="decreaseQuantity({{ $item->id }})" 
                                                    class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition duration-200">
                                                <i class="fas fa-minus text-sm"></i>
                                            </button>
                                            <input type="number" 
                                                   name="quantity" 
                                                   id="quantity-{{ $item->id }}"
                                                   value="{{ $item->quantity }}" 
                                                   min="1" 
                                                   max="{{ $item->product->stock }}"
                                                   class="w-16 text-center border-0 focus:ring-0 focus:outline-none bg-transparent">
                                            <button type="button" 
                                                    onclick="increaseQuantity({{ $item->id }}, {{ $item->product->stock }})" 
                                                    class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition duration-200">
                                                <i class="fas fa-plus text-sm"></i>
                                            </button>
                                        </div>
                                        <button type="submit" 
                                                class="bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700 transition duration-200 text-sm font-medium">
                                            <i class="fas fa-sync-alt mr-1"></i>
                                            Update
                                        </button>
                                    </form>

                                    <!-- Remove Form -->
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="flex items-center">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800 transition duration-200 flex items-center text-sm font-medium">
                                            <i class="fas fa-trash mr-2"></i>
                                            Hapus
                                        </button>
                                    </form>

                                    <!-- Item Total -->
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600">Subtotal</p>
                                        <p class="text-lg font-bold text-gray-900">
                                            Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Continue Shopping -->
                <div class="mt-6">
                    <a href="{{ route('products.index') }}" 
                       class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Lanjutkan Belanja
                    </a>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Ringkasan Pesanan</h3>

                    <!-- Order Details -->
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Biaya Pengiriman</span>
                            <span class="font-medium text-green-600">Gratis</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-600">
                            <span>Estimasi Pengiriman</span>
                            <span>2-3 hari kerja</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="border-t border-gray-200 pt-4 mb-6">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-900">Total</span>
                            <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    <a href="{{ route('checkout.form') }}" 
                       class="block w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-4 px-6 rounded-xl hover:shadow-lg transition duration-200 font-semibold text-lg text-center mb-4">
                        <i class="fas fa-shopping-bag mr-3"></i>
                        Lanjutkan Checkout
                    </a>

                    <!-- Security Info -->
                    <div class="text-center">
                        <div class="flex items-center justify-center text-sm text-gray-600 mb-2">
                            <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                            Transaksi 100% Aman dan Terjamin
                        </div>
                        <p class="text-xs text-gray-500">Data Anda terlindungi dengan enkripsi SSL</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-shopping-cart text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-900 mb-4">Keranjang Belanja Kosong</h3>
            <p class="text-gray-600 mb-8 max-w-md mx-auto">
                Belum ada produk yang ditambahkan ke keranjang belanja Anda. Mulai jelajahi produk kami dan temukan kebutuhan terbaik.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('products.index') }}" 
                   class="bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 transition duration-200 font-semibold">
                    <i class="fas fa-store mr-2"></i>
                    Mulai Belanja
                </a>
                <a href="{{ route('home') }}" 
                   class="border border-gray-300 text-gray-700 px-8 py-3 rounded-xl hover:bg-gray-50 transition duration-200 font-semibold">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    @endif
</div>

<script>
// Quantity control functions
function increaseQuantity(itemId, maxStock) {
    const quantityInput = document.getElementById('quantity-' + itemId);
    if (parseInt(quantityInput.value) < maxStock) {
        quantityInput.value = parseInt(quantityInput.value) + 1;
    }
}

function decreaseQuantity(itemId) {
    const quantityInput = document.getElementById('quantity-' + itemId);
    if (parseInt(quantityInput.value) > 1) {
        quantityInput.value = parseInt(quantityInput.value) - 1;
    }
}

// Input validation
document.addEventListener('DOMContentLoaded', function() {
    const quantityInputs = document.querySelectorAll('input[type="number"]');
    quantityInputs.forEach(input => {
        input.addEventListener('input', function() {
            const max = parseInt(this.getAttribute('max'));
            const min = parseInt(this.getAttribute('min'));
            let value = parseInt(this.value);
            
            if (isNaN(value) || value < min) {
                this.value = min;
            } else if (value > max) {
                this.value = max;
            }
        });
    });
});
</script>

<style>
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