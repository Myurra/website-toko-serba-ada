@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Detail Pesanan #{{ $order->order_number }}</h1>

    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gray-50 px-6 py-4 border-b">
            <div class="flex justify-between items-center">
                <div>
                    <span class="font-semibold">Status: </span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium 
                        @if($order->status == 'completed') bg-green-100 text-green-800
                        @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                        @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-blue-600">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </p>
                    <p class="text-sm text-gray-500">
                        {{ $order->created_at->format('d M Y H:i') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <!-- Order Items -->
            <h3 class="text-lg font-semibold mb-4">Items Pesanan</h3>
            <div class="space-y-4 mb-6">
                @foreach($order->items as $item)
                    <div class="flex items-center p-4 border rounded-lg">
                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                             alt="{{ $item->product->name }}" 
                             class="w-20 h-20 object-cover rounded">
                        <div class="ml-4 flex-1">
                            <h4 class="font-semibold">{{ $item->product->name }}</h4>
                            <p class="text-gray-600 text-sm">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Shipping Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-lg font-semibold mb-2">Informasi Pengiriman</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="mb-2"><strong>Alamat:</strong> {{ $order->shipping_address }}</p>
                        <p><strong>Telepon:</strong> {{ $order->phone }}</p>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold mb-2">Informasi Pembayaran</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        @if($order->payment)
                            <p class="mb-2"><strong>Metode:</strong> {{ strtoupper($order->payment->payment_method) }}</p>
                            <p class="mb-2"><strong>Status:</strong> 
                                <span class="px-2 py-1 rounded text-sm 
                                    @if($order->payment->status == 'paid') bg-green-100 text-green-800
                                    @elseif($order->payment->status == 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($order->payment->status) }}
                                </span>
                            </p>
                            @if($order->payment->payment_proof)
                                <p class="mb-2"><strong>Bukti Pembayaran:</strong> Terupload</p>
                            @endif
                        @else
                            <p class="text-yellow-600">Menunggu pembayaran</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between items-center">
                <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-800">
                    ← Kembali ke Riwayat
                </a>
                
                @if($order->status == 'pending' && (!$order->payment || $order->payment->status == 'pending'))
                    <a href="{{ route('payment.show', $order->id) }}" 
                       class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                        Bayar Sekarang
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection