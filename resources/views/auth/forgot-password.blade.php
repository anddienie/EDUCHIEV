@extends('layouts.app')

@section('title', 'Lupa Password - EduChiev')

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

    .submit-btn {
        background: linear-gradient(135deg, #1E3A8A 0%, #15803d 100%);
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(30, 58, 138, 0.3);
    }

    .info-box {
        background: linear-gradient(135deg, rgba(30, 58, 138, 0.05) 0%, rgba(16, 185, 129, 0.05) 100%);
        border: 2px solid #E5E7EB;
        border-radius: 12px;
        padding: 16px;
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
                            <div class="inline-flex items-center justify-center w-14 h-14 rounded-xl bg-gradient-to-br from-blue-600 to-emerald-600 mb-6">
                                <i class="fas fa-lock text-white text-2xl"></i>
                            </div>
                            <h2 class="text-3xl font-bold text-gray-900 mb-2">Atur Ulang Password</h2>
                            <p class="text-gray-600">Tidak masalah! Kami akan mengirimkan link untuk mengatur ulang password Anda</p>
                        </div>

                        <!-- Success Message -->
                        @if (session('status'))
                        <div class="mb-6 bg-emerald-50 border-2 border-emerald-200 rounded-lg px-4 py-4 flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 text-xl mt-0.5 flex-shrink-0"></i>
                            <div class="flex-1">
                                <p class="text-emerald-700 text-sm font-medium">{{ session('status') }}</p>
                            </div>
                        </div>
                        @endif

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
                        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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
                                        autofocus
                                        class="w-full pl-12 pr-4 py-3 rounded-lg outline-none"
                                        placeholder="siswa@educhiev.com"
                                    >
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button 
                                type="submit" 
                                class="submit-btn w-full py-3 font-semibold text-white text-lg rounded-lg flex items-center justify-center space-x-2 mt-8">
                                <span>Kirim Link Reset Password</span>
                                <i class="fas fa-envelope"></i>
                            </button>
                        </form>

                        <!-- Back to Login -->
                        <div class="text-center mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('login') }}" class="text-blue-900 hover:text-blue-700 font-semibold transition inline-flex items-center space-x-2">
                                <i class="fas fa-arrow-left"></i>
                                <span>Kembali ke Login</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Hero Side -->
                <div class="hidden lg:flex flex-col justify-center">
                    <div class="hero-gradient rounded-2xl p-12 text-white">
                        <div class="mb-12">
                            <div class="inline-flex items-center gap-3 bg-white/20 backdrop-blur-sm rounded-full px-4 py-2 mb-8">
                                <span class="text-lg">🔐</span>
                                <span class="text-sm font-semibold">Keamanan Akun</span>
                            </div>
                            <h2 class="text-4xl font-bold mb-4 leading-tight">Keamanan Data Anda adalah Prioritas Kami</h2>
                            <p class="text-white/80 text-lg">Kami menjaga privasi dan keamanan informasi akun Anda dengan enkripsi tingkat tinggi</p>
                        </div>

                        <!-- Security Tips -->
                        <div class="space-y-4 mb-12">
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                                <div>
                                    <h4 class="font-semibold mb-1">Password Kuat</h4>
                                    <p class="text-white/70 text-sm">Gunakan kombinasi huruf, angka, dan simbol untuk keamanan maksimal</p>
                                </div>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-lock"></i></div>
                                <div>
                                    <h4 class="font-semibold mb-1">Enkripsi End-to-End</h4>
                                    <p class="text-white/70 text-sm">Semua data Anda dienkripsi saat transit dan disimpan dengan aman</p>
                                </div>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-bell"></i></div>
                                <div>
                                    <h4 class="font-semibold mb-1">Notifikasi Real-Time</h4>
                                    <p class="text-white/70 text-sm">Dapatkan alert jika ada akses mencurigakan ke akun Anda</p>
                                </div>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-history"></i></div>
                                <div>
                                    <h4 class="font-semibold mb-1">Riwayat Aktivitas</h4>
                                    <p class="text-white/70 text-sm">Pantau semua aktivitas login dan perubahan akun Anda</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tips -->
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 border border-white/20">
                            <h3 class="font-semibold mb-3 flex items-center gap-2">
                                <i class="fas fa-lightbulb"></i>
                                Tips Keamanan Password
                            </h3>
                            <ul class="text-white/70 text-sm space-y-2">
                                <li>✓ Jangan bagikan password ke siapa pun</li>
                                <li>✓ Ubah password secara berkala</li>
                                <li>✓ Gunakan password unik untuk setiap akun</li>
                                <li>✓ Logout setelah selesai menggunakan perangkat bersama</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection

