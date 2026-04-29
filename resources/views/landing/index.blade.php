@extends('layouts.app')

@section('title', 'Beranda - EduChiev')

@section('content')
<div class="min-h-screen bg-gray-50">
    @include('components.navbar')

    <!-- Hero Section -->
    <section class="pt-20 pb-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-blue-900 via-blue-800 to-emerald-600 text-white">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <h1 class="text-5xl font-bold leading-tight">Platform Prestasi Siswa Terintegrasi</h1>
                    <p class="text-xl text-blue-100">EduChiev menggabungkan pencapaian akademik dan non-akademik dalam satu dashboard yang mudah digunakan untuk meningkatkan motivasi siswa.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('login') }}" class="btn-primary bg-white text-blue-900">Masuk Sekarang</a>
                        <button class="px-6 py-3 border-2 border-white text-white rounded-lg font-medium hover-lift transition-smooth">Coba Demo</button>
                    </div>
                </div>
                <div class="hidden md:flex items-center justify-center">
                    <div class="relative w-full h-96">
                        <div class="absolute inset-0 bg-white rounded-3xl opacity-10 blur-3xl"></div>
                        <div class="relative h-full flex items-center justify-center">
                            <i class="fas fa-chart-line text-white text-9xl opacity-30"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Fitur Utama EduChiev</h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">Sistem terintegrasi yang dirancang untuk memaksimalkan potensi siswa dengan dashboard, verifikasi, dan leaderboard interaktif.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-xl p-8 card-shadow hover-lift transition-smooth">
                    <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-dashboard text-blue-900 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Dashboard Lengkap</h3>
                    <p class="text-gray-600">Pantau skor total, ranking, dan progress akademik & non-akademik dalam satu tampilan yang intuitif.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white rounded-xl p-8 card-shadow hover-lift transition-smooth">
                    <div class="w-14 h-14 bg-emerald-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-upload text-emerald-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Unggah Prestasi</h3>
                    <p class="text-gray-600">Kirimkan prestasi akademik maupun non-akademik dengan mudah. Admin akan memverifikasi dalam hitungan jam.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white rounded-xl p-8 card-shadow hover-lift transition-smooth">
                    <div class="w-14 h-14 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-list text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Leaderboard Transparan</h3>
                    <p class="text-gray-600">Lihat ranking top 10 siswa dengan filter kategori. Motivasi diri dengan membandingkan pencapaian antar siswa.</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white rounded-xl p-8 card-shadow hover-lift transition-smooth">
                    <div class="w-14 h-14 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-user-circle text-blue-900 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Profil Siswa</h3>
                    <p class="text-gray-600">Lihat detail prestasi, badge achievement, dan statistik performa siswa secara menyeluruh.</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white rounded-xl p-8 card-shadow hover-lift transition-smooth">
                    <div class="w-14 h-14 bg-emerald-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-check-circle text-emerald-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Sistem Verifikasi</h3>
                    <p class="text-gray-600">Admin dapat memverifikasi, menolak, atau memberikan catatan pada setiap prestasi yang dikirim.</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white rounded-xl p-8 card-shadow hover-lift transition-smooth">
                    <div class="w-14 h-14 bg-yellow-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-sliders-h text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pengaturan Bobot</h3>
                    <p class="text-gray-600">Admin dapat mengatur persentase bobot akademik dan non-akademik sesuai kebijakan sekolah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Two Roles Section -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-4xl font-bold text-gray-900 text-center mb-12">Dua Peran dalam Sistem</h2>

            <div class="grid md:grid-cols-2 gap-12">
                <!-- Student Role -->
                <div class="bg-gradient-to-br from-blue-50 to-emerald-50 rounded-xl p-8 border-2 border-blue-200">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-blue-900 rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Siswa</h3>
                    </div>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Lihat dashboard dengan skor total & ranking</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Unggah prestasi akademik & non-akademik</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Pantau riwayat prestasi & status verifikasi</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Lihat leaderboard & profil siswa lain</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Kelola profil pribadi & lihat achievement badge</span>
                        </li>
                    </ul>
                </div>

                <!-- Admin Role -->
                <div class="bg-gradient-to-br from-blue-50 to-emerald-50 rounded-xl p-8 border-2 border-emerald-200">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-emerald-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shield-alt text-white text-xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900">Admin (Tim IT)</h3>
                    </div>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Dashboard statistik keseluruhan sistem</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Verifikasi & tolak pengajuan prestasi siswa</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Lihat data & performa seluruh siswa</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Kelola leaderboard & data siswa</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                            <span>Atur bobot akademik vs non-akademik</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-4xl font-bold text-gray-900 text-center mb-8">Tentang EduChiev</h2>
            
            <div class="bg-white rounded-xl card-shadow p-8 space-y-6 text-gray-700">
                <p class="text-lg leading-relaxed">
                    <strong>EduChiev</strong> adalah platform internal sekolah yang dirancang untuk mengintegrasikan pencapaian akademik dan non-akademik siswa dalam satu sistem yang terukur dan transparan.
                </p>

                <h3 class="text-2xl font-bold text-gray-900">Visi & Misi</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h4 class="font-bold text-blue-900 mb-3"><i class="fas fa-bullseye mr-2"></i> Visi</h4>
                        <p>Membangun budaya kompetisi yang sehat dan meningkatkan motivasi siswa melalui sistem prestasi yang transparan dan terukur.</p>
                    </div>
                    <div class="bg-emerald-50 p-6 rounded-lg">
                        <h4 class="font-bold text-emerald-700 mb-3"><i class="fas fa-target mr-2"></i> Misi</h4>
                        <p>Menyediakan platform terpadu yang memudahkan siswa mengunggah prestasi dan admin memverifikasi dengan sistem bobot yang fleksibel.</p>
                    </div>
                </div>

                <h3 class="text-2xl font-bold text-gray-900">Keuntungan Menggunakan EduChiev</h3>
                <ul class="grid md:grid-cols-2 gap-4">
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-star text-yellow-500 mt-1"></i>
                        <span><strong>Transparansi</strong> - Setiap siswa bisa melihat ranking dan performa siswa lain</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-star text-yellow-500 mt-1"></i>
                        <span><strong>Motivasi</strong> - Kompetisi sehat mendorong siswa lebih berprestasi</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-star text-yellow-500 mt-1"></i>
                        <span><strong>Data-driven</strong> - Keputusan yang objektif berbasis data terukur</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-star text-yellow-500 mt-1"></i>
                        <span><strong>Efisiensi</strong> - Menggantikan proses verifikasi manual yang memakan waktu</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-star text-yellow-500 mt-1"></i>
                        <span><strong>Fleksibilitas</strong> - Bobot akademik dan non-akademik dapat disesuaikan</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-star text-yellow-500 mt-1"></i>
                        <span><strong>Reputasi</strong> - Meningkatkan citra sekolah dengan sistem modern</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-blue-900 to-emerald-600 text-white">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            <h2 class="text-4xl font-bold">Siap untuk Mulai?</h2>
            <p class="text-xl text-blue-100">Bergabunglah dengan ribuan siswa yang telah menggunakan EduChiev untuk meningkatkan prestasi mereka.</p>
            <a href="{{ route('login') }}" class="inline-block px-8 py-4 bg-white text-blue-900 rounded-lg font-bold text-lg hover-lift transition-smooth">
                Masuk Ke Akun Saya
            </a>
        </div>
    </section>

    @include('components.footer')
</div>
@endsection
