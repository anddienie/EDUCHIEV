@extends('layouts.app')

@section('title', 'Detail Siswa - EduChiev')

@section('content')
<div class="bg-gray-50">
    @include('components.navbar')

    <div class="flex" style="margin-top: 64px;">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r border-gray-200 min-h-screen sticky top-16">
            <div class="p-6 space-y-8">
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-chart-line w-5"></i> <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.student-data.index') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-users w-5"></i> <span>Data Siswa</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="max-w-6xl">
                <!-- Back Button -->
                <a href="{{ route('admin.student-data.index') }}" class="flex items-center space-x-2 text-blue-900 hover:text-blue-700 mb-6 font-medium">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Data Siswa</span>
                </a>

                <!-- Profile Header -->
                <div class="bg-white rounded-xl p-8 card-shadow mb-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-6">
                            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ $nisn }}" alt="Avatar" class="w-24 h-24 rounded-full">
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900">{{ $name }}</h1>
                                <p class="text-gray-600">NISN: {{ $nisn }}</p>
                                <p class="text-gray-600">Kelas: {{ $class }}</p>
                                <div class="mt-3 flex items-center space-x-2">
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-900 rounded-full font-bold text-sm">Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Key Metrics -->
                <div class="grid md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <p class="text-gray-600 text-sm">Total Skor</p>
                        <p class="text-3xl font-bold text-yellow-500 mt-2">{{ $total_score }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <p class="text-gray-600 text-sm">Skor Akademik</p>
                        <p class="text-3xl font-bold text-blue-900 mt-2">{{ $academic_score }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <p class="text-gray-600 text-sm">Skor Non-Akademik</p>
                        <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $non_academic_score }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <p class="text-gray-600 text-sm">Ranking</p>
                        <p class="text-3xl font-bold text-purple-600 mt-2">#{{ $ranking }}</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Left Column -->
                    <div class="md:col-span-2 space-y-8">
                        <!-- Score Breakdown -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Perincian Skor</h3>
                            
                            <div class="space-y-6">
                                <div>
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="font-medium text-gray-700">Akademik</span>
                                        <span class="font-bold text-gray-900">{{ $academic_score }}/2000</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="progress-bar h-4 rounded-full" style="width: {{ ($academic_score / 2000) * 100 }}%"></div>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-2">{{ ($academic_score / 2000) * 100 | round(1) }}% dari target</p>
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="font-medium text-gray-700">Non-Akademik</span>
                                        <span class="font-bold text-gray-900">{{ $non_academic_score }}/1000</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="progress-bar h-4 rounded-full" style="width: {{ ($non_academic_score / 1000) * 100 }}%"></div>
                                    </div>
                                    <p class="text-xs text-gray-600 mt-2">{{ ($non_academic_score / 1000) * 100 | round(1) }}% dari target</p>
                                </div>
                            </div>
                        </div>

                        <!-- Achievement Summary -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Ringkasan Prestasi</h3>
                            
                            <div class="grid grid-cols-3 gap-4">
                                <div class="text-center p-4 bg-blue-50 rounded-lg">
                                    <p class="text-2xl font-bold text-blue-900">{{ $total_achievements }}</p>
                                    <p class="text-xs text-blue-700 mt-1">Total Prestasi</p>
                                </div>
                                <div class="text-center p-4 bg-emerald-50 rounded-lg">
                                    <p class="text-2xl font-bold text-emerald-600">{{ $verified_achievements }}</p>
                                    <p class="text-xs text-emerald-700 mt-1">Terverifikasi</p>
                                </div>
                                <div class="text-center p-4 bg-orange-50 rounded-lg">
                                    <p class="text-2xl font-bold text-orange-600">{{ $pending_achievements }}</p>
                                    <p class="text-xs text-orange-700 mt-1">Pending</p>
                                </div>
                            </div>
                        </div>

                        <!-- Email & Contact -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Kontak</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <p class="text-sm text-gray-600">Email</p>
                                    <p class="font-medium text-gray-900 break-all">admin@sekolah.com</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Telepon</p>
                                    <p class="font-medium text-gray-900">+62-812-3456-789</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="space-y-6">
                        <!-- Status Card -->
                        <div class="bg-gradient-to-br from-emerald-50 to-green-100 rounded-xl p-6 card-shadow">
                            <h3 class="font-bold text-emerald-900 mb-4">Status</h3>
                            <div class="space-y-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-check-circle text-emerald-600"></i>
                                    <span class="text-emerald-900 text-sm">Akun Aktif</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-star text-yellow-500"></i>
                                    <span class="text-emerald-900 text-sm">Ranking {{ $ranking }}</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-trophy text-purple-500"></i>
                                    <span class="text-emerald-900 text-sm">{{ $verified_achievements }} Prestasi</span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Action -->
                        <button class="w-full bg-blue-900 text-white py-3 rounded-xl font-medium hover:bg-blue-800 transition-smooth flex items-center justify-center space-x-2">
                            <i class="fas fa-edit"></i>
                            <span>Edit Data</span>
                        </button>

                        <button class="w-full border-2 border-gray-300 text-gray-700 py-3 rounded-xl font-medium hover:border-blue-900 transition-smooth flex items-center justify-center space-x-2">
                            <i class="fas fa-history"></i>
                            <span>Riwayat Log</span>
                        </button>

                        <!-- Statistics -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="font-bold text-gray-900 mb-4">Statistik</h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Bergabung</span>
                                    <span class="font-medium">2024</span>
                                </div>
                                <div class="flex justify-between items-center border-t border-gray-200 pt-3">
                                    <span class="text-gray-600">Aktivitas</span>
                                    <span class="font-medium text-emerald-600">Aktif</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Anniversary</span>
                                    <span class="font-medium">2 bulan</span>
                                </div>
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
