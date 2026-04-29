@extends('layouts.app')

@section('title', 'Riwayat Prestasi - EduChiev')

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
                <!-- Header -->
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 flex items-center space-x-3">
                            <i class="fas fa-history text-blue-900"></i>
                            <span>Riwayat Prestasi</span>
                        </h1>
                        <p class="text-gray-600 mt-2">Kelola dan pantau semua prestasi yang telah Anda unggah</p>
                    </div>
                    <a href="{{ route('student.achievement.create') }}" class="btn-primary flex items-center space-x-2">
                        <i class="fas fa-plus"></i>
                        <span>Prestasi Baru</span>
                    </a>
                </div>

                <!-- Filter -->
                <div class="bg-white rounded-lg p-4 mb-6 card-shadow">
                    <div class="flex flex-wrap gap-3">
                        <button class="px-4 py-2 bg-blue-900 text-white rounded-lg font-medium">Semua</button>
                        <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:border-blue-900 transition-smooth">Pending</button>
                        <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:border-blue-900 transition-smooth">Terverifikasi</button>
                        <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:border-blue-900 transition-smooth">Ditolak</button>
                    </div>
                </div>

                <!-- List -->
                <div class="space-y-4">
                    @forelse($achievements as $achievement)
                    <a href="{{ route('student.achievement.detail', $achievement['id']) }}" class="bg-white rounded-lg p-6 card-shadow hover-lift transition-smooth cursor-pointer">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center space-x-3 mb-2">
                                    <h3 class="font-bold text-gray-900 text-lg">{{ $achievement['name'] }}</h3>
                                    <span class="text-xs px-2 py-1 bg-gray-200 text-gray-700 rounded">{{ $achievement['category'] }}</span>
                                </div>
                                <div class="flex items-center space-x-4 text-sm text-gray-600">
                                    <span><i class="fas fa-calendar mr-1"></i> {{ $achievement['date'] }}</span>
                                    <span>ID: {{ $achievement['id'] }}</span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-yellow-500">+{{ $achievement['points'] }}</p>
                                    <p class="text-xs text-gray-600">poin</p>
                                </div>
                                <div>
                                    <span class="badge-{{ $achievement['status'] }} px-4 py-2 rounded-full text-sm font-medium">
                                        @if($achievement['status'] === 'pending')
                                            ⏳ Menunggu
                                        @elseif($achievement['status'] === 'verified')
                                            ✓ Terverifikasi
                                        @else
                                            ✗ Ditolak
                                        @endif
                                    </span>
                                </div>
                                <i class="fas fa-chevron-right text-gray-400"></i>
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="bg-white rounded-lg p-12 card-shadow text-center">
                        <i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i>
                        <p class="text-gray-600 text-lg">Belum ada prestasi</p>
                        <p class="text-gray-500 mt-2">Mulai dengan <a href="{{ route('student.achievement.create') }}" class="text-blue-900 font-medium">unggah prestasi</a> pertama Anda</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
