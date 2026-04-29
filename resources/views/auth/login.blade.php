@extends('layouts.app')

@section('title', 'Masuk - EduChiev')

@section('extra-css')
<style>
    .login-container {
        background: linear-gradient(135deg, #F3F4F6 0%, #FFFFFF 100%);
        min-height: 100vh;
    }

    .hero-gradient {
        background: linear-gradient(135deg, #1E3A8A 0%, #10B981 100%);
    }

    .form-card {
        background: white;
        box-shadow: 0 20px 60px rgba(30, 58, 138, 0.1);
        border-radius: 16px;
        position: relative;
        overflow: hidden;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1E3A8A 0%, #10B981 50%, #A3E635 100%);
    }

    .input-field {
        position: relative;
    }

    .input-field input {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, rgba(31, 41, 55, 0.02) 0%, rgba(16, 185, 129, 0.02) 100%);
        border: 2px solid #E5E7EB;
    }

    .input-field input:focus {
        border-color: #1E3A8A;
        background: white;
        box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.1);
    }

    .demo-box {
        background: linear-gradient(135deg, rgba(30, 58, 138, 0.05) 0%, rgba(16, 185, 129, 0.05) 100%);
        border: 2px solid #E5E7EB;
        border-radius: 12px;
        padding: 16px;
        transition: all 0.3s ease;
    }

    .demo-box:hover {
        border-color: #1E3A8A;
        background: linear-gradient(135deg, rgba(30, 58, 138, 0.1) 0%, rgba(16, 185, 129, 0.1) 100%);
        box-shadow: 0 8px 20px rgba(30, 58, 138, 0.1);
    }

    .demo-item {
        background: white;
        padding: 10px 12px;
        border-radius: 8px;
        margin-top: 8px;
        font-size: 13px;
        font-family: 'Courier New', monospace;
        border-left: 3px solid #10B981;
    }

    .demo-item.admin {
        border-left-color: #1E3A8A;
    }

    .submit-btn {
        background: linear-gradient(135deg, #1E3A8A 0%, #15803d 100%);
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(30, 58, 138, 0.3);
    }

    .submit-btn:active {
        transform: translateY(0);
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .floating-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 16px;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .feature-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .feature-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 18px;
    }

    .brand-logo {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 24px;
        color: white;
    }

    .brand-logo i {
        font-size: 24px;
    }
</style>
@endsection

@section('content')
<div class="login-container">
    @include('components.navbar')

    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 pt-20">
        <div class="w-full max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                
                <!-- Form Side -->
                <div class="w-full mx-auto">
                    <div class="form-card p-8 md:p-10">
                        
                        <!-- Header -->
                        <div class="mb-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-emerald-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-graduation-cap text-white text-xl"></i>
                                </div>
                                <h1 class="text-2xl font-bold text-gray-900">EduChiev</h1>
                            </div>
                            <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali</h2>
                            <p class="text-gray-600">Masuk ke akun Anda untuk melanjutkan</p>
                        </div>

                        <!-- Error Alert -->
                        @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-2 border-red-200 rounded-lg px-4 py-4 flex items-start space-x-3">
                            <i class="fas fa-times-circle text-red-600 text-xl mt-0.5 flex-shrink-0"></i>
                            <div class="flex-1">
                                @foreach ($errors->all() as $error)
                                    <p class="text-red-700 text-sm">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Form -->
                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf

                            <!-- Email -->
                            <div class="input-field">
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email atau NIS</label>
                                <div class="relative">
                                    <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        value="{{ old('email') }}"
                                        required 
                                        class="w-full pl-12 pr-4 py-3 rounded-lg outline-none"
                                        placeholder="siswa@educhiev.com"
                                    >
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="input-field">
                                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password" 
                                        required 
                                        class="w-full pl-12 pr-4 py-3 rounded-lg outline-none"
                                        placeholder="••••••••"
                                    >
                                </div>
                            </div>

                            <!-- Remember & Forgot -->
                            <div class="flex items-center justify-between text-sm pt-2">
                                <label class="flex items-center space-x-2 text-gray-700 cursor-pointer hover:text-gray-900 transition">
                                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-900">
                                    <span>Ingat saya</span>
                                </label>
                                <a href="{{ route('password.request') }}" class="text-blue-900 hover:text-blue-700 font-medium transition">Lupa password?</a>
                            </div>

                            <!-- Submit Button -->
                            <button 
                                type="submit" 
                                class="submit-btn w-full py-3 font-semibold text-white text-lg rounded-lg flex items-center justify-center space-x-2 mt-8">
                                <span>Masuk Sekarang</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </form>

                        <!-- Divider -->
                        <div class="relative my-8">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white text-gray-500">atau</span>
                            </div>
                        </div>

                        <!-- Demo Accounts -->
                        <div class="demo-box">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fas fa-star text-amber-500 text-lg"></i>
                                <h3 class="font-bold text-gray-900">Akun Demo</h3>
                            </div>
                            <p class="text-gray-600 text-sm mb-2">Pilih salah satu untuk mencoba:</p>
                            
                            <div class="demo-item">
                                <div class="font-semibold text-gray-900 mb-1">👨‍🎓 Siswa</div>
                                <div class="text-gray-700">siswa@educhiev.com</div>
                                <div class="text-gray-600">password: <code class="text-xs bg-gray-100 px-2 py-1 rounded">password</code></div>
                            </div>

                            <div class="demo-item admin mt-3">
                                <div class="font-semibold text-gray-900 mb-1">👨‍💼 Admin</div>
                                <div class="text-gray-700">admin@educhiev.com</div>
                                <div class="text-gray-600">password: <code class="text-xs bg-gray-100 px-2 py-1 rounded">password</code></div>
                            </div>
                        </div>

                        <!-- Footer Link -->
                        <div class="text-center mt-8 pt-6 border-t border-gray-200">
                            <p class="text-gray-600">
                                Kembali ke <a href="{{ route('landing') }}" class="text-blue-900 hover:text-blue-700 font-semibold transition">Halaman Utama</a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Hero Side -->
                <div class="hidden lg:flex flex-col justify-center">
                    <div class="hero-gradient rounded-2xl p-12 text-white hero-content">
                        <div class="mb-12">
                            <div class="inline-flex items-center gap-3 bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 mb-8">
                                <span class="text-lg">🎯</span>
                                <span class="text-sm font-semibold">Platform Terintegrasi</span>
                            </div>
                            <h2 class="text-4xl font-bold mb-4 leading-tight">Kelola Prestasi Siswa dengan Mudah</h2>
                            <p class="text-white/80 text-lg">Tingkatkan motivasi melalui sistem pencapaian akademik dan non-akademik yang terukur</p>
                        </div>

                        <!-- Feature List -->
                        <div class="space-y-4 mb-12">
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                                <div>
                                    <h4 class="font-semibold mb-1">Verifikasi Prestasi</h4>
                                    <p class="text-white/70 text-sm">Admin dapat memverifikasi dan memberikan poin untuk setiap pencapaian</p>
                                </div>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-trophy"></i></div>
                                <div>
                                    <h4 class="font-semibold mb-1">Leaderboard Real-Time</h4>
                                    <p class="text-white/70 text-sm">Lihat peringkat siswa yang terupdate secara real-time</p>
                                </div>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                                <div>
                                    <h4 class="font-semibold mb-1">Analitik Komprehensif</h4>
                                    <p class="text-white/70 text-sm">Pantau perkembangan siswa dengan visualisasi data yang jelas</p>
                                </div>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-users"></i></div>
                                <div>
                                    <h4 class="font-semibold mb-1">Kolaborasi Tim</h4>
                                    <p class="text-white/70 text-sm">Tim IT dan guru bekerja sama dalam satu platform</p>
                                </div>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-2 gap-4 pt-8 border-t border-white/20">
                            <div>
                                <div class="text-3xl font-bold">+1000</div>
                                <p class="text-white/70 text-sm">Prestasi Tercatat</p>
                            </div>
                            <div>
                                <div class="text-3xl font-bold">250+</div>
                                <p class="text-white/70 text-sm">Siswa Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
