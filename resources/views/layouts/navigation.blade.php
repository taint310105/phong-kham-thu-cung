<nav x-data="{ open: false }" @keydown.escape.window="open = false" class="fixed inset-x-0 top-0 z-50 border-b border-brand-100/70 bg-white/85 backdrop-blur-md supports-[backdrop-filter]:bg-white/75" aria-label="Điều hướng chính">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <!-- Logo -->
        <div class="flex shrink-0 items-center">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5" aria-label="{{ config('app.name') }} - Trang chủ">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-clay-sm transition-transform duration-200 group-hover:-rotate-6">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <ellipse cx="6.6" cy="7.4" rx="1.9" ry="2.5"/>
                        <ellipse cx="11.9" cy="5.9" rx="1.9" ry="2.7"/>
                        <ellipse cx="17.2" cy="7.4" rx="1.9" ry="2.5"/>
                        <path d="M12 10.6c-2.8 0-5.1 2-5.1 4.4 0 2.1 1.8 3.5 3.5 2.8.6-.2 1.1-.4 1.6-.4s1 .2 1.6.4c1.7.7 3.5-.7 3.5-2.8 0-2.4-2.3-4.4-5.1-4.4z"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-lg font-bold text-slate-900">{{ config('app.name') }}</span>
                    <span class="hidden text-[10px] font-bold uppercase tracking-[0.18em] text-brand-600 sm:block">Chăm sóc thú cưng</span>
                </span>
            </a>
        </div>

        <!-- Desktop Navigation -->
        <div class="hidden items-center gap-1 lg:flex">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif class="nav-link whitespace-nowrap {{ request()->routeIs('home') ? 'nav-link-active' : '' }}">Trang chủ</a>
            <a href="{{ route('services.index') }}" @if(request()->routeIs('services.*')) aria-current="page" @endif class="nav-link whitespace-nowrap {{ request()->routeIs('services.*') ? 'nav-link-active' : '' }}">Dịch vụ</a>
            <a href="{{ route('doctors.index') }}" @if(request()->routeIs('doctors.*')) aria-current="page" @endif class="nav-link whitespace-nowrap {{ request()->routeIs('doctors.*') ? 'nav-link-active' : '' }}">Đội ngũ bác sĩ</a>
            <a href="{{ route('posts.index') }}" @if(request()->routeIs('posts.*')) aria-current="page" @endif class="nav-link whitespace-nowrap {{ request()->routeIs('posts.*') ? 'nav-link-active' : '' }}">Tin tức</a>
            <a href="{{ route('gallery.index') }}" @if(request()->routeIs('gallery.*')) aria-current="page" @endif class="nav-link whitespace-nowrap {{ request()->routeIs('gallery.*') ? 'nav-link-active' : '' }}">Thư viện ảnh</a>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif class="nav-link whitespace-nowrap {{ request()->routeIs('contact') ? 'nav-link-active' : '' }}">Liên hệ</a>
        </div>

        <!-- Desktop Actions -->
        <div class="hidden items-center gap-2 lg:flex">
            <a href="tel:0281234567" class="btn-ghost hidden whitespace-nowrap text-sm 2xl:inline-flex">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                028 1234 567
            </a>

            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isDoctor() ? route('doctor.dashboard') : route('customer.dashboard')) }}"
                   class="btn-outline shrink-0 whitespace-nowrap px-5 py-2.5 text-sm">
                    {{ auth()->user()->isAdmin() ? 'Quản trị' : (auth()->user()->isDoctor() ? 'Bác sĩ' : 'Tài khoản') }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline-flex shrink-0">
                    @csrf
                    <button type="submit" class="grid h-10 w-10 place-items-center rounded-full text-slate-600 transition-colors hover:bg-brand-50 hover:text-brand-700" title="Đăng xuất" aria-label="Đăng xuất">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 16l4-4m0 0l-4-4m4 4H9m4-9H6a2 2 0 00-2 2v10a2 2 0 002 2h5"/></svg>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-ghost text-sm">Đăng nhập</a>
            @endauth

            <a href="{{ route('booking.create') }}" class="btn-accent shrink-0 whitespace-nowrap px-5 py-2.5 text-sm">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Đặt lịch
            </a>
        </div>

        <!-- Mobile Controls -->
        <div class="flex items-center gap-1 lg:hidden">
            <a href="tel:0281234567" class="grid h-10 w-10 place-items-center rounded-full text-brand-700 transition-colors hover:bg-brand-50" aria-label="Gọi hotline 028 1234 567">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </a>
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" class="grid h-10 w-10 place-items-center rounded-full text-slate-700 transition-colors hover:bg-brand-50" aria-label="Mở menu">
                <svg x-show="!open" class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div id="mobile-menu" x-show="open" x-cloak x-transition.origin.top class="border-t border-brand-100 bg-white lg:hidden">
        <div class="mx-auto max-w-7xl space-y-1 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('home') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">Trang chủ</a>
            <a href="{{ route('services.index') }}" class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('services.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">Dịch vụ</a>
            <a href="{{ route('doctors.index') }}" class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('doctors.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">Đội ngũ bác sĩ</a>
            <a href="{{ route('posts.index') }}" class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('posts.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">Tin tức &amp; Kiến thức</a>
            <a href="{{ route('gallery.index') }}" class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('gallery.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">Thư viện ảnh</a>
            <a href="{{ route('contact') }}" class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('contact') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">Liên hệ</a>

            <div class="mt-3 space-y-2 border-t border-slate-100 pt-4">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isDoctor() ? route('doctor.dashboard') : route('customer.dashboard')) }}"
                       class="block rounded-full border-2 border-brand-600 px-4 py-2.5 text-center font-semibold text-brand-700">
                        {{ auth()->user()->isAdmin() ? 'Quản trị viên' : (auth()->user()->isDoctor() ? 'Dashboard Bác sĩ' : 'Tài khoản của tôi') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-xl px-4 py-3 text-left font-semibold text-slate-700 hover:bg-slate-50">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-xl px-4 py-3 font-semibold text-slate-700 hover:bg-slate-50">Đăng nhập</a>
                @endauth

                <a href="{{ route('booking.create') }}" class="btn-accent w-full">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Đặt lịch khám
                </a>
            </div>
        </div>
    </div>
</nav>
