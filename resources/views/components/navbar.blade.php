<nav class="sticky top-0 z-50 bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Left: Logo -->
            <a href="{{ route('landing') }}" class="flex items-center space-x-2 hover-lift transition-smooth">
                <div class="w-10 h-10 bg-blue-900 rounded-lg flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-white text-lg"></i>
                </div>
                <span class="text-xl font-bold text-blue-900">EduChiev</span>
            </a>

            <!-- Center: Menu (Public) -->
            @if (!auth('student')->check() && !auth('admin')->check())
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('landing') }}" class="text-gray-700 hover:text-blue-900 transition-smooth">Beranda</a>
                <a href="{{ route('landing') }}#features" class="text-gray-700 hover:text-blue-900 transition-smooth">Fitur</a>
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-900 transition-smooth">Leaderboard</a>
                <a href="{{ route('landing') }}#about" class="text-gray-700 hover:text-blue-900 transition-smooth">Tentang</a>
            </div>
            @endif

            <!-- Right: Buttons or User Menu -->
            <div class="flex items-center space-x-4">
                @if (auth('student')->check() || auth('admin')->check())
                    <!-- Notification Bell -->
                    <button class="hidden md:block relative group">
                        <i class="fas fa-bell text-gray-600 text-xl hover:text-blue-900 transition-smooth cursor-pointer"></i>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                    </button>

                    <!-- User Profile Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition-smooth" onclick="toggleProfileMenu(this)">
                            <img src="{{ auth('student')->check() ? (auth('student')->user()->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . auth('student')->user()->id) : 'https://api.dicebear.com/7.x/avataaars/svg?seed=admin' }}" alt="Avatar" class="w-9 h-9 rounded-full border-2 border-blue-900">
                            <i class="fas fa-chevron-down text-gray-600 text-sm"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div id="profile-menu" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-200 z-50">
                            <!-- User Info Header -->
                            <div class="px-4 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-emerald-50">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ auth('student')->check() ? (auth('student')->user()->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . auth('student')->user()->id) : 'https://api.dicebear.com/7.x/avataaars/svg?seed=admin' }}" alt="Avatar" class="w-12 h-12 rounded-full border-2 border-blue-900">
                                    <div>
                                        <p class="font-bold text-gray-900 text-sm">{{ auth('student')->check() ? auth('student')->user()->name : 'Admin' }}</p>
                                        <p class="text-xs text-gray-600">{{ auth('student')->check() ? auth('student')->user()->email : 'admin@educhiev.com' }}</p>
                                        <span class="inline-block mt-1 px-2 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">
                                            {{ auth('student')->check() ? 'Siswa' : 'Admin' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Menu Items -->
                            <div class="py-2">
                                @if (auth('student')->check())
                                    <a href="{{ route('student.profile') }}" class="flex items-center space-x-3 px-4 py-2.5 text-gray-700 hover:bg-blue-50 transition-smooth group">
                                        <i class="fas fa-user text-blue-900 group-hover:scale-110 transition-transform"></i>
                                        <div>
                                            <p class="font-medium text-sm">Profil Saya</p>
                                            <p class="text-xs text-gray-500">Lihat data pribadi</p>
                                        </div>
                                    </a>
                                    <a href="{{ route('student.achievement.history') }}" class="flex items-center space-x-3 px-4 py-2.5 text-gray-700 hover:bg-green-50 transition-smooth group">
                                        <i class="fas fa-trophy text-emerald-600 group-hover:scale-110 transition-transform"></i>
                                        <div>
                                            <p class="font-medium text-sm">Prestasi Saya</p>
                                            <p class="text-xs text-gray-500">Riwayat prestasi</p>
                                        </div>
                                    </a>
                                @else
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 text-gray-700 hover:bg-blue-50 transition-smooth group">
                                        <i class="fas fa-chart-line text-blue-900 group-hover:scale-110 transition-transform"></i>
                                        <div>
                                            <p class="font-medium text-sm">Dashboard</p>
                                            <p class="text-xs text-gray-500">Kelola sistem</p>
                                        </div>
                                    </a>
                                    <a href="{{ route('admin.student-data.index') }}" class="flex items-center space-x-3 px-4 py-2.5 text-gray-700 hover:bg-purple-50 transition-smooth group">
                                        <i class="fas fa-users text-purple-600 group-hover:scale-110 transition-transform"></i>
                                        <div>
                                            <p class="font-medium text-sm">Data Siswa</p>
                                            <p class="text-xs text-gray-500">Kelola data siswa</p>
                                        </div>
                                    </a>
                                @endif
                            </div>

                            <!-- Divider -->
                            <div class="border-t border-gray-200"></div>

                            <!-- Logout -->
                            <div class="py-2">
                                <a href="{{ route('logout') }}" class="flex items-center space-x-3 px-4 py-2.5 text-red-600 hover:bg-red-50 transition-smooth group">
                                    <i class="fas fa-sign-out-alt group-hover:scale-110 transition-transform"></i>
                                    <div>
                                        <p class="font-medium text-sm">Logout</p>
                                        <p class="text-xs text-red-500">Keluar dari akun</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-primary">Masuk</a>
                    <button class="btn-outline hidden sm:block">Coba Demo</button>
                @endif

                <!-- Mobile menu toggle -->
                <button class="md:hidden text-gray-600 hover:text-blue-900" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200 py-4 space-y-3">
            @if (!auth('student')->check() && !auth('admin')->check())
                <a href="{{ route('landing') }}" class="block text-gray-700 hover:text-blue-900">Beranda</a>
                <a href="{{ route('landing') }}#features" class="block text-gray-700 hover:text-blue-900">Fitur</a>
                <a href="{{ route('login') }}" class="block text-gray-700 hover:text-blue-900">Leaderboard</a>
                <a href="{{ route('landing') }}#about" class="block text-gray-700 hover:text-blue-900">Tentang</a>
                <a href="{{ route('login') }}" class="block btn-primary text-center">Masuk</a>
            @endif
        </div>
    </div>
</nav>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
}

function toggleProfileMenu(button) {
    const menu = document.getElementById('profile-menu');
    menu.classList.toggle('hidden');
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!button.contains(event.target) && !menu.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });
}

// Close profile menu when clicking on a link
document.addEventListener('DOMContentLoaded', function() {
    const profileMenu = document.getElementById('profile-menu');
    if (profileMenu) {
        const links = profileMenu.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', function() {
                profileMenu.classList.add('hidden');
            });
        });
    }
});
</script>
