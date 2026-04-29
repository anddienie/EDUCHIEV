@extends('layouts.app')

@section('title', 'Profil - EduChiev')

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
                    <a href="{{ route('student.achievement.history') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-history w-5"></i> <span>Riwayat Prestasi</span>
                    </a>
                    <a href="{{ route('student.leaderboard') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-trophy w-5"></i> <span>Leaderboard</span>
                    </a>
                    <a href="{{ route('student.profile') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-user w-5"></i> <span>Profil</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="max-w-4xl">
                <!-- Profile Header -->
                <div class="bg-gradient-to-r from-blue-900 to-emerald-600 text-white rounded-xl p-8 mb-8 card-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center space-x-6">
                            <img src="{{ $avatar }}" alt="{{ $name }}" class="w-32 h-32 rounded-full border-4 border-white">
                            <div>
                                <h1 class="text-4xl font-bold">{{ $name }}</h1>
                                <p class="text-blue-100 text-lg">{{ $class }}</p>
                                <p class="text-blue-200 text-sm">NISN: {{ $nisn }}</p>
                            </div>
                        </div>
                        <button class="btn-outline px-6 py-2 text-white border-white hover:bg-white hover:text-blue-900">Edit Profil</button>
                    </div>
                </div>

                <!-- Key Stats -->
                <div class="grid md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <p class="text-gray-600 text-sm">Total Poin</p>
                        <p class="text-4xl font-bold text-yellow-500 mt-2">{{ $score }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <p class="text-gray-600 text-sm">Ranking</p>
                        <p class="text-4xl font-bold text-emerald-500 mt-2">#{{ $ranking }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <p class="text-gray-600 text-sm">Prestasi Tercatat</p>
                        <p class="text-4xl font-bold text-blue-900 mt-2">{{ count($achievements) }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <p class="text-gray-600 text-sm">Badge</p>
                        <p class="text-4xl font-bold text-purple-500 mt-2">{{ count($badges) }}</p>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Left Column -->
                    <div class="md:col-span-2 space-y-8">
                        <!-- Score Breakdown -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Perincian Skor</h3>
                            <div class="space-y-4">
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-gray-700 font-medium">Akademik</span>
                                        <span class="font-bold text-gray-900">{{ $academic_score }}/2000</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="progress-bar h-4 rounded-full" style="width: {{ ($academic_score / 2000) * 100 }}%"></div>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-gray-700 font-medium">Non-Akademik</span>
                                        <span class="font-bold text-gray-900">{{ $non_academic_score }}/1000</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-4">
                                        <div class="progress-bar h-4 rounded-full" style="width: {{ ($non_academic_score / 1000) * 100 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Achievement Badges -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Achievement Badge</h3>
                            <div class="grid grid-cols-3 gap-4">
                                @foreach($badges as $badge)
                                <div class="text-center p-4 bg-gray-50 rounded-lg hover-lift transition-smooth">
                                    <div class="w-16 h-16 mx-auto bg-gradient-to-br from-yellow-300 to-yellow-500 rounded-full flex items-center justify-center mb-2">
                                        <i class="fas fa-star text-white text-2xl"></i>
                                    </div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $badge }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Recent Achievements -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Prestasi Terbaru</h3>
                            <div class="space-y-3">
                                @forelse($achievements as $achievement)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-smooth">
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $achievement->name }}</p>
                                        <p class="text-sm text-gray-600"><i class="fas fa-star mr-1"></i> +{{ $achievement->points }} poin</p>
                                    </div>
                                    <span class="text-lg font-bold text-yellow-500">{{ $achievement->points }}</span>
                                </div>
                                @empty
                                <div class="text-center py-6">
                                    <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
                                    <p class="text-gray-600">Belum ada prestasi terverifikasi</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="space-y-6">
                        <!-- Contact Info -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="font-bold text-gray-900 mb-4">Informasi Kontak</h3>
                            <div class="space-y-3 text-sm">
                                <div>
                                    <p class="text-gray-600">Email</p>
                                    <p class="font-medium text-gray-900 break-all">{{ $email }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Telepon</p>
                                    <p class="font-medium text-gray-900">{{ $phone }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="font-bold text-gray-900 mb-4">Statistik</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Total Prestasi</span>
                                    <span class="font-bold text-gray-900">{{ count($achievements) }}</span>
                                </div>
                                <div class="flex justify-between items-center border-t border-gray-200 pt-3">
                                    <span class="text-gray-600">Posisi</span>
                                    <span class="font-bold text-emerald-500">#{{ $ranking }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <button class="w-full btn-secondary py-3 rounded-lg font-medium">
                            <i class="fas fa-download mr-2"></i> Unduh Sertifikat
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
