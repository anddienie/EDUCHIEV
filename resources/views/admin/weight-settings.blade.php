@extends('layouts.app')

@section('title', 'Pengaturan Bobot - EduChiev')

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
                    <a href="{{ route('admin.student-data.index') }}" class="flex items-center space-x-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-users w-5"></i> <span>Data Siswa</span>
                    </a>
                    <a href="{{ route('admin.weight-settings.index') }}" class="flex items-center space-x-3 px-4 py-3 bg-blue-50 text-blue-900 rounded-lg font-medium">
                        <i class="fas fa-sliders-h w-5"></i> <span>Pengaturan Bobot</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <div class="max-w-4xl">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center space-x-3">
                        <i class="fas fa-sliders-h text-blue-900"></i>
                        <span>Pengaturan Bobot Poin</span>
                    </h1>
                    <p class="text-gray-600 mt-2">Atur persentase bobot akademik dan non-akademik untuk perhitungan skor total</p>
                </div>

                <!-- Info Alert -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                        <div class="text-sm text-blue-900">
                            <p class="font-medium">Bagaimana bobot bekerja?</p>
                            <p class="mt-1">Total Skor = (Skor Akademik × Bobot Akademik) + (Skor Non-Akademik × Bobot Non-Akademik)</p>
                            <p class="mt-1 text-xs">Total bobot harus selalu 100%. Perubahan akan berlaku untuk semua siswa secara otomatis.</p>
                        </div>
                    </div>
                </div>

                <!-- Settings Form -->
                <form action="{{ route('admin.weight-settings.update') }}" method="POST" class="space-y-8">
                    @csrf

                    <!-- Current Settings -->
                    <div class="bg-white rounded-xl p-8 card-shadow">
                        <h3 class="text-2xl font-bold text-gray-900 mb-8">Konfigurasi Bobot</h3>

                        <div class="space-y-8">
                            <!-- Academic Weight -->
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <label class="text-lg font-bold text-gray-900 flex items-center space-x-3">
                                        <i class="fas fa-book text-blue-500 text-2xl"></i>
                                        <span>Prestasi Akademik</span>
                                    </label>
                                    <div class="flex items-center space-x-2">
                                        <input 
                                            type="number" 
                                            id="academic-weight" 
                                            name="academic_weight" 
                                            value="{{ $academic_weight }}"
                                            min="0" 
                                            max="100" 
                                            class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-900 focus:ring-2 focus:ring-blue-200 text-center font-bold text-lg outline-none"
                                            onchange="updateWeights()"
                                        >
                                        <span class="text-2xl font-bold text-gray-900">%</span>
                                    </div>
                                </div>

                                <div class="relative">
                                    <div class="w-full bg-gray-200 rounded-full h-6 overflow-hidden">
                                        <div id="academic-bar" class="bg-gradient-to-r from-blue-400 to-blue-600 h-6 rounded-full transition-all" style="width: {{ $academic_weight }}%"></div>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-2">Bobot untuk semua prestasi akademik (Ujian, Nilai, Lomba Akademik, dll)</p>
                                </div>
                            </div>

                            <!-- Non-Academic Weight -->
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <label class="text-lg font-bold text-gray-900 flex items-center space-x-3">
                                        <i class="fas fa-palette text-emerald-500 text-2xl"></i>
                                        <span>Prestasi Non-Akademik</span>
                                    </label>
                                    <div class="flex items-center space-x-2">
                                        <input 
                                            type="number" 
                                            id="non-academic-weight" 
                                            name="non_academic_weight" 
                                            value="{{ $non_academic_weight }}"
                                            min="0" 
                                            max="100" 
                                            class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:border-green-900 focus:ring-2 focus:ring-green-200 text-center font-bold text-lg outline-none"
                                            onchange="updateWeights()"
                                        >
                                        <span class="text-2xl font-bold text-gray-900">%</span>
                                    </div>
                                </div>

                                <div class="relative">
                                    <div class="w-full bg-gray-200 rounded-full h-6 overflow-hidden">
                                        <div id="non-academic-bar" class="bg-gradient-to-r from-emerald-400 to-green-600 h-6 rounded-full transition-all" style="width: {{ $non_academic_weight }}%"></div>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-2">Bobot untuk semua prestasi non-akademik (Olahraga, Seni, OSIS, Sosial, dll)</p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Indicator -->
                        <div class="mt-8 pt-8 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-lg font-bold text-gray-900">Total Bobot</span>
                                <div class="flex items-center space-x-2">
                                    <span id="total-weight" class="text-3xl font-bold text-yellow-500">100</span>
                                    <span class="text-2xl font-bold text-gray-900">%</span>
                                </div>
                            </div>
                            <div id="weight-error" class="mt-2 text-red-600 font-medium hidden">
                                ⚠️ Total bobot harus 100%. Saat ini: <span id="error-total">100</span>%
                            </div>
                            <div id="weight-success" class="mt-2 text-emerald-600 font-medium flex items-center space-x-2">
                                <i class="fas fa-check-circle"></i>
                                <span>Pengaturan valid ✓</span>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Changes -->
                    <div class="bg-white rounded-xl p-8 card-shadow">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Pratinjau Perubahan</h3>

                        <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                            <p class="text-sm text-gray-600">Contoh perhitungan dengan bobot baru:</p>

                            <div class="grid md:grid-cols-2 gap-8">
                                <div>
                                    <p class="font-bold text-gray-900 mb-3">Siswa A (Seimbang)</p>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Skor Akademik:</span>
                                            <span class="font-medium">1000</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Skor Non-Akademik:</span>
                                            <span class="font-medium">800</span>
                                        </div>
                                        <div class="bg-white p-3 rounded mt-4 border-2 border-yellow-300">
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Total Skor:</span>
                                                <span class="font-bold text-yellow-500 text-lg">
                                                    <span id="preview-total-a">1080</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <p class="font-bold text-gray-900 mb-3">Siswa B (Akademik Tinggi)</p>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Skor Akademik:</span>
                                            <span class="font-medium">1500</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Skor Non-Akademik:</span>
                                            <span class="font-medium">600</span>
                                        </div>
                                        <div class="bg-white p-3 rounded mt-4 border-2 border-yellow-300">
                                            <div class="flex justify-between">
                                                <span class="text-gray-600">Total Skor:</span>
                                                <span class="font-bold text-yellow-500 text-lg">
                                                    <span id="preview-total-b">1140</span>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <p class="text-xs text-gray-600 mt-6 pt-6 border-t border-gray-200">
                                💡 Gunakan pratinjau ini untuk memastikan perubahan bobot memberikan hasil yang adil untuk semua siswa
                            </p>
                        </div>
                    </div>

                    <!-- Warning Alert -->
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-6">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-exclamation-triangle text-orange-600 text-xl mt-1"></i>
                            <div class="text-sm text-orange-900">
                                <p class="font-bold">⚠️ Perhatian!</p>
                                <p class="mt-2">Perubahan bobot akan mempengaruhi <strong>ranking semua siswa secara langsung</strong>. Pastikan Anda telah mendiskusikan ini dengan pimpinan sekolah sebelum diterapkan.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-4">
                        <button 
                            type="submit" 
                            class="flex-1 btn-primary py-3 text-lg font-medium flex items-center justify-center space-x-2">
                            <i class="fas fa-save"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                        <button 
                            type="button" 
                            onclick="resetForm()"
                            class="btn-outline py-3 px-8 text-lg font-medium">
                            Reset
                        </button>
                    </div>
                </form>

                <!-- History -->
                <div class="mt-12 bg-white rounded-xl p-8 card-shadow">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Riwayat Perubahan</h3>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-bold text-gray-900">Bobot Diubah: 60% Akademik, 40% Non-Akademik</p>
                                <p class="text-sm text-gray-600">22 Maret 2026, 14:30 | Admin: Budi Santoso</p>
                            </div>
                            <p class="text-sm text-emerald-600 font-medium">✓ Diterapkan</p>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-bold text-gray-900">Bobot Awal: 50% Akademik, 50% Non-Akademik</p>
                                <p class="text-sm text-gray-600">01 Januari 2026, 09:00 | System</p>
                            </div>
                            <p class="text-sm text-gray-600">Awal</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')
</div>

<script>
function updateWeights() {
    const academic = parseInt(document.getElementById('academic-weight').value) || 0;
    const nonAcademic = parseInt(document.getElementById('non-academic-weight').value) || 0;
    const total = academic + nonAcademic;

    // Update indicators
    document.getElementById('academic-bar').style.width = academic + '%';
    document.getElementById('non-academic-bar').style.width = nonAcademic + '%';
    document.getElementById('total-weight').textContent = total;

    // Show error or success
    const errorEl = document.getElementById('weight-error');
    const successEl = document.getElementById('weight-success');
    
    if (total !== 100) {
        errorEl.classList.remove('hidden');
        successEl.classList.add('hidden');
        document.getElementById('error-total').textContent = total;
    } else {
        errorEl.classList.add('hidden');
        successEl.classList.remove('hidden');
    }

    // Update preview
    const previewA = Math.round((1000 * academic / 100) + (800 * nonAcademic / 100));
    const previewB = Math.round((1500 * academic / 100) + (600 * nonAcademic / 100));
    document.getElementById('preview-total-a').textContent = previewA;
    document.getElementById('preview-total-b').textContent = previewB;
}

function resetForm() {
    document.getElementById('academic-weight').value = 60;
    document.getElementById('non-academic-weight').value = 40;
    updateWeights();
}

// Initialize
updateWeights();
</script>
@endsection
