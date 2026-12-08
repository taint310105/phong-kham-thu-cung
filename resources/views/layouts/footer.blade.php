<footer class="relative mt-20 overflow-hidden bg-brand-950 text-brand-100">
    <!-- Decorative glow -->
    <div class="pointer-events-none absolute -left-24 top-0 h-72 w-72 rounded-full bg-brand-500/20 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 bottom-0 h-72 w-72 rounded-full bg-accent-500/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-12">
            <!-- About -->
            <div class="lg:col-span-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('app.name') }} - Trang chủ">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 text-white shadow-clay-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <ellipse cx="6.6" cy="7.4" rx="1.9" ry="2.5"/>
                            <ellipse cx="11.9" cy="5.9" rx="1.9" ry="2.7"/>
                            <ellipse cx="17.2" cy="7.4" rx="1.9" ry="2.5"/>
                            <path d="M12 10.6c-2.8 0-5.1 2-5.1 4.4 0 2.1 1.8 3.5 3.5 2.8.6-.2 1.1-.4 1.6-.4s1 .2 1.6.4c1.7.7 3.5-.7 3.5-2.8 0-2.4-2.3-4.4-5.1-4.4z"/>
                        </svg>
                    </span>
                    <span class="font-display text-xl font-bold text-white">{{ config('app.name') }}</span>
                </a>

                <p class="mt-5 max-w-sm leading-relaxed text-brand-200/80">
                    Phòng khám thú cưng uy tín tại TP.HCM. Đội ngũ bác sĩ giàu kinh nghiệm, trang thiết bị hiện đại,
                    không gian thân thiện — vì sức khỏe của "bạn nhỏ" mỗi ngày.
                </p>

                <div class="mt-6 flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-brand-100">
                        <svg class="h-4 w-4 text-brand-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Bác sĩ có chứng chỉ
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-brand-100">
                        <svg class="h-4 w-4 text-brand-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Cấp cứu 24/7
                    </span>
                </div>

                <div class="mt-6 flex gap-3">
                    <a href="#" class="grid h-10 w-10 place-items-center rounded-full bg-white/10 text-brand-100 transition-colors hover:bg-brand-500 hover:text-white" aria-label="Facebook">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" class="grid h-10 w-10 place-items-center rounded-full bg-white/10 text-brand-100 transition-colors hover:bg-brand-500 hover:text-white" aria-label="Instagram">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="#" class="grid h-10 w-10 place-items-center rounded-full bg-white/10 text-brand-100 transition-colors hover:bg-brand-500 hover:text-white" aria-label="YouTube">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="lg:col-span-2">
                <h4 class="font-display text-base font-bold text-white">Liên kết nhanh</h4>
                <ul class="mt-5 space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="text-brand-200/80 transition-colors hover:text-white">Trang chủ</a></li>
                    <li><a href="{{ route('services.index') }}" class="text-brand-200/80 transition-colors hover:text-white">Dịch vụ</a></li>
                    <li><a href="{{ route('doctors.index') }}" class="text-brand-200/80 transition-colors hover:text-white">Đội ngũ bác sĩ</a></li>
                    <li><a href="{{ route('posts.index') }}" class="text-brand-200/80 transition-colors hover:text-white">Tin tức &amp; Kiến thức</a></li>
                    <li><a href="{{ route('gallery.index') }}" class="text-brand-200/80 transition-colors hover:text-white">Thư viện ảnh</a></li>
                    <li><a href="{{ route('contact') }}" class="text-brand-200/80 transition-colors hover:text-white">Liên hệ</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="lg:col-span-3">
                <h4 class="font-display text-base font-bold text-white">Dịch vụ chính</h4>
                <ul class="mt-5 space-y-3 text-sm">
                    <li><a href="{{ route('services.index') }}#exam" class="text-brand-200/80 transition-colors hover:text-white">Khám bệnh tổng quát</a></li>
                    <li><a href="{{ route('services.index') }}#vaccine" class="text-brand-200/80 transition-colors hover:text-white">Tiêm phòng chó mèo</a></li>
                    <li><a href="{{ route('services.index') }}#spa" class="text-brand-200/80 transition-colors hover:text-white">Spa &amp; Chăm sóc lông</a></li>
                    <li><a href="{{ route('services.index') }}#specialist" class="text-brand-200/80 transition-colors hover:text-white">Khám chuyên khoa</a></li>
                    <li><a href="{{ route('services.index') }}#dental" class="text-brand-200/80 transition-colors hover:text-white">Nha khoa thú y</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="lg:col-span-3">
                <h4 class="font-display text-base font-bold text-white">Thông tin liên hệ</h4>
                <ul class="mt-5 space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-brand-200/80">123 Đường ABC, Quận 1, TP.HCM</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:0281234567" class="text-brand-200/80 transition-colors hover:text-white">028 1234 567</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="h-5 w-5 shrink-0 text-brand-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:info@phongkhamthucung.nauto.io.vn" class="break-all text-brand-200/80 transition-colors hover:text-white">info@phongkhamthucung.nauto.io.vn</a>
                    </li>
                </ul>

                <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-4">
                    <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand-300">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Giờ mở cửa
                    </p>
                    <p class="mt-2 text-sm text-brand-200/80">Thứ 2 – Thứ 7: 08:00 – 17:00</p>
                    <p class="text-sm text-brand-200/80">Chủ nhật: 08:00 – 12:00</p>
                    <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-accent-300">
                        <span class="h-1.5 w-1.5 animate-pulse-soft rounded-full bg-accent-400" aria-hidden="true"></span>
                        Cấp cứu ngoài giờ: 24/7
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 md:flex-row">
            <p class="text-sm text-brand-300/70">
                &copy; {{ date('Y') }} {{ config('app.name') }}. Bảo lưu mọi quyền.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm">
                <a href="#" class="text-brand-300/70 transition-colors hover:text-white">Chính sách bảo mật</a>
                <a href="#" class="text-brand-300/70 transition-colors hover:text-white">Điều khoản sử dụng</a>
                <a href="{{ route('sitemap') }}" class="text-brand-300/70 transition-colors hover:text-white">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
