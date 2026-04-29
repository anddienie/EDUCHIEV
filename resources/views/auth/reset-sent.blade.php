@extends('layouts.app')

@section('title', 'Reset Terkirim - EduChiev')

@section('extra-css')
<style>
    .login-container {
        background: linear-gradient(135deg, #F3F4F6 0%, #FFFFFF 100%);
        min-height: 100vh;
    }

    .success-card {
        background: white;
        box-shadow: 0 20px 60px rgba(30, 58, 138, 0.1);
        border-radius: 16px;
        position: relative;
        overflow: hidden;
    }

    .success-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #10B981 0%, #A3E635 100%);
    }

    .success-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: scaleIn 0.5s ease-out;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0.8);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .step-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid #E5E7EB;
    }

    .step-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .step-number {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #1E3A8A 0%, #10B981 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
        margin-right: 12px;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')
<div class="login-container">
    @include('components.navbar')

    <div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 pt-20 pb-12">
        <div class="w-full max-w-2xl">
            
            <div class="success-card p-8 md:p-12 text-center">
                
                <!-- Success Icon -->
                <div class="flex justify-center mb-8">
                    <div class="success-icon">
                        <i class="fas fa-check text-white text-4xl"></i>
                    </div>
                </div>

                <!-- Header -->
                <h1 class="text-4xl font-bold text-gray-900 mb-3">Sukses!</h1>
                <p class="text-lg text-gray-600 mb-2">Link reset password telah kami kirimkan</p>
                <div class="inline-block bg-emerald-50 rounded-lg px-4 py-2 mb-8">
                    <p class="text-emerald-900 font-semibold text-center break-all">{{ $email }}</p>
                </div>

                <!-- Instructions Box -->
                <div class="bg-gradient-to-br from-blue-50 to-emerald-50 border-2 border-blue-100 rounded-xl p-8 mb-8 text-left">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="fas fa-list-check text-blue-900"></i>
                        Langkah Selanjutnya
                    </h3>
                    
                    <div class="space-y-0">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="text-left">
                                <h4 class="font-semibold text-gray-900 mb-1">Buka Email Anda</h4>
                                <p class="text-gray-600 text-sm">Periksa inbox Anda untuk email dari EduChiev. Jika tidak terlihat, cek folder Spam atau Promosi.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="text-left">
                                <h4 class="font-semibold text-gray-900 mb-1">Klik Link Reset</h4>
                                <p class="text-gray-600 text-sm">Buka email dan klik tombol "Reset Password" atau link yang kami sediakan.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="text-left">
                                <h4 class="font-semibold text-gray-900 mb-1">Buat Password Baru</h4>
                                <p class="text-gray-600 text-sm">Masukkan password baru yang kuat dan mudah diingat. Pastikan berbeda dengan password lama.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">4</div>
                            <div class="text-left">
                                <h4 class="font-semibold text-gray-900 mb-1">Login Kembali</h4>
                                <p class="text-gray-600 text-sm">Gunakan email dan password baru Anda untuk login ke akun EduChiev.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <div class="bg-amber-50 border-2 border-amber-200 rounded-lg p-4 text-left">
                        <h4 class="font-semibold text-amber-900 mb-2 flex items-center gap-2">
                            <i class="fas fa-clock"></i>
                            Waktu Terbatas
                        </h4>
                        <p class="text-amber-800 text-sm">Link reset akan berlaku selama 24 jam. Segera selesaikan proses reset jika Anda ingin mengubah password.</p>
                    </div>

                    <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-4 text-left">
                        <h4 class="font-semibold text-blue-900 mb-2 flex items-center gap-2">
                            <i class="fas fa-envelope"></i>
                            Email Tidak Terima?
                        </h4>
                        <p class="text-blue-800 text-sm">Periksa folder Spam atau Promosi. Jika tetap tidak ada, hubungi admin sekolah.</p>
                    </div>
                </div>

                <!-- Back Button -->
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-900 to-emerald-600 hover:from-blue-800 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all duration-300 hover:shadow-lg">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Login</span>
                </a>

                <!-- Security Note -->
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <p class="text-gray-600 text-sm flex items-center justify-center gap-2">
                        <i class="fas fa-shield-alt text-green-600"></i>
                        <span>Email password reset dijaga dengan keamanan tingkat tinggi. Jangan bagikan link ini ke orang lain.</span>
                    </p>
                </div>
            </div>

        </div>
    </div>

    @include('components.footer')
</div>
@endsection

