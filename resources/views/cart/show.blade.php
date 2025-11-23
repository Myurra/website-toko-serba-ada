@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Checkout</h1>
        <p class="text-gray-600">Lengkapi informasi pengiriman untuk menyelesaikan pesanan Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Progress Steps -->
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-center space-x-8">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-white text-sm"></i>
                            </div>
                            <span class="ml-3 text-sm font-medium text-blue-600">Keranjang</span>
                        </div>
                        <div class="flex-1 h-1 bg-blue-600"></div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-bold">2</span>
                            </div>
                            <span class="ml-3 text-sm font-medium text-blue-600">Checkout</span>
                        </div>
                        <div class="flex-1 h-1 bg-gray-300"></div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                <span class="text-gray-500 text-sm font-bold">3</span>
                            </div>
                            <span class="ml-3 text-sm font-medium text-gray-500">Selesai</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('orders.checkout') }}" method="POST" class="p-6">
                    @csrf
                    
                    <!-- Shipping Information -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-truck text-blue-600 mr-3"></i>
                            Informasi Pengiriman
                        </h3>
                        
                        <div class="space-y-6">
                            <!-- Customer Name -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-user text-blue-500 mr-2"></i>
                                    Nama Penerima *
                                </label>
                                <input type="text" 
                                       name="customer_name" 
                                       value="{{ auth()->user()->name }}"
                                       required 
                                       class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       placeholder="Masukkan nama lengkap penerima">
                            </div>

                            <!-- Phone Number -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-phone text-blue-500 mr-2"></i>
                                    Nomor Telepon *
                                </label>
                                <input type="tel" 
                                       name="phone" 
                                       required 
                                       class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                       placeholder="Contoh: 081234567890">
                            </div>

                            <!-- Shipping Address -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                    Alamat Pengiriman *
                                </label>
                                <textarea name="shipping_address" 
                                          required 
                                          rows="4"
                                          class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-none"
                                          placeholder="Masukkan alamat lengkap pengiriman (jalan, RT/RW, kelurahan, kecamatan, kota, kode pos)"></textarea>
                            </div>

                            <!-- Shipping Notes -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-sticky-note text-blue-500 mr-2"></i>
                                    Catatan Pengiriman (Opsional)
                                </label>
                                <textarea name="notes" 
                                          rows="3"
                                          class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-none"
                                          placeholder="Contoh: Warna rumah, patokan, atau instruksi khusus"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-credit-card text-blue-600 mr-3"></i>
                            Metode Pembayaran
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex items-center p-4 border-2 border-blue-500 rounded-xl cursor-pointer bg-blue-50">
                                <input type="radio" name="payment_method" value="bank_transfer" checked class="text-blue-600 focus:ring-blue-500">
                                <div class="ml-4">
                                    <span class="font-semibold text-gray-900">Transfer Bank</span>
                                    <p class="text-sm text-gray-600 mt-1">BCA, BNI, Mandiri, BRI</p>
                                </div>
                            </label>
                            
                            <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="cod" class="text-blue-600 focus:ring-blue-500">
                                <div class="ml-4">
                                    <span class="font-semibold text-gray-900">COD</span>
                                    <p class="text-sm text-gray-600 mt-1">Bayar di Tempat</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('cart.index') }}" 
                           class="flex-1 bg-gray-500 text-white text-center py-4 px-6 rounded-xl hover:bg-gray-600 transition duration-200 font-semibold flex items-center justify-center">
                            <i class="fas fa-arrow-left mr-3"></i>
                            Kembali ke Keranjang
                        </a>
                        <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 px-6 rounded-xl hover:shadow-lg transition duration-200 font-semibold text-lg flex items-center justify-center">
                            <i class="fas fa-check-circle mr-3"></i>
                            Konfirmasi Order
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">Ringkasan Order</h3>

                <!-- Order Items -->
                <div class="space-y-4 mb-6">
                    @foreach($cartItems as $item)
                    <div class="flex items-start space-x-3">
                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                             alt="{{ $item->product->name }}" 
                             class="w-16 h-16 object-cover rounded-lg flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-medium text-gray-900 text-sm leading-tight">{{ $item->product->name }}</h4>
                            <p class="text-gray-600 text-sm mt-1">Qty: {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900">
                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Price Breakdown -->
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Biaya Pengiriman</span>
                        <span class="text-green-600 font-semibold">Gratis</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Biaya Layanan</span>
                        <span class="text-green-600 font-semibold">Gratis</span>
                    </div>
                </div>

                <!-- Total -->
                <div class="border-t border-gray-200 pt-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-semibold text-gray-900">Total</span>
                        <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Order Info -->
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                        <div class="text-sm text-blue-700">
                            <p class="font-semibold mb-1">Informasi Penting</p>
                            <ul class="space-y-1 list-disc list-inside">
                                <li>Pesanan akan diproses dalam 1x24 jam</li>
                                <li>Estimasi pengiriman 2-3 hari kerja</li>
                                <li>No. resi akan dikirim via WhatsApp</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Security Badge -->
                <div class="text-center mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-center text-sm text-gray-600 mb-2">
                        <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                        Transaksi 100% Aman
                    </div>
                    <p class="text-xs text-gray-500">Data Anda dilindungi dengan enkripsi SSL</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation and interactivity
document.addEventListener('DOMContentLoaded', function() {
    // Phone number formatting
    const phoneInput = document.querySelector('input[name="phone"]');
    phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Payment method selection styling
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            document.querySelectorAll('label').forEach(label => {
                label.classList.remove('border-blue-500', 'bg-blue-50');
                label.classList.add('border-gray-200');
            });
            
            if (this.checked) {
                const label = this.closest('label');
                label.classList.add('border-blue-500', 'bg-blue-50');
                label.classList.remove('border-gray-200');
            }
        });
    });

    // Initialize payment method styling
    const checkedMethod = document.querySelector('input[name="payment_method"]:checked');
    if (checkedMethod) {
        const label = checkedMethod.closest('label');
        label.classList.add('border-blue-500', 'bg-blue-50');
        label.classList.remove('border-gray-200');
    }
});
</script>

<style>
/* Custom styling for better UX */
input:focus, textarea:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Smooth transitions */
* {
    transition: all 0.2s ease-in-out;
}
</style>
@endsection