@extends('layouts.app')

@section('title', 'Admin Dashboard - EduChiev')

@section('content')
<div class="bg-gray-50">
    @include('components.navbar')

    <div class="flex" style="margin-top: 64px;">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r border-gray-200 min-h-screen sticky top-16">
            <div class="p-6 space-y-8">
                <div class="text-center pb-4 border-b border-gray-200">
                    <div class="w-12 h-12 bg-blue-900 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-shield-alt text-white text-lg"></i>
                    </div>
                    <p class="font-bold text-gray-900">Admin</p>
                    <p class="text-xs text-gray-600">Tim IT Sekolah</p>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-chart-line w-5"></i> <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.verification.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-check-circle w-5"></i> <span>Verifikasi Prestasi</span>
                    </a>
                    <a href="{{ route('admin.student-data.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-users w-5"></i> <span>Data Siswa</span>
                    </a>
                    <a href="{{ route('admin.weight-settings.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-sliders-h w-5"></i> <span>Pengaturan Bobot</span>
                    </a>
                </nav>

                <a href="{{ route('logout') }}" class="flex items-center space-x-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-smooth font-medium">
                    <i class="fas fa-sign-out-alt w-5"></i> <span>Logout</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="space-y-8">
                <!-- Welcome Header -->
                <div class="bg-gradient-to-r from-blue-900 to-emerald-600 text-white rounded-xl p-8">
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang, Admin! 👋</h1>
                    <p class="text-blue-100">Kelola sistem prestasi siswa dan verifikasi pengajuan</p>
                </div>

                <!-- Key Statistics -->
                <div class="grid md:grid-cols-4 gap-6">
                    <!-- Total Students -->
                    <div class="bg-white rounded-xl p-6 card-shadow hover-lift transition-smooth">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-users text-blue-500 text-3xl"></i>
                            <span class="text-xs text-gray-500">Total</span>
                        </div>
                        <p class="text-4xl font-bold text-gray-900">{{ $total_students }}</p>
                        <p class="text-sm text-gray-600 mt-2">Siswa Terdaftar</p>
                    </div>

                    <!-- Total Achievements -->
                    <div class="bg-white rounded-xl p-6 card-shadow hover-lift transition-smooth">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-trophy text-yellow-500 text-3xl"></i>
                            <span class="text-xs text-gray-500">Total</span>
                        </div>
                        <p class="text-4xl font-bold text-gray-900">{{ $total_achievements }}</p>
                        <p class="text-sm text-gray-600 mt-2">Prestasi Masuk</p>
                    </div>

                    <!-- Pending Verification -->
                    <div class="bg-white rounded-xl p-6 card-shadow hover-lift transition-smooth">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-hourglass-half text-orange-500 text-3xl"></i>
                            <span class="text-xs text-gray-500">Urgent</span>
                        </div>
                        <a href="{{ route('admin.verification.index') }}" class="text-4xl font-bold text-orange-500 hover:text-orange-600">{{ $pending_verification }}</a>
                        <p class="text-sm text-gray-600 mt-2">Menunggu Verifikasi</p>
                    </div>

                    <!-- Verified This Month -->
                    <div class="bg-white rounded-xl p-6 card-shadow hover-lift transition-smooth">
                        <div class="flex items-center justify-between mb-4">
                            <i class="fas fa-check-circle text-emerald-500 text-3xl"></i>
                            <span class="text-xs text-gray-500">Bulan Ini</span>
                        </div>
                        <p class="text-4xl font-bold text-emerald-500">{{ $verified_this_month }}</p>
                        <p class="text-sm text-gray-600 mt-2">Terverifikasi</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Recent Submissions -->
                    <div class="md:col-span-2 bg-white rounded-xl p-6 card-shadow">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-900">📋 Pengajuan Terbaru</h3>
                            <a href="{{ route('admin.verification.index') }}" class="text-blue-900 hover:text-blue-700 text-sm font-medium">Lihat Semua →</a>
                        </div>

                        <div class="space-y-3">
                            @forelse($recent_submissions as $submission)
                            <a href="{{ route('admin.verification.detail', $submission->id) }}" class="group flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-gray-100 hover:from-blue-50 hover:to-blue-100 rounded-lg transition-all duration-200 border border-gray-200 hover:border-blue-300">
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 group-hover:text-blue-900 transition-colors">{{ $submission->user->name }}</p>
                                    <p class="text-sm text-gray-600 truncate">{{ $submission->name }}</p>
                                </div>
                                <div class="text-right ml-4">
                                    <p class="text-sm text-gray-600">{{ $submission->created_at->format('d M') }}</p>
                                    <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">
                                        {{ ucfirst($submission->status) }}
                                    </span>
                                </div>
                            </a>
                            @empty
                            <div class="text-center py-8">
                                <i class="fas fa-check-circle text-5xl text-emerald-400 mb-3"></i>
                                <p class="text-gray-600 font-medium">✓ Semua prestasi sudah diverifikasi</p>
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="space-y-4">
                        <a href="{{ route('admin.verification.index') }}" class="group block bg-gradient-to-br from-orange-500 to-red-600 text-white rounded-xl p-6 hover-lift transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <div class="flex items-center justify-between mb-3">
                                <i class="fas fa-check-circle text-3xl"></i>
                                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-bold">{{ $pending_verification }} BARU</span>
                            </div>
                            <h3 class="font-bold text-lg mb-1">Verifikasi Prestasi</h3>
                            <p class="text-sm text-orange-100">Proses pengajuan siswa</p>
                        </a>

                        <a href="{{ route('admin.student-data.index') }}" class="group block bg-gradient-to-br from-blue-600 to-blue-800 text-white rounded-xl p-6 hover-lift transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <div class="flex items-center justify-between mb-3">
                                <i class="fas fa-users text-3xl"></i>
                                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-bold">{{ $total_students }}</span>
                            </div>
                            <h3 class="font-bold text-lg mb-1">Data Siswa</h3>
                            <p class="text-sm text-blue-100">Kelola data siswa</p>
                        </a>

                        <a href="{{ route('admin.weight-settings.index') }}" class="group block bg-gradient-to-br from-purple-600 to-purple-800 text-white rounded-xl p-6 hover-lift transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <div class="flex items-center justify-between mb-3">
                                <i class="fas fa-sliders-h text-3xl"></i>
                                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-bold">⚙️</span>
                            </div>
                            <h3 class="font-bold text-lg mb-1">Pengaturan Bobot</h3>
                            <p class="text-sm text-purple-100">Atur poin akademik</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
