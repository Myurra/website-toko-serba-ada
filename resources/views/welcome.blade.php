<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Toko Serba Ada</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0C2B4E',
                        secondary: '#1A3D64',
                        accent: '#1D546C',
                        light: '#F4F4F4'
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #1A3D64 0%, #1D546C 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-primary text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="text-2xl font-bold flex items-center">
                    <i class="fas fa-store mr-3 text-accent"></i>
                    Toko Serba Ada
                </a>
                
                <div class="flex items-center space-x-6">
                    @auth
                        <a href="{{ route('products.index') }}" class="hover:text-accent transition duration-200 font-medium">Produk</a>
                        <a href="{{ route('cart.index') }}" class="hover:text-accent transition duration-200 font-medium flex items-center">
                            <i class="fas fa-shopping-cart mr-1"></i>
                            Keranjang
                        </a>
                        <a href="{{ route('orders.index') }}" class="hover:text-accent transition duration-200 font-medium flex items-center">
                            <i class="fas fa-receipt mr-1"></i>
                            Pesanan
                        </a>
                        
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="bg-accent px-3 py-1 rounded-lg hover:bg-secondary transition duration-200 font-medium">
                                Admin Panel
                            </a>
                        @endif
                        
                        <div class="relative group">
                            <button class="flex items-center space-x-2 hover:text-accent transition duration-200">
                                <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-sm"></i>
                                </div>
                                <span class="font-medium">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg py-2 hidden group-hover:block z-50 border border-gray-200">
                                <a href="{{ route('profile') }}" class="flex items-center px-4 py-3 text-gray-800 hover:bg-light transition duration-200">
                                    <i class="fas fa-user-circle mr-3 text-accent"></i>
                                    Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full text-left px-4 py-3 text-gray-800 hover:bg-light transition duration-200">
                                        <i class="fas fa-sign-out-alt mr-3 text-red-500"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-accent transition duration-200 font-medium">Login</a>
                        <a href="{{ route('register') }}" class="bg-accent px-4 py-2 rounded-lg hover:bg-secondary transition duration-200 font-medium">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-20">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
                        Selamat Datang di <br>
                        <span class="text-accent">Toko Serba Ada</span>
                    </h1>
                    <p class="text-xl mb-8 text-white/90 leading-relaxed">
                        Temukan berbagai kebutuhan sehari-hari dengan harga terbaik dan kualitas terjamin. 
                        Belanja jadi lebih mudah dan menyenangkan.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('products.index') }}" 
                           class="bg-white text-primary px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition duration-200 shadow-lg text-center">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Mulai Belanja
                        </a>
                        <a href="#features" 
                           class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-primary transition duration-200 text-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            Pelajari Lebih
                        </a>
                    </div>
                </div>
                <div class="md:w-1/2 flex justify-center">
                    <div class="relative">
                        <div class="w-80 h-80 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-store text-white text-8xl"></i>
                        </div>
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-accent rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-truck text-white text-2xl"></i>
                        </div>
                        <div class="absolute -bottom-4 -left-4 w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-shield-alt text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 bg-light">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-primary mb-4">Mengapa Memilih Kami?</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Kami berkomitmen memberikan pengalaman berbelanja terbaik dengan berbagai keunggulan
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm card-hover border border-gray-100 text-center">
                    <div class="w-20 h-20 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shipping-fast text-primary text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Pengiriman Cepat</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Pengiriman ke seluruh Indonesia dengan cepat dan aman. Pesanan sampai tepat waktu dengan packaging yang rapi.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm card-hover border border-gray-100 text-center">
                    <div class="w-20 h-20 bg-accent/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-award text-accent text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Kualitas Terjamin</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Semua produk bergaransi dan terjamin kualitasnya. Kami hanya menyediakan produk terbaik untuk Anda.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm card-hover border border-gray-100 text-center">
                    <div class="w-20 h-20 bg-secondary/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-lock text-secondary text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Pembayaran Aman</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Sistem pembayaran yang aman dan terpercaya dengan berbagai metode pembayaran untuk kenyamanan Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-primary mb-4">Produk Terpopuler</h2>
                <p class="text-gray-600 text-lg">Rekomendasi produk terbaik pilihan pelanggan kami</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $featuredProducts = \App\Models\Product::where('is_active', true)
                        ->with('category')
                        ->limit(8)
                        ->get();
                @endphp
                
                @foreach($featuredProducts as $product)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                        <div class="relative">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-48 object-cover">
                            @if($product->stock <= 0)
                                <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                    Stok Habis
                                </div>
                            @elseif($product->stock <= 5)
                                <div class="absolute top-4 right-4 bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                                    Stok Terbatas
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <div class="flex items-start justify-between mb-3">
                                <h3 class="text-lg font-semibold text-gray-900 flex-1">{{ $product->name }}</h3>
                                <span class="bg-primary/10 text-primary text-xs px-2 py-1 rounded-full ml-2">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                            </div>
                            <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                                {{ Str::limit($product->description, 80) }}
                            </p>
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-xl font-bold text-primary">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                                <span class="text-sm {{ $product->stock > 0 ? 'text-gray-500' : 'text-red-500 font-semibold' }}">
                                    Stok: {{ $product->stock }}
                                </span>
                            </div>
                            
                            <!-- Tombol berdasarkan stok -->
                            @if($product->stock > 0)
                                <div class="flex space-x-2">
                                    <a href="{{ route('products.show', $product->slug) }}" 
                                       class="flex-1 bg-primary text-white py-3 px-4 rounded-xl text-center hover:bg-secondary transition duration-200 font-medium">
                                        <i class="fas fa-eye mr-2"></i>
                                        Detail
                                    </a>
                                    @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" 
                                                class="w-full bg-accent text-white py-3 px-4 rounded-xl hover:bg-secondary transition duration-200 font-medium">
                                            <i class="fas fa-cart-plus mr-2"></i>
                                            Beli
                                        </button>
                                    </form>
                                    @else
                                    <a href="{{ route('login') }}" 
                                       class="flex-1 bg-accent text-white py-3 px-4 rounded-xl text-center hover:bg-secondary transition duration-200 font-medium">
                                        <i class="fas fa-cart-plus mr-2"></i>
                                        Beli
                                    </a>
                                    @endauth
                                </div>
                            @else
                                <!-- Out of Stock -->
                                <div class="w-full bg-gray-100 text-gray-500 py-3 px-4 rounded-xl text-center font-semibold cursor-not-allowed">
                                    <i class="fas fa-times-circle mr-2"></i>
                                    Stok Habis
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('products.index') }}" 
                   class="bg-primary text-white px-8 py-4 rounded-xl hover:bg-secondary transition duration-200 font-semibold shadow-lg inline-flex items-center">
                    <i class="fas fa-grid mr-3"></i>
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 gradient-bg text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold mb-2">500+</div>
                    <div class="text-white/80">Produk Tersedia</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">10K+</div>
                    <div class="text-white/80">Pelanggan Bahagia</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">50+</div>
                    <div class="text-white/80">Kota Terjangkau</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">24/7</div>
                    <div class="text-white/80">Layanan Pelanggan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-primary text-white pt-12 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-store text-accent text-2xl mr-3"></i>
                        <h3 class="text-xl font-bold">Toko Serba Ada</h3>
                    </div>
                    <p class="text-gray-300 leading-relaxed">
                        Menyediakan berbagai kebutuhan sehari-hari dengan kualitas terbaik dan harga terjangkau. 
                        Belanja mudah, aman, dan nyaman hanya di toko kami.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-accent">Kontak Kami</h4>
                    <div class="space-y-3">
                        <div class="flex items-center text-gray-300">
                            <i class="fas fa-envelope mr-3 text-accent"></i>
                            <span>info@toserba.com</span>
                        </div>
                        <div class="flex items-center text-gray-300">
                            <i class="fas fa-phone mr-3 text-accent"></i>
                            <span>(021) 1234-5678</span>
                        </div>
                        <div class="flex items-center text-gray-300">
                            <i class="fas fa-map-marker-alt mr-3 text-accent"></i>
                            <span>Jl. Contoh No. 123, Jakarta</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-accent">Menu</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-accent transition duration-200">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-gray-300 hover:text-accent transition duration-200">Produk</a></li>
                        <li><a href="{{ route('login') }}" class="text-gray-300 hover:text-accent transition duration-200">Login</a></li>
                        <li><a href="{{ route('register') }}" class="text-gray-300 hover:text-accent transition duration-200">Register</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4 text-accent">Follow Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-accent rounded-full flex items-center justify-center hover:bg-secondary transition duration-200">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-accent rounded-full flex items-center justify-center hover:bg-secondary transition duration-200">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-accent rounded-full flex items-center justify-center hover:bg-secondary transition duration-200">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-accent rounded-full flex items-center justify-center hover:bg-secondary transition duration-200">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-accent/30 mt-12 pt-8 text-center">
                <p class="text-gray-300">
                    &copy; 2024 Toko Serba Ada. All rights reserved. | 
                    <span class="text-accent">Made with <i class="fas fa-heart text-red-400"></i></span>
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Simple interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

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
</body>
</html>