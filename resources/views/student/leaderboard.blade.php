@extends('layouts.app')

@section('title', 'Leaderboard - EduChiev')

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
                    <a href="{{ route('student.leaderboard') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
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
            <div class="max-w-5xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center space-x-3">
                        <i class="fas fa-trophy text-yellow-500"></i>
                        <span>Leaderboard</span>
                    </h1>
                    <p class="text-gray-600 mt-2">Lihat peringkat siswa berdasarkan total poin prestasi</p>
                </div>

                <!-- Categories Filter -->
                <div class="bg-white rounded-lg p-4 mb-6 card-shadow">
                    <div class="flex flex-wrap gap-3">
                        <button class="px-4 py-2 bg-blue-900 text-white rounded-lg font-medium">Semua Kategori</button>
                        <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:border-blue-900 transition-smooth">Akademik</button>
                        <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:border-blue-900 transition-smooth">Non-Akademik</button>
                    </div>
                </div>

                <!-- Top 3 Highlight -->
                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    <!-- 2nd Place -->
                    <div class="relative">
                        <div class="bg-white rounded-xl p-6 card-shadow text-center">
                            <div class="absolute -top-3 -left-2 w-12 h-12 bg-silver rounded-full flex items-center justify-center text-2xl font-bold">
                                <span style="color: #C0C0C0;">🥈</span>
                            </div>
                            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Muhammad" alt="2nd" class="w-20 h-20 rounded-full mx-auto mb-3">
                            <p class="text-2xl font-bold text-gray-900">{{ $leaderboard[1]['name'] ?? 'N/A' }}</p>
                            <p class="text-gray-600 text-sm">{{ $leaderboard[1]['class'] ?? '' }}</p>
                            <p class="text-3xl font-bold text-yellow-500 mt-3">{{ $leaderboard[1]['score'] ?? 0 }}</p>
                        </div>
                    </div>

                    <!-- 1st Place -->
                    <div class="relative -mt-4">
                        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl p-8 card-shadow text-center border-2 border-yellow-400">
                            <div class="absolute -top-4 left-1/2 -translate-x-1/2 text-5xl">🏆</div>
                            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Siti" alt="1st" class="w-24 h-24 rounded-full mx-auto mb-3 mt-4 border-4 border-yellow-400">
                            <p class="text-2xl font-bold text-gray-900">{{ $leaderboard[0]['name'] ?? 'N/A' }}</p>
                            <p class="text-gray-600 text-sm">{{ $leaderboard[0]['class'] ?? '' }}</p>
                            <p class="text-4xl font-bold text-yellow-500 mt-3">{{ $leaderboard[0]['score'] ?? 0 }}</p>
                        </div>
                    </div>

                    <!-- 3rd Place -->
                    <div class="relative">
                        <div class="bg-white rounded-xl p-6 card-shadow text-center">
                            <div class="absolute -top-3 -right-2 w-12 h-12 bg-orange-400 rounded-full flex items-center justify-center text-2xl font-bold">
                                <span>🥉</span>
                            </div>
                            <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=Dewi" alt="3rd" class="w-20 h-20 rounded-full mx-auto mb-3">
                            <p class="text-2xl font-bold text-gray-900">{{ $leaderboard[2]['name'] ?? 'N/A' }}</p>
                            <p class="text-gray-600 text-sm">{{ $leaderboard[2]['class'] ?? '' }}</p>
                            <p class="text-3xl font-bold text-yellow-500 mt-3">{{ $leaderboard[2]['score'] ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <!-- Full List -->
                <div class="bg-white rounded-xl card-shadow overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900">Ranking</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900">Nama</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900">Kelas</th>
                                <th class="px-6 py-4 text-right text-sm font-bold text-gray-900">Poin</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody divide-y divide-gray-200>
                            @foreach($leaderboard as $student)
                            <tr class="hover:bg-gray-50 transition-smooth">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xl">{{ $student['rank'] === 1 ? '🏆' : ($student['rank'] === 2 ? '🥈' : ($student['rank'] === 3 ? '🥉' : '')) }}</span>
                                        <span class="font-bold text-gray-900">#{{ $student['rank'] }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ $student['nisn'] }}" alt="Avatar" class="w-10 h-10 rounded-full">
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $student['name'] }}</p>
                                            <p class="text-xs text-gray-600">{{ $student['nisn'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $student['class'] }}</td>
                                <td class="px-6 py-4 text-right">
                                    <span class="font-bold text-yellow-500 text-lg">{{ $student['score'] }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('student.profile.view', $student['nisn']) }}" class="text-blue-900 hover:text-blue-700 font-medium text-sm">
                                        Lihat Profil
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination & Info -->
                <div class="mt-6 text-center text-gray-600">
                    <p>Menampilkan top 10 siswa • <a href="#" class="text-blue-900 font-medium">Muat lebih banyak</a></p>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
