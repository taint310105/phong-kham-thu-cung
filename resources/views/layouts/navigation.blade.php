<nav x-data="{ open: false, mobileMenuOpen: false }" class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center shrink-0">
                <a href="{{ route('home') }}" class="flex items-center space-x-2" aria-label="{{ config('app.name') }} - Trang chủ">
                    <svg class="h-10 w-10 text-emerald-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                    <span class="text-xl font-bold text-gray-900 hidden sm:block">{{ config('app.name') }}</span>
                    <span class="text-lg font-bold text-gray-900 sm:hidden">PKTC</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Trang chủ</a>
                <a href="{{ route('services.index') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Dịch vụ</a>
                <a href="{{ route('doctors.index') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Đội ngũ bác sĩ</a>
                <a href="{{ route('posts.index') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Tin tức & Kiến thức</a>
                <a href="{{ route('gallery.index') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Thư viện ảnh</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition-colors">Liên hệ</a>
            </div>

            <!-- Desktop Actions -->
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <div class="flex items-center space-x-3">
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm font-medium transition-colors">
                                Quản trị
                            </a>
                        @elseif (auth()->user()->isDoctor())
                            <a href="{{ route('doctor.dashboard') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors">
                                Bác sĩ
                            </a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                                Tài khoản
                            </a>
                        @endif
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 hover:text-emerald-600 font-medium transition-colors">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">Đăng ký</a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors" aria-label="Menu" aria-expanded="false">
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 transform translate-y-0" x-transition:leave-end="opacity-0 transform -translate-y-2" class="md:hidden bg-white border-t border-gray-200 py-4">
        <div class="max-w-7xl mx-auto px-4 space-y-3">
            <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:text-emerald-600 hover:bg-gray-50 rounded-lg font-medium">Trang chủ</a>
            <a href="{{ route('services.index') }}" class="block px-3 py-2 text-gray-700 hover:text-emerald-600 hover:bg-gray-50 rounded-lg font-medium">Dịch vụ</a>
            <a href="{{ route('doctors.index') }}" class="block px-3 py-2 text-gray-700 hover:text-emerald-600 hover:bg-gray-50 rounded-lg font-medium">Đội ngũ bác sĩ</a>
            <a href="{{ route('posts.index') }}" class="block px-3 py-2 text-gray-700 hover:text-emerald-600 hover:bg-gray-50 rounded-lg font-medium">Tin tức & Kiến thức</a>
            <a href="{{ route('gallery.index') }}" class="block px-3 py-2 text-gray-700 hover:text-emerald-600 hover:bg-gray-50 rounded-lg font-medium">Thư viện ảnh</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-700 hover:text-emerald-600 hover:bg-gray-50 rounded-lg font-medium">Liên hệ</a>

            <div class="pt-4 border-t border-gray-200 space-y-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isDoctor() ? route('doctor.dashboard') : route('customer.dashboard')) }}"
                       class="block px-3 py-2 bg-emerald-600 text-white rounded-lg text-center font-medium hover:bg-emerald-700">
                        {{ auth()->user()->isAdmin() ? 'Quản trị viên' : (auth()->user()->isDoctor() ? 'Dashboard Bác sĩ' : 'Tài khoản của tôi') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="block w-full px-3 py-2 text-left text-gray-700 hover:text-emerald-600 hover:bg-gray-50 rounded-lg font-medium">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-3 py-2 text-gray-700 hover:text-emerald-600 hover:bg-gray-50 rounded-lg font-medium">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="block px-3 py-2 bg-emerald-600 text-white rounded-lg text-center font-medium hover:bg-emerald-700">Đăng ký</a>
                @endauth
            </div>
        </div>
    </div>
</nav>