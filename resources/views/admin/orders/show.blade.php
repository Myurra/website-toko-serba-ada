@extends('layouts.app')

@section('title', 'Admin - Detail Pesanan #' . $order->order_number)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Detail Pesanan #{{ $order->order_number }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            ← Kembali ke Daftar Order
        </a>
    </div>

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
                    <p class="text-sm text-gray-600 mt-1">
                        <strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->email }})
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-blue-600">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </p>
                    <p class="text-sm text-gray-500">
                        Dipesan: {{ $order->created_at->format('d M Y H:i') }}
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
                        @if($item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                             alt="{{ $item->product->name }}" 
                             class="w-20 h-20 object-cover rounded">
                        @else
                        <div class="w-20 h-20 bg-gray-200 rounded flex items-center justify-center">
                            <span class="text-gray-500 text-xs">No Image</span>
                        </div>
                        @endif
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
                                <p class="mb-2">
                                    <strong>Bukti Pembayaran:</strong> 
                                    <a href="{{ asset('storage/' . $order->payment->payment_proof) }}" target="_blank" class="text-blue-600 hover:underline">
                                        Lihat Bukti
                                    </a>
                                </p>
                            @endif
                        @else
                            <p class="text-yellow-600">Menunggu pembayaran</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Completion Information -->
            @if($order->status == 'completed' && $order->completed_at)
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-semibold text-green-800 mb-2">Informasi Penyelesaian Order</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Diselesaikan Pada</p>
                        <p class="font-semibold">{{ $order->completed_at->format('d M Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Diselesaikan Oleh</p>
                        <p class="font-semibold">{{ $order->completer->name ?? 'Sistem' }}</p>
                    </div>
                    @if($order->completion_notes)
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-600">Catatan Penyelesaian</p>
                        <p class="font-semibold">{{ $order->completion_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Admin Action Buttons -->
            @if($order->status == 'processing')
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-semibold text-blue-800 mb-3">Tindakan Admin</h3>
                
                <form action="{{ route('admin.orders.complete', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="completion_notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Catatan Penyelesaian (Opsional)
                        </label>
                        <textarea name="completion_notes" id="completion_notes" rows="3" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan catatan tambahan tentang penyelesaian order..."></textarea>
                        @error('completion_notes')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" 
                        class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition duration-200">
                        <i class="fas fa-check mr-2"></i>Konfirmasi Order Selesai
                    </button>
                </form>
            </div>
            @endif

            <!-- Admin Controls -->
            <div class="flex justify-between items-center pt-4 border-t">
                <div class="flex space-x-4">
                    @if($order->status == 'pending')
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="processing">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Proses Order
                        </button>
                    </form>
                    @endif

                    @if(in_array($order->status, ['pending', 'processing']))
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" 
                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
                            onclick="return confirm('Yakin ingin membatalkan pesanan? Stock akan dikembalikan.')">
                            Batalkan Order
                        </button>
                    </form>
                    @endif
                </div>

                <!-- Restock Button untuk order cancelled -->
                @if($order->status == 'cancelled')
                <form action="{{ route('admin.orders.restock', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" 
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                        onclick="return confirm('Yakin ingin mengembalikan stock produk?')">
                        Kembalikan Stock
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection