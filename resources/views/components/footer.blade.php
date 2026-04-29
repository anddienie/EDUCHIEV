<footer class="bg-gray-900 text-gray-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <!-- About -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white"></i>
                    </div>
                    <span class="text-xl font-bold text-white">EduChiev</span>
                </div>
                <p class="text-sm">Platform prestasi siswa berbasis data yang mengintegrasikan pencapaian akademik dan non-akademik dalam satu sistem.</p>
            </div>

            <!-- Navigasi -->
            <div>
                <h3 class="font-bold text-white mb-4">Navigasi</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('landing') }}" class="hover:text-emerald-400 transition-smooth">Beranda</a></li>
                    <li><a href="{{ route('landing') }}#features" class="hover:text-emerald-400 transition-smooth">Fitur</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-emerald-400 transition-smooth">Leaderboard</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-emerald-400 transition-smooth">Login</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div>
                <h3 class="font-bold text-white mb-4">Kontak Sekolah</h3>
                <ul class="space-y-2 text-sm">
                    <li><i class="fas fa-envelope mr-2"></i> <a href="mailto:info@sekolah.edu" class="hover:text-emerald-400 transition-smooth">info@sekolah.edu</a></li>
                    <li><i class="fas fa-phone mr-2"></i> <a href="tel:+628123456789" class="hover:text-emerald-400 transition-smooth">+62-812-3456-789</a></li>
                    <li><i class="fas fa-map-marker-alt mr-2"></i> <span>Jl. Pendidikan No. 123, Kota</span></li>
                </ul>
            </div>

            <!-- Sosial Media -->
            <div>
                <h3 class="font-bold text-white mb-4">Ikuti Kami</h3>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-emerald-500 transition-smooth">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-emerald-500 transition-smooth">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-emerald-500 transition-smooth">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-emerald-500 transition-smooth">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom -->
        <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-400">
            <p>&copy; 2026 EduChiev. Semua hak dilindungi.</p>
        </div>
    </div>
</footer>
