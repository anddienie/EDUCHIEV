@extends('layouts.app')

@section('title', 'Upload Prestasi - EduChiev')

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
                    <a href="{{ route('student.achievement.create') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-cloud-upload-alt w-5"></i> <span>Upload Prestasi</span>
                    </a>
                    <a href="{{ route('student.achievement.history') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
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
            <div class="max-w-2xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center space-x-3">
                        <i class="fas fa-cloud-upload-alt text-blue-900"></i>
                        <span>Upload Prestasi Baru</span>
                    </h1>
                    <p class="text-gray-600 mt-2">Bagikan prestasi akademik maupun non-akademik Anda untuk diverifikasi admin</p>
                </div>

                <!-- Form -->
                <form action="{{ route('student.achievement.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Nama Kegiatan -->
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <label class="block text-sm font-bold text-gray-900 mb-2">Nama Kegiatan <span class="text-red-500">*</span></label>
                        <input 
                            type="text" 
                            name="name" 
                            required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-900 focus:ring-2 focus:ring-blue-200 outline-none transition-smooth"
                            placeholder="Contoh: Juara 1 Kompetisi Robotika"
                        >
                    </div>

                    <!-- Kategori -->
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <label class="block text-sm font-bold text-gray-900 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-center space-x-3 p-3 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-blue-900 transition-smooth">
                                <input type="radio" name="category" value="akademik" required class="w-4 h-4">
                                <span class="font-medium text-gray-700">Akademik</span>
                            </label>
                            <label class="flex items-center space-x-3 p-3 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-blue-900 transition-smooth">
                                <input type="radio" name="category" value="non-akademik" required class="w-4 h-4">
                                <span class="font-medium text-gray-700">Non-Akademik</span>
                            </label>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <label class="block text-sm font-bold text-gray-900 mb-2">Deskripsi <span class="text-red-500">*</span></label>
                        <textarea 
                            name="description" 
                            required 
                            rows="4"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-900 focus:ring-2 focus:ring-blue-200 outline-none resize-none transition-smooth"
                            placeholder="Jelaskan prestasi Anda secara detail..."
                        ></textarea>
                    </div>

                    <!-- Tanggal -->
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <label class="block text-sm font-bold text-gray-900 mb-2">Tanggal <span class="text-red-500">*</span></label>
                        <input 
                            type="date" 
                            name="date" 
                            required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-900 focus:ring-2 focus:ring-blue-200 outline-none transition-smooth"
                        >
                    </div>

                    <!-- Upload File -->
                    <div class="bg-white rounded-xl p-6 card-shadow">
                        <label class="block text-sm font-bold text-gray-900 mb-4">Dokumen Pendukung <span class="text-red-500">*</span></label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center cursor-pointer hover:border-blue-900 transition-smooth"
                             ondrop="handleDrop(event)" 
                             ondragover="handleDragOver(event)"
                             ondragleave="handleDragLeave(event)"
                             onclick="document.getElementById('file-input').click()">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                            <p class="text-gray-700 font-medium">Drag & drop file di sini</p>
                            <p class="text-sm text-gray-500">atau klik untuk memilih</p>
                            <p class="text-xs text-gray-400 mt-2">PDF, JPG, PNG (Maks 5MB)</p>
                            <input 
                                type="file" 
                                id="file-input" 
                                name="file" 
                                accept=".pdf,.jpg,.jpeg,.png" 
                                required 
                                hidden
                                onchange="updateFileName(this)"
                            >
                        </div>
                        <p id="file-name" class="text-sm text-gray-600 mt-3"></p>
                    </div>

                    <!-- Buttons -->
                    <div class="flex space-x-4">
                        <button 
                            type="submit" 
                            class="flex-1 btn-primary py-3 text-lg font-medium flex items-center justify-center space-x-2">
                            <i class="fas fa-check"></i>
                            <span>Unggah Prestasi</span>
                        </button>
                        <a href="{{ route('student.dashboard') }}" class="btn-outline py-3 text-lg font-medium">Batal</a>
                    </div>
                </form>

                <!-- Info Box -->
                <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h4 class="font-bold text-blue-900 mb-3"><i class="fas fa-info-circle mr-2"></i> Panduan Pengajuan</h4>
                    <ul class="text-sm text-blue-900 space-y-2 ml-6 list-disc">
                        <li>Pastikan dokumentasi lengkap dan jelas</li>
                        <li>Admin akan memverifikasi dalam 1-2 hari kerja</li>
                        <li>Jika ditolak, Anda bisa mengajukan ulang dengan perbaikan</li>
                        <li>Satu prestasi hanya dihitung sekali dalam sistem</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>

<script>
function handleDragOver(e) {
    e.preventDefault();
    e.currentTarget.classList.add('border-blue-900', 'bg-blue-50');
}

function handleDragLeave(e) {
    e.currentTarget.classList.remove('border-blue-900', 'bg-blue-50');
}

function handleDrop(e) {
    e.preventDefault();
    const files = e.dataTransfer.files;
    document.getElementById('file-input').files = files;
    updateFileName(document.getElementById('file-input'));
}

function updateFileName(input) {
    const nameElement = document.getElementById('file-name');
    if (input.files.length > 0) {
        const size = (input.files[0].size / 1024 / 1024).toFixed(2);
        nameElement.textContent = `✓ ${input.files[0].name} (${size}MB)`;
        nameElement.className = 'text-sm text-emerald-600 mt-3';
    }
}
</script>
@endsection
