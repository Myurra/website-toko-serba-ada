<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Toko Serba Ada</title>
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
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h1>
                    <p class="text-gray-600">Bergabunglah dengan ribuan pelanggan lainnya</p>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        
                        <!-- Name Field -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-user mr-2 text-accent"></i>
                                Nama Lengkap
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       name="name" 
                                       value="{{ old('name') }}"
                                       required 
                                       class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition duration-200 bg-gray-50/50"
                                       placeholder="Masukkan nama lengkap Anda">
                                <i class="fas fa-check-circle absolute right-4 top-4 text-green-500 opacity-0 transition-opacity duration-200"></i>
                            </div>
                            @error('name')
                                <div class="flex items-center mt-2 text-red-500 text-sm">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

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
                                       placeholder="Minimal 8 karakter"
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

                        <!-- Confirm Password Field -->
                        <div class="mb-8">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-lock mr-2 text-accent"></i>
                                Konfirmasi Password
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       name="password_confirmation" 
                                       required 
                                       class="w-full p-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-accent focus:border-transparent transition duration-200 bg-gray-50/50"
                                       placeholder="Ulangi password Anda"
                                       id="password_confirmation">
                                <button type="button" 
                                        class="absolute right-4 top-4 text-gray-400 hover:text-accent transition duration-200"
                                        onclick="togglePassword('password_confirmation')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                                class="w-full gradient-bg text-white p-4 rounded-xl hover:shadow-lg transition duration-200 font-semibold text-lg mb-6">
                            <i class="fas fa-user-plus mr-2"></i>
                            Daftar Sekarang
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

                    <!-- Login Link -->
                    <div class="text-center">
                        <span class="text-gray-600 text-sm">Sudah punya akun?</span>
                        <a href="{{ route('login') }}" 
                           class="text-accent hover:text-secondary font-semibold text-sm ml-2 transition duration-200">
                            <i class="fas fa-sign-in-alt mr-1"></i>
                            Login di sini
                        </a>
                    </div>
                </div>

                <!-- Terms Notice -->
                <div class="text-center mt-6">
                    <p class="text-xs text-gray-500">
                        Dengan mendaftar, Anda menyetujui 
                        <a href="#" class="text-accent hover:text-secondary">Syarat & Ketentuan</a> 
                        dan 
                        <a href="#" class="text-accent hover:text-secondary">Kebijakan Privasi</a> 
                        kami
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side - Illustration -->
        <div class="hidden lg:flex flex-1 gradient-bg items-center justify-center p-12">
            <div class="text-white text-center max-w-lg">
                <div class="w-32 h-32 bg-white/10 rounded-3xl flex items-center justify-center mx-auto mb-8 backdrop-blur-sm">
                    <i class="fas fa-user-plus text-white text-5xl"></i>
                </div>
                
                <h2 class="text-3xl font-bold mb-6">Bergabung dengan Komunitas Kami</h2>
                
                <div class="space-y-4 text-left mb-8">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white/80 mr-3 text-lg"></i>
                        <span>Akses ke semua produk eksklusif</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white/80 mr-3 text-lg"></i>
                        <span>Promo dan diskon khusus member</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white/80 mr-3 text-lg"></i>
                        <span>Riwayat belanja yang tersimpan</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-white/80 mr-3 text-lg"></i>
                        <span>Notifikasi promo terbaru</span>
                    </div>
                </div>

                <div class="bg-white/10 rounded-2xl p-6 backdrop-blur-sm">
                    <div class="flex items-center justify-center space-x-6 text-sm">
                        <div class="text-center">
                            <div class="text-2xl font-bold">500+</div>
                            <div class="text-white/80">Produk Tersedia</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold">10K+</div>
                            <div class="text-white/80">Member Bergabung</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold">99%</div>
                            <div class="text-white/80">Kepuasan Pelanggan</div>
                        </div>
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
            const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
            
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

            // Password strength check (basic)
            const passwordField = document.getElementById('password');
            passwordField.addEventListener('input', function() {
                const value = this.value;
                const checkIcon = this.nextElementSibling;
                
                if (value.length >= 8) {
                    checkIcon.style.opacity = '1';
                    checkIcon.className = 'fas fa-check-circle absolute right-4 top-4 text-green-500 transition-opacity duration-200';
                } else if (value.length > 0) {
                    checkIcon.style.opacity = '1';
                    checkIcon.className = 'fas fa-exclamation-triangle absolute right-4 top-4 text-yellow-500 transition-opacity duration-200';
                } else {
                    checkIcon.style.opacity = '0';
                }
            });
        });
    </script>
</body>
</html>