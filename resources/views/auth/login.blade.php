<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Serba Ada</title>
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
        .gradient-bg {
            background: linear-gradient(135deg, #1A3D64 0%, #1D546C 100%);
        }
    </style>
</head>
<body class="bg-light">
    <div class="min-h-screen flex">
        <!-- Left Side - Form -->
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <!-- Header -->
                <div class="text-center mb-8">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-2xl font-bold text-primary mb-2">
                        <i class="fas fa-store mr-3 text-accent"></i>
                        Toko Serba Ada
                    </a>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali</h1>
                    <p class="text-gray-600">Masuk ke akun Anda untuk melanjutkan</p>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6 flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
                        <span class="text-green-700 font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        
                        <!-- Email Field -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-envelope mr-2 text-accent"></i>
                                Alamat Email
                            </label>
                            <div class="relative">
                                <input type="email" 
                                       name="email" 
                                       value="{{ old('email') }}"
                                       required 
                                       class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition duration-200 bg-gray-50/50"
                                       placeholder="contoh@email.com">
                                <i class="fas fa-check-circle absolute right-4 top-4 text-green-500 opacity-0 transition-opacity duration-200"></i>
                            </div>
                            @error('email')
                                <div class="flex items-center mt-2 text-red-500 text-sm">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-lock mr-2 text-accent"></i>
                                Password
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       name="password" 
                                       required 
                                       class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition duration-200 bg-gray-50/50"
                                       placeholder="Masukkan password Anda"
                                       id="password">
                                <button type="button" 
                                        class="absolute right-4 top-4 text-gray-400 hover:text-accent transition duration-200"
                                        onclick="togglePassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="flex items-center mt-2 text-red-500 text-sm">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" 
                                       name="remember" 
                                       class="w-4 h-4 text-accent border-gray-300 rounded focus:ring-accent">
                                <span class="ml-2 text-sm text-gray-700 font-medium">Ingat saya</span>
                            </label>
                            
                            <a href="{{ route('password.request') }}" 
                               class="text-accent hover:text-secondary text-sm font-medium transition duration-200">
                                <i class="fas fa-key mr-1"></i>
                                Lupa Password?
                            </a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full gradient-bg text-white p-4 rounded-xl hover:shadow-lg transition duration-200 font-semibold text-lg mb-6">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Masuk
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative mb-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500">Atau</span>
                        </div>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center">
                        <span class="text-gray-600 text-sm">Belum punya akun?</span>
                        <a href="{{ route('register') }}" 
                           class="text-accent hover:text-secondary font-semibold text-sm ml-2 transition duration-200">
                            <i class="fas fa-user-plus mr-1"></i>
                            Daftar di sini
                        </a>
                    </div>
                </div>

                <!-- Security Notice -->
                <div class="text-center mt-6">
                    <p class="text-xs text-gray-500 flex items-center justify-center">
                        <i class="fas fa-shield-alt mr-2 text-accent"></i>
                        Data Anda terlindungi dengan sistem keamanan terbaik
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side - Illustration -->
        <div class="hidden lg:flex flex-1 gradient-bg items-center justify-center p-12">
            <div class="text-white text-center max-w-lg">
                <div class="w-32 h-32 bg-white/10 rounded-3xl flex items-center justify-center mx-auto mb-8 backdrop-blur-sm">
                    <i class="fas fa-sign-in-alt text-white text-5xl"></i>
                </div>
                
                <h2 class="text-3xl font-bold mb-6">Selamat Datang Kembali!</h2>
                
                <div class="space-y-4 text-left mb-8">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white/80 mr-3 text-lg"></i>
                        <span>Akses riwayat belanja dan pesanan</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white/80 mr-3 text-lg"></i>
                        <span>Promo dan diskon khusus member</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white/80 mr-3 text-lg"></i>
                        <span>Proses checkout yang lebih cepat</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white/80 mr-3 text-lg"></i>
                        <span>Rekomendasi produk personal</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Form validation and interactive feedback
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
            
            inputs.forEach(input => {
                // Add focus effects
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-accent');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-accent');
                    
                    // Show checkmark if field is valid and not empty
                    const checkIcon = this.nextElementSibling;
                    if (this.value.trim() !== '' && this.checkValidity()) {
                        checkIcon.style.opacity = '1';
                    } else {
                        checkIcon.style.opacity = '0';
                    }
                });

                // Real-time validation
                input.addEventListener('input', function() {
                    const checkIcon = this.nextElementSibling;
                    if (this.value.trim() !== '' && this.checkValidity()) {
                        checkIcon.style.opacity = '1';
                    } else {
                        checkIcon.style.opacity = '0';
                    }
                });
            });

            // Auto-hide success message after 5 seconds
            const successMessage = document.querySelector('.bg-green-50');
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.opacity = '0';
                    successMessage.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => {
                        successMessage.remove();
                    }, 500);
                }, 5000);
            }
        });
    </script>
</body>
</html>