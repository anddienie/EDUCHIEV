@extends('layouts.app')

@section('title', 'Detail Prestasi - EduChiev')

@section('content')
<div class="bg-gray-50">
    @include('components.navbar')

    <div class="flex" style="margin-top: 64px;">
        <!-- Sidebar -->
        <div class="w-64 bg-white border-r border-gray-200 min-h-screen sticky top-16">
            <div class="p-6 space-y-8">
                <nav class="space-y-2">
                    <a href="{{ route('student.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-chart-line w-5"></i> <span>Dashboard</span>
                    </a>
                    <a href="{{ route('student.achievement.create') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-cloud-upload-alt w-5"></i> <span>Upload Prestasi</span>
                    </a>
                    <a href="{{ route('student.achievement.history') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-history w-5"></i> <span>Riwayat Prestasi</span>
                    </a>
                    <a href="{{ route('student.leaderboard') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-trophy w-5"></i> <span>Leaderboard</span>
                    </a>
                    <a href="{{ route('student.profile') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-user w-5"></i> <span>Profil</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="max-w-4xl">
                <!-- Back Button -->
                <a href="{{ route('student.achievement.history') }}" class="flex items-center space-x-2 text-blue-900 hover:text-blue-700 mb-6 font-medium">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Riwayat</span>
                </a>

                <div class="grid md:grid-cols-3 gap-6">
                    <!-- Main Info -->
                    <div class="md:col-span-2">
                        <!-- Status Card -->
                        <div class="bg-white rounded-xl p-6 card-shadow mb-6">
                            <div class="flex items-center justify-between mb-4">
                                <h1 class="text-3xl font-bold text-gray-900">{{ $achievement['name'] }}</h1>
                                <span class="badge-{{ $achievement['status'] }} px-4 py-2 rounded-full font-medium text-lg">
                                    @if($achievement['status'] === 'pending')
                                        ⏳ Menunggu Verifikasi
                                    @elseif($achievement['status'] === 'verified')
                                        ✓ Terverifikasi
                                    @else
                                        ✗ Ditolak
                                    @endif
                                </span>
                            </div>

                            <div class="grid grid-cols-4 gap-4 pt-6 border-t border-gray-200">
                                <div>
                                    <p class="text-gray-600 text-sm">Kategori</p>
                                    <p class="font-bold text-gray-900">{{ $achievement['category'] }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Tanggal</p>
                                    <p class="font-bold text-gray-900">{{ $achievement['date'] }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Poin</p>
                                    <p class="font-bold text-yellow-500 text-xl">+{{ $achievement['points'] }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm">Organisasi</p>
                                    <p class="font-bold text-gray-900 text-sm">{{ $achievement['organization'] }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="bg-white rounded-xl p-6 card-shadow mb-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Deskripsi</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $achievement['description'] }}</p>
                        </div>

                        <!-- Document -->
                        <div class="bg-white rounded-xl p-6 card-shadow mb-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Dokumen Pendukung</h3>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                                <i class="fas fa-file-pdf text-5xl text-red-500 mb-3"></i>
                                <p class="font-medium text-gray-900">{{ $achievement['file'] }}</p>
                                <button class="mt-4 btn-secondary px-6 py-2 text-sm">Unduh File</button>
                            </div>
                        </div>

                        <!-- Verification Info -->
                        @if($achievement['status'] === 'verified')
                        <div class="bg-emerald-50 border-2 border-emerald-200 rounded-xl p-6">
                            <h3 class="font-bold text-emerald-900 mb-4"><i class="fas fa-check-circle mr-2"></i> Informasi Verifikasi</h3>
                            <div class="grid grid-cols-2 gap-4 text-sm text-emerald-900">
                                <div>
                                    <p class="text-gray-600">Diverifikasi pada</p>
                                    <p class="font-semibold">{{ $achievement['verified_at'] }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Oleh</p>
                                    <p class="font-semibold">{{ $achievement['verified_by'] }}</p>
                                </div>
                            </div>
                            <div class="mt-4 p-3 bg-white rounded">
                                <p class="text-sm text-gray-600">Catatan Admin:</p>
                                <p class="font-medium text-gray-900">{{ $achievement['notes'] }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Sidebar -->
                    <div>
                        <!-- Quick Info -->
                        <div class="bg-white rounded-xl p-6 card-shadow sticky top-24">
                            <h3 class="font-bold text-gray-900 mb-4">Ringkasan</h3>
                            
                            <div class="space-y-4">
                                <div class="p-3 bg-yellow-50 rounded-lg">
                                    <p class="text-xs text-yellow-700">Poin Ditambahkan</p>
                                    <p class="text-2xl font-bold text-yellow-500">+{{ $achievement['points'] }}</p>
                                </div>

                                <div class="p-3 bg-blue-50 rounded-lg">
                                    <p class="text-xs text-blue-700">Status</p>
                                    <p class="text-sm font-bold text-blue-900 mt-1">
                                        @if($achievement['status'] === 'pending')
                                            Sedang diproses
                                        @elseif($achievement['status'] === 'verified')
                                            Sudah ditambahkan ke skor
                                        @else
                                            Tidak diterima
                                        @endif
                                    </p>
                                </div>

                                @if($achievement['status'] === 'pending')
                                <div class="p-3 bg-blue-50 rounded-lg">
                                    <p class="text-xs text-blue-700">Estimasi</p>
                                    <p class="text-sm font-bold text-blue-900 mt-1">1-2 hari kerja</p>
                                </div>
                                @endif
                            </div>

                            <button class="w-full btn-secondary py-2 rounded-lg mt-4 text-sm">Bagikan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
