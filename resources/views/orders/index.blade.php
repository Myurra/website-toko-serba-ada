@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Riwayat Pesanan</h1>

    <!-- Status Tabs -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="border-b">
            <nav class="flex -mb-px">
                <a href="{{ route('orders.index', ['status' => 'all']) }}" 
                   class="flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm {{ $status == 'all' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Semua
                    <span class="ml-2 bg-gray-100 text-gray-900 py-0.5 px-2 rounded-full text-xs">
                        {{ $statusCounts['all'] }}
                    </span>
                </a>
                <a href="{{ route('orders.index', ['status' => 'pending']) }}" 
                   class="flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm {{ $status == 'pending' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Pending
                    <span class="ml-2 bg-yellow-100 text-yellow-800 py-0.5 px-2 rounded-full text-xs">
                        {{ $statusCounts['pending'] }}
                    </span>
                </a>
                <a href="{{ route('orders.index', ['status' => 'processing']) }}" 
                   class="flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm {{ $status == 'processing' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Processing
                    <span class="ml-2 bg-blue-100 text-blue-800 py-0.5 px-2 rounded-full text-xs">
                        {{ $statusCounts['processing'] }}
                    </span>
                </a>
                <a href="{{ route('orders.index', ['status' => 'completed']) }}" 
                   class="flex-1 py-4 px-6 text-center border-b-2 font-medium text-sm {{ $status == 'completed' ? 'border-green-500 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Completed
                    <span class="ml-2 bg-green-100 text-green-800 py-0.5 px-2 rounded-full text-xs">
                        {{ $statusCounts['completed'] }}
                    </span>
                </a>
            </nav>
        </div>
    </div>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="bg-gray-50 px-6 py-4 border-b">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="font-semibold">Order #{{ $order->order_number }}</span>
                                <span class="ml-4 text-sm text-gray-500">
                                    {{ $order->created_at->format('d M Y H:i') }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="px-3 py-1 rounded-full text-sm font-medium 
                                    @if($order->status == 'completed') bg-green-100 text-green-800
                                    @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800 @endif">
                                    @if($order->status == 'completed')
                                        Selesai
                                    @elseif($order->status == 'processing')
                                        Diproses
                                    @elseif($order->status == 'pending')
                                        Menunggu
                                    @else
                                        Dibatalkan
                                    @endif
                                </span>
                                <span class="text-lg font-bold">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        @foreach($order->items as $item)
                            <div class="flex items-center py-3 border-b last:border-b-0">
                                <img src="{{ asset('storage/' . $item->product->image) }}" 
                                     alt="{{ $item->product->name }}" 
                                     class="w-16 h-16 object-cover rounded">
                                <div class="ml-4 flex-1">
                                    <h3 class="font-semibold">{{ $item->product->name }}</h3>
                                    <p class="text-gray-600 text-sm">
                                        Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-4 flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                <p>Alamat: {{ $order->shipping_address }}</p>
                                <p>Telepon: {{ $order->phone }}</p>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('orders.show', $order->id) }}" 
                                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                    Lihat Detail
                                </a>
                                
                                @if($order->status == 'pending')
                                <form action="{{ route('orders.cancel', $order->id) }}" method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                    @csrf
                                    <button type="submit" 
                                            class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                        Batalkan
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12 bg-white rounded-lg shadow">
            <div class="max-w-md mx-auto">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">
                    @if($status == 'all')
                        Belum ada pesanan
                    @elseif($status == 'pending')
                        Tidak ada pesanan menunggu
                    @elseif($status == 'processing')
                        Tidak ada pesanan diproses
                    @elseif($status == 'completed')
                        Tidak ada pesanan selesai
                    @endif
                </h3>
                <p class="text-gray-500 mb-4">
                    @if($status == 'all')
                        Mulai belanja untuk membuat pesanan pertama Anda.
                    @else
                        Tidak ada pesanan dengan status ini.
                    @endif
                </p>
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    Mulai Belanja
                </a>
            </div>
        </div>
    @endif
</div>
@endsection