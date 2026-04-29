@extends('layouts.app')

@section('title', 'Dashboard Siswa - EduChiev')

@section('content')
<div class="bg-gray-50">
    @include('components.navbar')

    <div class="flex" style="margin-top: 64px;">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r border-gray-200 min-h-screen sticky top-16">
            <div class="p-6 space-y-8">
                <!-- Student Info -->
                <div class="text-center">
                    <img src="{{ $avatar }}" alt="{{ $name }}" class="w-16 h-16 rounded-full mx-auto mb-3">
                    <h3 class="font-bold text-gray-900">{{ $name }}</h3>
                    <p class="text-sm text-gray-600">{{ $nisn }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $class }}</p>
                </div>

                <!-- Menu -->
                <nav class="space-y-2">
                    <a href="{{ route('student.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('student.achievement.create') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-smooth">
                        <i class="fas fa-cloud-upload-alt w-5"></i>
                        <span>Upload Prestasi</span>
                    </a>
                    <a href="{{ route('student.achievement.history') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-smooth">
                        <i class="fas fa-history w-5"></i>
                        <span>Riwayat Prestasi</span>
                    </a>
                    <a href="{{ route('student.leaderboard') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-smooth">
                        <i class="fas fa-trophy w-5"></i>
                        <span>Leaderboard</span>
                    </a>
                    <a href="{{ route('student.profile') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-smooth">
                        <i class="fas fa-user w-5"></i>
                        <span>Profil</span>
                    </a>
                </nav>

                <!-- Logout -->
                <a href="{{ route('logout') }}" class="flex items-center space-x-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-smooth font-medium">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <div class="p-8 space-y-8">
                <!-- Welcome Header -->
                <div class="bg-gradient-to-r from-blue-900 to-emerald-600 text-white rounded-xl p-8">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ $name }}! 👋</h1>
                            <p class="text-blue-100">Pantau prestasi dan ranking Anda di sini</p>
                        </div>
                        <i class="fas fa-sparkles text-5xl opacity-30"></i>
                    </div>
                </div>

                <!-- Key Metrics -->
                <div class="grid md:grid-cols-4 gap-6">
                    <!-- Total Score -->
                    <div class="bg-white rounded-xl p-6 card-shadow hover-lift transition-smooth">
                        <div class="flex items-center justify-between mb-3">
                            <i class="fas fa-star text-yellow-500 text-2xl"></i>
                            <span class="text-xs text-gray-500">Total</span>
                        </div>
                        <p class="text-3xl font-bold text-gray-900">{{ $total_score }}</p>
                        <p class="text-sm text-gray-600 mt-1">Poin Prestasi</p>
                    </div>

                    <!-- Ranking -->
                    <div class="bg-white rounded-xl p-6 card-shadow hover-lift transition-smooth">
                        <div class="flex items-center justify-between mb-3">
                            <i class="fas fa-medal text-emerald-500 text-2xl"></i>
                            <span class="text-xs text-gray-500">Posisi</span>
                        </div>
                        <p class="text-3xl font-bold text-gray-900">#{{ $ranking }}</p>
                        <p class="text-sm text-gray-600 mt-1">Ranking Sekolah</p>
                    </div>

                    <!-- Top 10 Info -->
                    <div class="bg-white rounded-xl p-6 card-shadow hover-lift transition-smooth">
                        <div class="flex items-center justify-between mb-3">
                            <i class="fas fa-arrow-up text-blue-500 text-2xl"></i>
                            <span class="text-xs text-gray-500">Target</span>
                        </div>
                        <p class="text-3xl font-bold text-gray-900">+{{ $top_10_threshold }}</p>
                        <p class="text-sm text-gray-600 mt-1">Poin ke Top 10</p>
                    </div>

                    <!-- Progress Badge -->
                    <div class="bg-white rounded-xl p-6 card-shadow hover-lift transition-smooth">
                        <div class="flex items-center justify-between mb-3">
                            <i class="fas fa-fire text-red-500 text-2xl"></i>
                            <span class="text-xs text-gray-500">Konsistensi</span>
                        </div>
                        <p class="text-3xl font-bold text-gray-900">{{ rand(5, 9) }}</p>
                        <p class="text-sm text-gray-600 mt-1">Hari Aktif</p>
                    </div>
                </div>

                <!-- Progress Section -->
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Academic Progress -->
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-900 text-lg">Prestasi Akademik</h3>
                            <i class="fas fa-book text-blue-500 text-2xl"></i>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-600">Progress</span>
                                <span class="text-sm font-bold text-gray-900">{{ $academic_progress }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="progress-bar h-3 rounded-full" style="width: {{ $academic_progress }}%"></div>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-3">Target: 100 poin</p>
                    </div>

                    <!-- Non-Academic Progress -->
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-gray-900 text-lg">Prestasi Non-Akademik</h3>
                            <i class="fas fa-palette text-emerald-500 text-2xl"></i>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-gray-600">Progress</span>
                                <span class="text-sm font-bold text-gray-900">{{ $non_academic_progress }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="progress-bar h-3 rounded-full" style="width: {{ $non_academic_progress }}%"></div>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-3">Target: 100 poin</p>
                    </div>
                </div>

                <!-- Recent Achievements -->
                <div class="bg-white rounded-xl p-6 card-shadow">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">Prestasi Terbaru</h3>
                        <a href="{{ route('student.achievement.history') }}" class="text-blue-900 hover:text-blue-700 text-sm font-medium flex items-center space-x-1">
                            <span>Lihat Semua</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="space-y-3">
                        @forelse($recent_achievements as $achievement)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-smooth">
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900">{{ $achievement['name'] }}</h4>
                                <p class="text-sm text-gray-600">{{ $achievement['category'] }} • {{ $achievement['date'] }}</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="text-lg font-bold text-yellow-500">+{{ $achievement['points'] }}</span>
                                <span class="badge-{{ $achievement['status'] }} px-3 py-1 rounded-full text-xs font-medium">
                                    {{ ucfirst($achievement['status']) }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-600">Belum ada prestasi. <a href="{{ route('student.achievement.create') }}" class="text-blue-900 font-medium">Unggah sekarang</a></p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid md:grid-cols-2 gap-6">
                    <a href="{{ route('student.achievement.create') }}" class="bg-gradient-to-br from-blue-900 to-blue-700 text-white rounded-xl p-6 hover-lift transition-smooth">
                        <i class="fas fa-cloud-upload-alt text-3xl mb-3"></i>
                        <h3 class="font-bold text-lg">Unggah Prestasi Baru</h3>
                        <p class="text-sm text-blue-100 mt-1">Bagikan pencapaian Anda</p>
                    </a>

                    <a href="{{ route('student.leaderboard') }}" class="bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-xl p-6 hover-lift transition-smooth">
                        <i class="fas fa-trophy text-3xl mb-3"></i>
                        <h3 class="font-bold text-lg">Lihat Leaderboard</h3>
                        <p class="text-sm text-emerald-100 mt-1">Lihat ranking siswa lain</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
