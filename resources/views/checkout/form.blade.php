@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Form Checkout -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-6">Informasi Pengiriman</h2>
            
            <form action="{{ route('orders.checkout') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Pengiriman *
                        </label>
                        <textarea name="shipping_address" required 
                                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                rows="4" 
                                placeholder="Masukkan alamat lengkap pengiriman"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Telepon *
                        </label>
                        <input type="text" name="phone" required 
                            class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Contoh: 081234567890">
                    </div>
                    
                    <div class="flex space-x-4">
                        <a href="{{ route('cart.index') }}" 
                           class="flex-1 bg-gray-500 text-white py-3 px-4 rounded-lg hover:bg-gray-600 font-medium text-center">
                            Kembali
                        </a>
                        <button type="submit" 
                                class="flex-1 bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 font-medium">
                            Konfirmasi Order
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-xl font-semibold mb-6">Ringkasan Order</h2>
            
            <div class="space-y-4">
                @foreach($cartItems as $item)
                <div class="flex items-center border-b pb-4">
                    <img src="{{ asset('storage/' . $item->product->image) }}" 
                         alt="{{ $item->product->name }}" 
                         class="w-16 h-16 object-cover rounded">
                    <div class="ml-4 flex-1">
                        <h3 class="font-semibold">{{ $item->product->name }}</h3>
                        <p class="text-gray-600 text-sm">
                            {{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">
                            Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="border-t mt-4 pt-4">
                <div class="flex justify-between items-center text-lg font-bold">
                    <span>Total:</span>
                    <span class="text-blue-600">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection