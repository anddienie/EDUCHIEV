@extends('layouts.app')

@section('title', 'Verifikasi Prestasi - EduChiev')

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
                    <a href="{{ route('admin.verification.index') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-check-circle w-5"></i> <span>Verifikasi Prestasi</span>
                    </a>
                    <a href="{{ route('admin.student-data.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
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
                        <i class="fas fa-check-circle text-blue-900"></i>
                        <span>Verifikasi Prestasi</span>
                    </h1>
                    <p class="text-gray-600 mt-2">Kelola pengajuan prestasi siswa</p>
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

                <!-- Table -->
                <div class="bg-white rounded-xl card-shadow overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900">Siswa</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900">Prestasi</th>
                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-900">Kategori</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-900">Tanggal Masuk</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-900">Status</th>
                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody divide-y divide-gray-200>
                            @forelse($achievements as $achievement)
                            <tr class="hover:bg-gray-50 transition-smooth">
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-bold text-gray-900">{{ $achievement['student'] }}</p>
                                        <p class="text-xs text-gray-600">{{ $achievement['nisn'] }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-900">{{ $achievement['achievement'] }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs px-2 py-1 bg-blue-100 text-blue-900 rounded">{{ $achievement['category'] }}</span>
                                </td>
                                <td class="px-6 py-4 text-center text-gray-600 text-sm">{{ $achievement['date'] }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="badge-{{ $achievement['status'] }} px-3 py-1 rounded-full text-xs font-medium">
                                        @if($achievement['status'] === 'pending')
                                            ⏳ Pending
                                        @elseif($achievement['status'] === 'verified')
                                            ✓ Verified
                                        @else
                                            ✗ Rejected
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.verification.detail', $achievement['id']) }}" class="text-blue-900 hover:text-blue-700 font-medium text-sm">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <i class="fas fa-inbox text-4xl text-gray-300 mb-3 block"></i>
                                    <p class="text-gray-600">Tidak ada data</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6 text-center text-gray-600 text-sm">
                    <p>Menampilkan 1-5 dari 45 • <a href="#" class="text-blue-900 font-medium">Muat lebih banyak</a></p>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>
@endsection
