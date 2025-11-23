@extends('layouts.app')

@section('title', 'Pembayaran QRIS')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Pembayaran QRIS</h1>
        <p class="text-gray-600">Selesaikan pembayaran untuk pesanan Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Order Summary -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Ringkasan Pesanan</h2>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                    #{{ $order->order_number }}
                </span>
            </div>
            
            <!-- Order Items -->
            <div class="space-y-4 mb-6">
                @foreach($order->items as $item)
                    <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-xl">
                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                             alt="{{ $item->product->name }}" 
                             class="w-16 h-16 object-cover rounded-lg">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $item->product->name }}</h3>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Details -->
            <div class="space-y-3 text-sm border-t border-gray-200 pt-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Biaya Pengiriman</span>
                    <span class="text-green-600 font-semibold">Gratis</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Biaya Layanan</span>
                    <span class="text-green-600 font-semibold">Gratis</span>
                </div>
            </div>

            <!-- Total -->
            <div class="border-t border-gray-200 pt-4 mt-4">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-semibold text-gray-900">Total Pembayaran</span>
                    <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Order Status -->
            <div class="mt-6 p-4 bg-blue-50 rounded-xl border border-blue-200">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                    <div>
                        <p class="font-semibold text-blue-800 text-sm">Status Pesanan</p>
                        <p class="text-blue-700 text-sm mt-1">Menunggu Pembayaran</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- QRIS Payment -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-qrcode text-blue-600 mr-3"></i>
                Pembayaran QRIS
            </h2>
            
            @if($payment->status == 'pending')
                <!-- Countdown Timer -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <i class="fas fa-clock text-yellow-500 text-lg mr-3"></i>
                            <div>
                                <h3 class="font-semibold text-yellow-800 text-sm">Batas Waktu Pembayaran</h3>
                                <p class="text-yellow-700 text-sm" id="countdown-timer">
                                    Menghitung...
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-medium text-yellow-800">Reference</p>
                            <p class="text-sm font-semibold text-yellow-900">{{ $payment->qris_reference }}</p>
                        </div>
                    </div>
                </div>

                <!-- QR Code Section -->
                <div class="text-center mb-8">
                    <p class="text-gray-600 text-sm mb-4">
                        Scan QR Code berikut menggunakan aplikasi e-wallet atau mobile banking Anda
                    </p>
                    <div class="bg-white p-6 rounded-2xl border-2 border-dashed border-gray-300 inline-block">
                        <img src="{{ $payment->qris_url }}" 
                             alt="QRIS Code" 
                             class="w-64 h-64 mx-auto mb-4">
                        <p class="text-sm text-gray-500 font-medium">QRIS - Universal Payment</p>
                    </div>
                </div>

                <!-- Payment Instructions -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
                    <h3 class="font-semibold text-blue-800 mb-3 flex items-center">
                        <i class="fas fa-graduation-cap mr-2"></i>
                        Cara Pembayaran:
                    </h3>
                    <ol class="text-sm text-blue-700 space-y-2 list-decimal list-inside">
                        <li>Buka aplikasi e-wallet (Gopay, OVO, Dana, dll) atau mobile banking</li>
                        <li>Pilih fitur <strong>Scan QRIS</strong></li>
                        <li>Arahkan kamera ke QR code di atas</li>
                        <li>Pastikan nominal: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></li>
                        <li>Konfirmasi dan selesaikan pembayaran</li>
                    </ol>
                </div>

                <!-- Manual Confirmation -->
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-upload text-blue-600 mr-2"></i>
                        Sudah Melakukan Pembayaran?
                    </h3>
                    <form action="{{ route('payment.process', $order->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                Upload Bukti Pembayaran
                            </label>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition duration-200">
                                <input type="file" 
                                       name="payment_proof" 
                                       required 
                                       accept="image/*"
                                       class="hidden" 
                                       id="payment_proof">
                                <label for="payment_proof" class="cursor-pointer">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-3"></i>
                                    <p class="text-sm text-gray-600 font-medium">Klik untuk upload bukti pembayaran</p>
                                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG (Maks. 2MB)</p>
                                </label>
                            </div>
                            <div id="file-name" class="text-sm text-green-600 mt-2 hidden"></div>
                        </div>

                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-4 px-6 rounded-xl hover:shadow-lg transition duration-200 font-semibold text-lg flex items-center justify-center">
                            <i class="fas fa-check-circle mr-3"></i>
                            Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>

                <!-- Auto Check Status -->
                <div class="mt-6 text-center">
                    <button onclick="checkPaymentStatus()" 
                            class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition duration-200 font-medium flex items-center mx-auto">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Cek Status Pembayaran
                    </button>
                    <p class="text-sm text-gray-500 mt-3" id="status-message"></p>
                </div>

            @elseif($payment->status == 'paid')
                <!-- Success State -->
                <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-green-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-green-800 mb-2">Pembayaran Berhasil!</h3>
                    <p class="text-green-600 mb-4">
                        Terima kasih! Pembayaran Anda telah dikonfirmasi dan pesanan sedang diproses.
                    </p>
                    
                    @if($payment->payment_proof)
                        <div class="mt-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Bukti Pembayaran:</p>
                            <img src="{{ asset('storage/' . $payment->payment_proof) }}" 
                                 alt="Bukti Pembayaran" 
                                 class="w-32 h-32 object-cover rounded-lg border mx-auto">
                        </div>
                    @endif
                </div>

            @elseif($payment->status == 'expired')
                <!-- Expired State -->
                <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-red-800 mb-2">Pembayaran Kedaluwarsa</h3>
                    <p class="text-red-600 mb-4">
                        Batas waktu pembayaran telah habis. Silakan buat pesanan baru.
                    </p>
                    <a href="{{ route('products.index') }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition duration-200 font-medium inline-flex items-center">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Belanja Lagi
                    </a>
                </div>

            @elseif($payment->status == 'failed')
                <!-- Failed State -->
                <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-times text-red-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-red-800 mb-2">Pembayaran Gagal</h3>
                    <p class="text-red-600 mb-4">
                        Terjadi kesalahan dalam proses pembayaran. Silakan coba lagi.
                    </p>
                    <a href="{{ route('orders.show', $order->id) }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition duration-200 font-medium inline-flex items-center">
                        <i class="fas fa-redo mr-2"></i>
                        Coba Lagi
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Countdown timer
function updateCountdown() {
    const expiredAt = new Date('{{ $payment->expired_at }}').getTime();
    const now = new Date().getTime();
    const distance = expiredAt - now;

    if (distance < 0) {
        document.getElementById('countdown-timer').innerHTML = "Waktu habis";
        return;
    }

    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById('countdown-timer').innerHTML = 
        `${hours} jam ${minutes} menit ${seconds} detik`;
}

// Check payment status
async function checkPaymentStatus() {
    try {
        const statusMessage = document.getElementById('status-message');
        statusMessage.innerHTML = '<span class="text-blue-600">Memeriksa status...</span>';
        
        const response = await fetch('{{ route("payment.checkStatus", $order->id) }}');
        const data = await response.json();
        
        if (data.status === 'paid') {
            statusMessage.innerHTML = '<span class="text-green-600">Pembayaran berhasil! Memuat ulang...</span>';
            setTimeout(() => location.reload(), 2000);
        } else {
            statusMessage.innerHTML = '<span class="text-yellow-600">Menunggu pembayaran...</span>';
        }
    } catch (error) {
        document.getElementById('status-message').innerHTML = '<span class="text-red-600">Error memeriksa status</span>';
    }
}

// File upload preview
document.getElementById('payment_proof').addEventListener('change', function(e) {
    const fileName = document.getElementById('file-name');
    if (this.files.length > 0) {
        fileName.textContent = 'File terpilih: ' + this.files[0].name;
        fileName.classList.remove('hidden');
    } else {
        fileName.classList.add('hidden');
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Update countdown every second
    setInterval(updateCountdown, 1000);
    updateCountdown();

    // Auto check status every 30 seconds if pending
    @if($payment->status == 'pending')
    setInterval(checkPaymentStatus, 30000);
    @endif
});
</script>

<style>
/* Custom styling for better UX */
input[type="file"] {
    border: none !important;
}

/* Smooth transitions */
* {
    transition: all 0.2s ease-in-out;
}

/* Hide file input default styling */
input[type="file"]::-webkit-file-upload-button {
    visibility: hidden;
}

input[type="file"]::before {
    content: none;
}
</style>
@endsection