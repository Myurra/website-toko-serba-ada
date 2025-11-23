<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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

        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }

        .gradient-bg {
            background: linear-gradient(135deg, #1A3D64 0%, #1D546C 100%);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .sidebar {
            background: linear-gradient(180deg, #0C2B4E 0%, #1A3D64 100%);
        }
    </style>
</head>

<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 text-white flex flex-col">
            <div class="p-6 flex items-center justify-center border-b border-accent/30">
                <h1 class="text-xl font-bold">Admin<span class="text-accent">Panel</span></h1>
            </div>

            <nav class="flex-1 p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="#" class="flex items-center p-3 rounded-lg bg-accent text-white">
                            <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    <!-- Tombol Logout -->
                    <li class="mt-8 pt-4 border-t border-accent/30">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                    class="flex items-center w-full p-3 rounded-lg hover:bg-red-500/20 text-white/80 hover:text-white transition duration-200 group">
                                <i class="fas fa-sign-out-alt w-5 mr-3 text-red-400 group-hover:text-red-300"></i>
                                <span class="group-hover:text-white">Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex justify-between items-center p-4">
                    <div class="flex items-center">
                        <button class="p-2 rounded-md text-gray-600 md:hidden">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h2 class="ml-2 text-xl font-semibold text-gray-800">Dashboard</h2>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-600 bg-gray-50 px-4 py-2 rounded-lg">
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 p-4 md:p-6 bg-gray-50">
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
                    <!-- Total Orders -->
                    <div class="stat-card rounded-xl border border-gray-200 p-4 md:p-5 card-hover shadow-sm">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-primary/10 text-primary">
                                <i class="fas fa-shopping-cart text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Pesanan</p>
                                <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['total_orders']) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Orders -->
                    <div class="stat-card rounded-xl border border-gray-200 p-4 md:p-5 card-hover shadow-sm">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-accent/10 text-accent">
                                <i class="fas fa-clock text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Pending</p>
                                <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['pending_orders']) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Processing Orders -->
                    <div class="stat-card rounded-xl border border-gray-200 p-4 md:p-5 card-hover shadow-sm">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-secondary/10 text-secondary">
                                <i class="fas fa-cogs text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Processing</p>
                                <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['processing_orders']) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Completed Orders -->
                    <div class="stat-card rounded-xl border border-gray-200 p-4 md:p-5 card-hover shadow-sm">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-green-100 text-green-600">
                                <i class="fas fa-check-circle text-lg"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Completed</p>
                                <p class="text-xl md:text-2xl font-bold text-gray-900">{{ number_format($stats['completed_orders']) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Revenue and Main Content -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Revenue Card -->
                    <div class="lg:col-span-2 gradient-bg rounded-2xl p-6 text-white card-hover shadow-lg">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                            <div class="flex-1">
                                <p class="text-white/80 text-sm font-medium">Total Pendapatan</p>
                                <p class="text-2xl md:text-3xl font-bold mt-2">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
                                <p class="text-white/70 text-sm mt-2">Dari pesanan yang completed</p>
                            </div>
                            <div class="mt-4 md:mt-0 bg-white bg-opacity-20 p-4 rounded-xl">
                                <i class="fas fa-wallet text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 card-hover shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Sistem</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                                <span class="text-gray-600">Total Produk</span>
                                <span class="font-bold text-gray-900">{{ number_format($stats['total_products']) }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                                <span class="text-gray-600">Total Kategori</span>
                                <span class="font-bold text-gray-900">{{ number_format($stats['total_categories']) }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                                <span class="text-gray-600">Total User</span>
                                <span class="font-bold text-gray-900">{{ number_format($stats['total_users']) }}</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                                <span class="text-gray-600">Pesanan Hari Ini</span>
                                <span class="font-bold text-gray-900">
                                    {{ \App\Models\Order::whereDate('created_at', today())->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 card-hover shadow-sm">
                        <h3 class="text-xl font-semibold mb-6 text-gray-900">Menu Admin</h3>
                        <div class="space-y-4">
                            <!-- Tombol Kelola Pesanan -->
                            <a href="{{ route('admin.orders.index') }}"
                                class="flex items-center w-full bg-primary text-white py-4 px-6 rounded-xl hover:bg-secondary transition duration-200 shadow-md group">
                                <div class="p-2 rounded-lg bg-white/20 mr-4 group-hover:bg-white/30 transition">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <span class="font-semibold">Kelola Semua Pesanan</span>
                                <i class="fas fa-chevron-right ml-auto opacity-70 group-hover:opacity-100"></i>
                            </a>

                            <!-- Tombol Kelola Produk -->
                            <a href="{{ route('admin.products.index') }}"
                                class="flex items-center w-full bg-accent text-white py-4 px-6 rounded-xl hover:bg-secondary transition duration-200 shadow-md group">
                                <div class="p-2 rounded-lg bg-white/20 mr-4 group-hover:bg-white/30 transition">
                                    <i class="fas fa-box"></i>
                                </div>
                                <span class="font-semibold">Kelola Produk</span>
                                <i class="fas fa-chevron-right ml-auto opacity-70 group-hover:opacity-100"></i>
                            </a>

                            <!-- Tombol Kelola Kategori -->
                            <a href="{{ route('admin.categories.index') }}"
                                class="flex items-center w-full bg-secondary text-white py-4 px-6 rounded-xl hover:bg-primary transition duration-200 shadow-md group">
                                <div class="p-2 rounded-lg bg-white/20 mr-4 group-hover:bg-white/30 transition">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <span class="font-semibold">Kelola Kategori</span>
                                <i class="fas fa-chevron-right ml-auto opacity-70 group-hover:opacity-100"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 card-hover shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-semibold text-gray-900">Pesanan Terbaru</h3>
                            <a href="{{ route('admin.orders.index') }}"
                                class="text-primary hover:text-secondary font-medium flex items-center transition">
                                Lihat Semua
                                <i class="fas fa-chevron-right ml-1 text-sm"></i>
                            </a>
                        </div>

                        <div class="space-y-4">
                            @if($recentOrders->count() > 0)
                            @foreach($recentOrders as $order)
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                class="block p-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-primary/30 transition duration-200 group">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center mb-2">
                                            <p class="font-semibold text-gray-900 group-hover:text-primary">#{{ $order->order_number ?? 'ORD-' . $order->id }}</p>
                                            <span class="ml-3 px-3 py-1 text-xs rounded-full font-medium
                                                            @if($order->status == 'completed') bg-green-100 text-green-800
                                                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                                            @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                                                            @else bg-red-100 text-red-800 @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-1">
                                            <strong>Customer:</strong> {{ $order->user->name ?? 'N/A' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $order->created_at->format('d M Y H:i') }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-lg text-gray-900">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1 group-hover:text-primary">
                                            Lihat detail <i class="fas fa-chevron-right ml-1"></i>
                                        </p>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                            @else
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-receipt text-gray-400 text-xl"></i>
                                </div>
                                <p class="text-gray-500 text-lg mb-2">Belum ada pesanan</p>
                                <p class="text-gray-400 text-sm">Pesanan yang dibuat akan muncul di sini</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Low Stock Alert & Additional Info -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8 mt-8">
                    <!-- Low Stock Alert -->
                    @if($lowStockProducts->count() > 0)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-yellow-800 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Produk Stok Rendah
                            </h3>
                            <a href="{{ route('admin.products.index') }}" class="text-yellow-700 hover:text-yellow-900 font-medium flex items-center">
                                Kelola Stok
                                <i class="fas fa-chevron-right ml-1 text-sm"></i>
                            </a>
                        </div>
                        <div class="space-y-3">
                            @foreach($lowStockProducts as $product)
                            <div class="flex justify-between items-center p-3 bg-yellow-100 rounded-lg">
                                <div class="flex items-center">
                                    @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-10 h-10 object-cover rounded mr-3">
                                    @else
                                    <div class="w-10 h-10 bg-yellow-200 rounded flex items-center justify-center mr-3">
                                        <i class="fas fa-box text-yellow-600"></i>
                                    </div>
                                    @endif
                                    <span class="font-medium text-yellow-900">{{ $product->name }}</span>
                                </div>
                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-bold">
                                    Stok: {{ $product->stock }}
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="bg-green-50 border border-green-200 rounded-2xl p-6">
                        <div class="flex items-center">
                            <div class="bg-green-100 p-3 rounded-lg mr-4">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-green-800">Stok Produk Aman</h3>
                                <p class="text-green-600">Semua produk memiliki stok yang cukup</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Performance Metrics -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-6 card-hover shadow-sm">
                        <h3 class="text-xl font-semibold mb-4 text-gray-900">Metrik Kinerja</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-sm font-medium text-gray-600">Konversi Pesanan</span>
                                    <span class="text-sm font-bold text-gray-900">68%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-primary h-2 rounded-full" style="width: 68%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-sm font-medium text-gray-600">Kepuasan Pelanggan</span>
                                    <span class="text-sm font-bold text-gray-900">92%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: 92%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-sm font-medium text-gray-600">Waktu Penyelesaian</span>
                                    <span class="text-sm font-bold text-gray-900">45%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-accent h-2 rounded-full" style="width: 45%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Simple interactivity
        document.addEventListener('DOMContentLoaded', function() {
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