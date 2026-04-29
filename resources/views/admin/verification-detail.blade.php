@extends('layouts.app')

@section('title', 'Detail Verifikasi - EduChiev')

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
                <!-- Back Button -->
                <a href="{{ route('admin.verification.index') }}" class="flex items-center space-x-2 text-blue-900 hover:text-blue-700 mb-6 font-medium">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Verifikasi</span>
                </a>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Main Content -->
                    <div class="md:col-span-2 space-y-6">
                        <!-- Student Info Card -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Siswa</h3>
                            <div class="flex items-center space-x-4">
                                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ $nisn }}" alt="Avatar" class="w-16 h-16 rounded-full">
                                <div>
                                    <p class="font-bold text-gray-900">{{ $student }}</p>
                                    <p class="text-sm text-gray-600">NISN: {{ $nisn }}</p>
                                    <p class="text-sm text-gray-600">Kelas: {{ $class }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Achievement Details -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Detail Prestasi</h3>
                            
                            <div class="space-y-6">
                                <div class="border-b border-gray-200 pb-4">
                                    <p class="text-sm text-gray-600">Nama Prestasi</p>
                                    <p class="font-bold text-gray-900 text-xl">{{ $achievement_name }}</p>
                                </div>

                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <p class="text-sm text-gray-600">Kategori</p>
                                        <p class="font-bold text-gray-900">{{ $category }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Organisasi</p>
                                        <p class="font-bold text-gray-900">{{ $organization }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Tanggal Prestasi</p>
                                        <p class="font-bold text-gray-900">{{ $date }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Tanggal Pengajuan</p>
                                        <p class="font-bold text-gray-900">{{ $submitted_at }}</p>
                                    </div>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-600 mb-2">Deskripsi</p>
                                    <p class="text-gray-700">{{ $description }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Document Preview -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="text-lg font-bold text-gray-900 mb-6">Dokumen Pendukung</h3>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                                <i class="fas fa-file-pdf text-5xl text-red-500 mb-3"></i>
                                <p class="font-medium text-gray-900">{{ $file }}</p>
                                <button class="mt-4 btn-secondary px-6 py-2 text-sm">Unduh & Lihat</button>
                            </div>
                        </div>

                        <!-- Decision Form -->
                        <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-6">
                            <h3 class="text-lg font-bold text-blue-900 mb-6">Keputusan Verifikasi</h3>
                            
                            <form class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-blue-900 mb-3">Pilihan</label>
                                    <div class="space-y-3">
                                        <label class="flex items-center space-x-3 p-4 border-2 border-blue-200 rounded-lg cursor-pointer hover:bg-blue-100 transition-smooth">
                                            <input type="radio" name="decision" value="approve" required class="w-4 h-4">
                                            <div>
                                                <p class="font-medium text-blue-900">✓ Terima Prestasi</p>
                                                <p class="text-xs text-blue-700">Prestasi akan ditambahkan ke skor siswa</p>
                                            </div>
                                        </label>
                                        <label class="flex items-center space-x-3 p-4 border-2 border-red-200 rounded-lg cursor-pointer hover:bg-red-50 transition-smooth">
                                            <input type="radio" name="decision" value="reject" required class="w-4 h-4">
                                            <div>
                                                <p class="font-medium text-red-900">✗ Tolak Prestasi</p>
                                                <p class="text-xs text-red-700">Siswa dapat mengajukan ulang dengan perbaikan</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-blue-900 mb-2">Catatan Admin (Opsional)</label>
                                    <textarea 
                                        name="notes" 
                                        rows="3"
                                        class="w-full px-4 py-3 border border-blue-300 rounded-lg focus:border-blue-900 focus:ring-2 focus:ring-blue-200 outline-none resize-none"
                                        placeholder="Berikan catatan untuk siswa atau rekan admin..."
                                    ></textarea>
                                </div>

                                <div class="flex space-x-4">
                                    <button 
                                        type="button" 
                                        onclick="submitVerification('approve')"
                                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-3 rounded-lg transition-smooth flex items-center justify-center space-x-2">
                                        <i class="fas fa-check"></i>
                                        <span>Terima</span>
                                    </button>
                                    <button 
                                        type="button" 
                                        onclick="submitVerification('reject')"
                                        class="flex-1 bg-red-600 hover:bg-red-700 text-white font-medium py-3 rounded-lg transition-smooth flex items-center justify-center space-x-2">
                                        <i class="fas fa-times"></i>
                                        <span>Tolak</span>
                                    </button>
                                    <a href="{{ route('admin.verification.index') }}" class="btn-outline py-3 px-6 font-medium">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right Sidebar -->
                    <div class="space-y-6">
                        <!-- Status -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="font-bold text-gray-900 mb-4">Status Saat Ini</h3>
                            <div class="badge-pending px-4 py-3 rounded-lg text-center font-bold">
                                ⏳ Menunggu Verifikasi
                            </div>
                            <p class="text-sm text-gray-600 mt-4 text-center">Sudah tersimpan di sistem sejak {{ $submitted_at }}</p>
                        </div>

                        <!-- Points Info -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="font-bold text-gray-900 mb-4">Informasi Poin</h3>
                            <div class="space-y-3">
                                <div class="bg-yellow-50 p-3 rounded-lg">
                                    <p class="text-xs text-yellow-700">Poin yang Diberikan</p>
                                    <p class="text-2xl font-bold text-yellow-600">+150</p>
                                </div>
                                <p class="text-xs text-gray-600">Sistem akan otomatis menambahkan poin jika diterima</p>
                            </div>
                        </div>

                        <!-- Student History -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="font-bold text-gray-900 mb-4">Riwayat Siswa</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Total Prestasi</span>
                                    <span class="font-bold">15</span>
                                </div>
                                <div class="flex justify-between border-t border-gray-200 pt-2">
                                    <span class="text-gray-600">Terverifikasi</span>
                                    <span class="font-bold text-emerald-600">12</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Pending</span>
                                    <span class="font-bold text-orange-600">3</span>
                                </div>
                            </div>
                        </div>

                        <!-- Similar Cases -->
                        <div class="bg-white rounded-xl p-6 card-shadow">
                            <h3 class="font-bold text-gray-900 mb-4">Referensi Sebelumnya</h3>
                            <p class="text-sm text-gray-600 mb-3">Prestasi serupa dari siswa lain:</p>
                            <div class="space-y-2">
                                <p class="text-sm">
                                    <i class="fas fa-check-circle text-emerald-500 mr-2"></i>
                                    <span>Juara Robotika 2025</span>
                                </p>
                                <p class="text-xs text-gray-600">Ditolak: 2 • Diterima: 5</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>

<script>
function submitVerification(decision) {
    const notes = document.querySelector('textarea[name="notes"]').value;
    const url = decision === 'approve' 
        ? '{{ route("admin.verification.approve", $id) }}'
        : '{{ route("admin.verification.reject", $id) }}';
    
    // In a real app, you'd submit the form via AJAX
    window.location.href = url;
}
</script>
@endsection
