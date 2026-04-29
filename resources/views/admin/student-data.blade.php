@extends('layouts.app')

@section('title', 'Data Siswa - EduChiev')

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
                    <a href="{{ route('admin.verification.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-check-circle w-5"></i> <span>Verifikasi Prestasi</span>
                    </a>
                    <a href="{{ route('admin.student-data.index') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-users w-5"></i> <span>Data Siswa</span>
                    </a>
                    <a href="{{ route('admin.weight-settings.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-sliders-h w-5"></i> <span>Pengaturan Bobot</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="max-w-6xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center space-x-3">
                        <i class="fas fa-users text-blue-900"></i>
                        <span>Data Siswa</span>
                    </h1>
                    <p class="text-gray-600 mt-2">Lihat dan kelola data semua siswa</p>
                </div>

                <!-- Search & Filter -->
                <div class="bg-white rounded-lg p-4 mb-6 card-shadow">
                    <form method="GET" class="flex gap-2">
                        <input 
                            type="text" 
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama atau NISN..." 
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-900 focus:ring-2 focus:ring-blue-200 outline-none"
                        >
                        <button type="submit" class="px-6 py-2 bg-blue-900 text-white rounded-lg hover:bg-blue-800 font-medium transition-smooth">
                            <i class="fas fa-search mr-2"></i>Cari
                        </button>
                    </form>
                </div>

                <!-- Table -->
                <div class="bg-white rounded-xl card-shadow overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900">Nama</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900">NISN</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-900">Kelas</th>
                                <th class="px-6 py-4 text-right text-sm font-bold text-gray-900">Total Skor</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-900">Prestasi</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($students as $student)
                            <tr class="hover:bg-gray-50 transition-smooth">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-gray-900">{{ $student->name }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-600 font-mono">{{ $student->nisn }}</p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-gray-700">{{ $student->class }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="font-bold text-yellow-500">{{ $student->total_score }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 text-blue-900 rounded-full text-sm font-semibold">
                                        <i class="fas fa-trophy text-xs"></i>
                                        {{ $student->total_achievements }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.student-data.detail', $student->nisn) }}" class="text-blue-900 hover:text-blue-700 font-medium text-sm inline-flex items-center gap-1">
                                        <i class="fas fa-arrow-right text-xs"></i>Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-search text-3xl mb-2 block"></i>
                                        <p class="font-medium">Siswa tidak ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
