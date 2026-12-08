@extends('layouts.master')

@php use Illuminate\Support\Str; @endphp

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', $seo['og_image'])
@section('og_type', 'website')

@push('head')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "VeterinaryCare",
        "name": "{{ config('app.name') }}",
        "url": "{{ route('home') }}",
        "telephone": "+84281234567",
        "priceRange": "150.000đ - 1.000.000đ",
        "image": "{{ $seo['og_image'] }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "123 Đường ABC, Quận 1",
            "addressLocality": "TP. Hồ Chí Minh",
            "addressCountry": "VN"
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
                "opens": "08:00",
                "closes": "17:00"
            },
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": "Sunday",
                "opens": "08:00",
                "closes": "12:00"
            }
        ]
    }
    </script>
    <style>
        .hero-layer { transition: opacity 0.7s ease-in-out; }
        .service-card:hover .service-media img { transform: scale(1.06); }
        .service-media img { transition: transform 0.5s ease; }
        .doctor-card:hover { transform: translateY(-6px); }
        .doctor-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .gallery-tile:hover img { transform: scale(1.08); }
        .gallery-tile img { transition: transform 0.5s ease; }
    </style>
@endpush

@section('content')
@php
    $categoryMeta = [
        'exam' => [
            'label' => 'Khám bệnh & Chẩn đoán',
            'desc' => 'Thăm khám tổng quát và chuyên khoa, phát hiện sớm bệnh lý để điều trị kịp thời.',
        ],
        'vaccine' => [
            'label' => 'Tiêm phòng & Phòng bệnh',
            'desc' => 'Phác đồ vắc-xin chuẩn quốc tế cho chó mèo, nhắc lịch tự động qua hệ thống.',
        ],
        'spa' => [
            'label' => 'Spa & Chăm sóc lông',
            'desc' => 'Gội, cắt tỉa, vệ sinh tai răng và chăm sóc da lông bằng sản phẩm chuyên dụng.',
        ],
        'specialist' => [
            'label' => 'Khám chuyên khoa',
            'desc' => 'Nội khoa, ngoại khoa, da liễu, mắt, tai và răng hàm mặt cho thú cưng.',
        ],
        'dental' => [
            'label' => 'Nha khoa thú y',
            'desc' => 'Cạo vôi răng, điều trị viêm nướu và chăm sóc sức khỏe răng miệng.',
        ],
    ];

    $stats = [
        ['value' => '15+', 'label' => 'Năm kinh nghiệm'],
        ['value' => '10.000+', 'label' => 'Khách hàng tin tưởng'],
        ['value' => '12', 'label' => 'Bác sĩ chuyên khoa'],
        ['value' => '24/7', 'label' => 'Cấp cứu ngoài giờ'],
    ];

    $features = [
        ['title' => 'Khám bệnh tổng quát', 'desc' => 'Kiểm tra toàn diện, tư vấn tận tâm', 'icon' => 'stethoscope'],
        ['title' => 'Tiêm phòng đầy đủ', 'desc' => 'Phác đồ chuẩn, nhắc lịch tự động', 'icon' => 'shield'],
        ['title' => 'Spa chuyên nghiệp', 'desc' => 'Sạch đẹp, thư giãn, an toàn', 'icon' => 'sparkles'],
        ['title' => 'Cấp cứu 24/7', 'desc' => 'Đội ngũ trực sẵn sàng mọi lúc', 'icon' => 'heart'],
    ];

    $steps = [
        ['title' => 'Đặt lịch online', 'desc' => 'Chọn dịch vụ, bác sĩ và khung giờ phù hợp chỉ trong 1 phút.'],
        ['title' => 'Bác sĩ thăm khám', 'desc' => 'Thăm khám kỹ lưỡng, giải thích rõ ràng tình trạng sức khỏe.'],
        ['title' => 'Điều trị & tư vấn', 'desc' => 'Phác đồ điều trị minh bạch, hướng dẫn chăm sóc tại nhà.'],
        ['title' => 'Theo dõi sau khám', 'desc' => 'Nhắc lịch tái khám, tiêm phòng và hỗ trợ qua hotline.'],
    ];

    $testimonials = [
        [
            'quote' => 'Bé Milo nhà mình được khám rất kỹ, bác sĩ giải thích dễ hiểu và dặn dò chăm sóc chi tiết. Phòng khám sạch sẽ, nhân viên thân thiện.',
            'name' => 'Chị Nguyễn Mai',
            'pet' => 'Mẹ của bé Milo (Poodle)',
        ],
        [
            'quote' => 'Đặt lịch online tiện lắm, đến là được khám ngay không phải chờ. Giá cả rõ ràng, mình rất yên tâm khi gửi bé Mun ở đây.',
            'name' => 'Anh Trần Hùng',
            'pet' => 'Ba của bé Mun (Mèo Anh lông ngắn)',
        ],
        [
            'quote' => 'Bé Bông bị viêm da, điều trị một thời gian là khỏi hẳn. Bác sĩ theo dõi sát sao và còn gọi hỏi thăm sau khi về. Rất đáng tin cậy!',
            'name' => 'Chị Lê Thảo',
            'pet' => 'Mẹ của bé Bông (Corgi)',
        ],
    ];

    $heroTitle = $banners->first()?->title ?? 'Chăm sóc tận tâm cho người bạn bốn chân của bạn';
@endphp

{{-- ===================== HERO ===================== --}}
<section class="relative isolate overflow-hidden bg-brand-950 text-white"
    @if ($banners->count() > 0)
        x-data="heroSlider"
        @mouseenter="pause()"
        @mouseleave="resume()"
        @focusin="pause()"
        @focusout="resume()"
    @endif
    aria-label="Giới thiệu phòng khám">
    {{-- Background --}}
    <div class="absolute inset-0 -z-10">
        @if ($banners->count() > 0)
            @foreach ($banners as $index => $banner)
                <div x-show="current === {{ $index }}" x-transition.opacity.duration.700ms class="absolute inset-0">
                    <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700"></div>
                    @if ($banner->image_path)
                        <img src="{{ asset('storage/' . $banner->image_path) }}"
                             alt="{{ $banner->title }}"
                             class="relative h-full w-full object-cover object-[20%_center]"
                             onerror="this.style.display='none'"
                             @if ($index === 0) fetchpriority="high" @endif>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-r from-brand-950/95 via-brand-950/80 to-brand-900/30"></div>
                </div>
            @endforeach
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700"></div>
            <div class="absolute inset-0 bg-dot-grid bg-[size:30px_30px] opacity-30"></div>
            <div class="absolute -right-24 top-0 h-96 w-96 animate-float rounded-full bg-brand-400/20 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-accent-500/10 blur-3xl"></div>
        @endif
    </div>

    <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-24 lg:px-8 lg:py-32">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-sm font-semibold text-brand-100 backdrop-blur">
                <span class="relative flex h-2 w-2" aria-hidden="true">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-accent-400"></span>
                </span>
                Phòng khám thú cưng uy tín tại TP.HCM
            </span>

            <h1 class="mt-6 text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                {{ $heroTitle }}
            </h1>

            <p class="mt-5 max-w-xl text-lg leading-relaxed text-brand-100/85">
                Khám bệnh, tiêm phòng và spa chăm sóc thú cưng với đội ngũ bác sĩ giàu kinh nghiệm,
                trang thiết bị hiện đại và không gian thân thiện. Đặt lịch online chỉ trong một phút.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}" class="btn-accent px-7 py-3.5 text-base">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Đặt lịch khám
                </a>
                <a href="tel:0281234567" class="btn-white px-7 py-3.5 text-base">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    Gọi 028 1234 567
                </a>
            </div>

            <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-white/15 pt-6">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-brand-200/70">Đánh giá</dt>
                    <dd class="mt-1 flex items-center gap-1.5 font-display text-xl font-bold text-white">
                        4.9
                        <span class="flex text-accent-400" aria-hidden="true">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.446a1 1 0 00-.364 1.118l1.287 3.957c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.175 0l-3.367 2.446c-.783.57-1.838-.196-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.062 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.958z"/></svg>
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-brand-200/70">Khách hàng</dt>
                    <dd class="mt-1 font-display text-xl font-bold text-white">10.000+</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-brand-200/70">Bác sĩ</dt>
                    <dd class="mt-1 font-display text-xl font-bold text-white">12+</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Emergency card --}}
    <div class="pointer-events-none absolute bottom-10 right-8 hidden xl:block">
        <div class="pointer-events-auto w-64 rounded-3xl border border-white/20 bg-white/10 p-5 backdrop-blur-md">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-accent-500 text-white">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </span>
                <div>
                    <p class="text-sm font-bold text-white">Cấp cứu 24/7</p>
                    <p class="text-xs text-brand-100/80">Gọi ngay khi cần</p>
                </div>
            </div>
            <a href="tel:0281234567" class="mt-4 block rounded-full bg-white px-4 py-2 text-center text-sm font-bold text-brand-700 transition-colors hover:bg-brand-50">028 1234 567</a>
        </div>
    </div>

    {{-- Slider controls --}}
    @if ($banners->count() > 1)
        <div class="absolute bottom-6 left-1/2 z-10 flex -translate-x-1/2 items-center gap-4">
            <button type="button" @click="prev()" class="grid h-9 w-9 place-items-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition-colors hover:bg-white/25" aria-label="Ảnh trước">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <div class="flex items-center gap-2">
                @foreach ($banners as $index => $banner)
                    <button type="button" @click="goTo({{ $index }})" :class="current === {{ $index }} ? 'bg-white w-7' : 'bg-white/40 w-2.5'" class="h-2.5 rounded-full transition-all duration-300" aria-label="Đến ảnh {{ $index + 1 }}"></button>
                @endforeach
            </div>

            <button type="button" @click="next()" class="grid h-9 w-9 place-items-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition-colors hover:bg-white/25" aria-label="Ảnh sau">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>

            <button type="button" @click="toggle()" class="grid h-9 w-9 place-items-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur transition-colors hover:bg-white/25" :aria-label="paused ? 'Tiếp tục tự động chuyển ảnh' : 'Tạm dừng tự động chuyển ảnh'">
                <svg x-show="!paused" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4h4v16H6zM14 4h4v16h-4z"/></svg>
                <svg x-show="paused" x-cloak class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
            </button>
        </div>
    @endif
</section>

{{-- ===================== QUICK FEATURES ===================== --}}
<section class="relative z-10 -mt-8 sm:-mt-12" aria-label="Dịch vụ nổi bật">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($features as $feature)
                <div class="card-clay card-hover flex items-start gap-4 p-5">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-100 text-brand-700">
                        @if ($feature['icon'] === 'stethoscope')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @elseif ($feature['icon'] === 'shield')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @elseif ($feature['icon'] === 'sparkles')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        @else
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        @endif
                    </span>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">{{ $feature['title'] }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $feature['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== ABOUT ===================== --}}
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div>
                <span class="section-eyebrow">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4-6.2-4.6L5.8 21.3l2.4-7.4L2 9.4h7.6z"/></svg>
                    Về chúng tôi
                </span>

                <h2 class="mt-5 text-3xl font-bold text-slate-900 sm:text-4xl">
                    Chăm sóc toàn diện cho thú cưng yêu quý
                </h2>

                <p class="mt-5 text-lg leading-relaxed text-slate-600">
                    {{ config('app.name') }} là phòng khám thú cưng uy tín tại TP.HCM với đội ngũ bác sĩ giàu kinh nghiệm,
                    trang thiết bị y tế hiện đại và không gian thân thiện. Chúng tôi cam kết mang đến dịch vụ chăm sóc
                    sức khỏe tốt nhất cho "bạn nhỏ" của bạn.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    Từ khám bệnh tổng quát, tiêm phòng theo chuẩn quốc tế, đến spa chăm sóc lông và phẫu thuật chuyên khoa —
                    tất cả đều có sẵn tại một nơi. Hệ thống đặt lịch online giúp bạn chủ động quản lý lịch hẹn mọi lúc, mọi nơi.
                </p>

                <ul class="mt-6 space-y-3">
                    <li class="flex items-start gap-3 text-slate-700">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Bác sĩ thú y có chứng chỉ hành nghề, thường xuyên cập nhật kiến thức mới
                    </li>
                    <li class="flex items-start gap-3 text-slate-700">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Trang thiết bị chẩn đoán hiện đại, quy trình vô trùng chuẩn y tế
                    </li>
                    <li class="flex items-start gap-3 text-slate-700">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Minh bạch chi phí, tư vấn rõ ràng trước khi thực hiện dịch vụ
                    </li>
                </ul>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('services.index') }}" class="btn-primary">
                        Xem tất cả dịch vụ
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('doctors.index') }}" class="btn-outline">Gặp đội ngũ bác sĩ</a>
                </div>
            </div>

            <div class="relative">
                @if ($galleryImages->count() > 0)
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($galleryImages->take(4) as $index => $image)
                            <div class="overflow-hidden rounded-3xl shadow-clay {{ $index % 3 === 0 ? 'translate-y-4' : '' }}">
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                     alt="{{ $image->title }}"
                                     class="aspect-[4/3] w-full object-cover"
                                     loading="lazy"
                                     onerror="this.parentElement.classList.add('bg-brand-100');this.style.display='none'">
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="card-clay relative p-6 sm:p-8">
                        <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-3xl">
                            <div class="absolute -right-12 -top-12 h-48 w-48 rounded-full bg-brand-100 blur-2xl"></div>
                        </div>
                        <div class="relative grid aspect-[4/3] place-items-center rounded-3xl bg-gradient-to-br from-brand-100 via-brand-50 to-white">
                            <div class="text-center">
                                <span class="mx-auto grid h-24 w-24 place-items-center rounded-full bg-white text-brand-600 shadow-clay">
                                    <svg class="h-14 w-14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <ellipse cx="6.6" cy="7.4" rx="1.9" ry="2.5"/>
                                        <ellipse cx="11.9" cy="5.9" rx="1.9" ry="2.7"/>
                                        <ellipse cx="17.2" cy="7.4" rx="1.9" ry="2.5"/>
                                        <path d="M12 10.6c-2.8 0-5.1 2-5.1 4.4 0 2.1 1.8 3.5 3.5 2.8.6-.2 1.1-.4 1.6-.4s1 .2 1.6.4c1.7.7 3.5-.7 3.5-2.8 0-2.4-2.3-4.4-5.1-4.4z"/>
                                    </svg>
                                </span>
                                <p class="mt-5 font-display text-xl font-bold text-slate-900">Không gian thân thiện</p>
                                <p class="mt-2 max-w-xs text-sm text-slate-500">Sạch sẽ, thoáng mát và an toàn cho thú cưng.</p>
                            </div>
                        </div>

                        <div class="absolute bottom-4 left-4 rounded-2xl bg-white px-4 py-3 shadow-clay">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Khách hàng</p>
                            <p class="font-display text-lg font-bold text-brand-700">10.000+</p>
                        </div>
                        <div class="absolute right-4 top-4 rounded-2xl bg-white px-4 py-3 shadow-clay">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Đánh giá</p>
                            <p class="font-display text-lg font-bold text-accent-600">4.9 / 5</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Stats --}}
        <div class="mt-16 grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="card-clay p-6 text-center">
                    <p class="font-display text-3xl font-bold text-brand-700">{{ $stat['value'] }}</p>
                    <p class="mt-1 text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== SERVICES ===================== --}}
<section id="dich-vu" class="bg-white py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="section-eyebrow">Dịch vụ của chúng tôi</span>
            <h2 class="mt-5 text-3xl font-bold text-slate-900 sm:text-4xl">Chăm sóc đầy đủ, từ phòng bệnh đến điều trị</h2>
            <p class="mt-4 text-lg text-slate-600">Đa dạng dịch vụ chăm sóc sức khỏe và làm đẹp cho thú cưng, đáp ứng mọi nhu cầu.</p>
        </div>

        @forelse ($services as $key => $items)
            @php $meta = $categoryMeta[$key] ?? ['label' => $key, 'desc' => '']; @endphp
            <div class="{{ $loop->first ? 'mt-14' : 'mt-16' }}">
                <div class="flex flex-col gap-2 border-b border-slate-100 pb-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h3 id="{{ $key }}" class="text-2xl font-bold text-slate-900">{{ $meta['label'] }}</h3>
                        @if (!empty($meta['desc']))
                            <p class="mt-1 max-w-2xl text-sm text-slate-500">{{ $meta['desc'] }}</p>
                        @endif
                    </div>
                    <span class="badge-soft w-fit">{{ $items->count() }} dịch vụ</span>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($items as $service)
                        <article class="service-card group flex flex-col overflow-hidden rounded-3xl border border-brand-100/80 bg-white shadow-clay-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-clay-lg">
                            <div class="service-media relative aspect-[16/10] overflow-hidden bg-brand-100">
                                @if ($service->image)
                                    <img src="{{ asset('storage/' . $service->image) }}"
                                         alt="{{ $service->name }}"
                                         class="h-full w-full object-cover"
                                         loading="lazy"
                                         onerror="this.style.display='none'">
                                @else
                                    <div class="grid h-full w-full place-items-center bg-gradient-to-br from-brand-100 to-brand-200/60 text-brand-500">
                                        <svg class="h-14 w-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    </div>
                                @endif
                                <span class="absolute left-4 top-4 badge-soft bg-white/90 backdrop-blur">{{ $meta['label'] }}</span>
                            </div>

                            <div class="flex flex-1 flex-col p-6">
                                <h4 class="text-lg font-bold text-slate-900">{{ $service->name }}</h4>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-500 line-clamp-3">{{ $service->description }}</p>

                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                    <div>
                                        <p class="font-display text-xl font-bold text-brand-700">{{ number_format($service->price) }}đ</p>
                                        <p class="text-xs text-slate-400">{{ $service->duration_minutes }} phút</p>
                                    </div>
                                    <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="inline-flex items-center gap-1 rounded-full bg-brand-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-700">
                                        Đặt lịch
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="card-clay mx-auto mt-14 max-w-2xl p-10 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-brand-100 text-brand-600">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </span>
                <h3 class="mt-5 text-xl font-bold text-slate-900">Dịch vụ đang được cập nhật</h3>
                <p class="mt-2 text-slate-500">Vui lòng liên hệ hotline để được tư vấn dịch vụ phù hợp cho thú cưng.</p>
                <a href="tel:0281234567" class="btn-primary mt-6 px-6 py-3">Gọi tư vấn ngay</a>
            </div>
        @endforelse

        <div class="mt-12 text-center">
            <a href="{{ route('services.index') }}" class="btn-outline">
                Xem tất cả dịch vụ
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ===================== PROCESS ===================== --}}
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="section-eyebrow">Quy trình đơn giản</span>
            <h2 class="mt-5 text-3xl font-bold text-slate-900 sm:text-4xl">Đưa thú cưng đi khám chưa bao giờ dễ hơn</h2>
            <p class="mt-4 text-lg text-slate-600">Chỉ với vài bước, bạn đã có lịch hẹn với bác sĩ phù hợp.</p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $index => $step)
                <div class="relative card-clay card-hover p-6">
                    <span class="absolute -top-4 left-6 grid h-9 w-9 place-items-center rounded-full bg-brand-600 font-display text-sm font-bold text-white shadow-clay-sm">{{ $index + 1 }}</span>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== DOCTORS ===================== --}}
@if ($doctors->count() > 0)
    <section id="doi-ngu-bac-si" class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="section-eyebrow">Đội ngũ chuyên môn</span>
                    <h2 class="mt-5 text-3xl font-bold text-slate-900 sm:text-4xl">Đội ngũ bác sĩ thú y</h2>
                    <p class="mt-4 text-lg text-slate-600">Chuyên môn cao, tận tâm, giàu kinh nghiệm — đặt niềm tin vào tay chúng tôi.</p>
                </div>
                <a href="{{ route('doctors.index') }}" class="btn-outline w-fit shrink-0">
                    Xem tất cả bác sĩ
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($doctors as $doctor)
                    <article class="doctor-card card-clay overflow-hidden text-center">
                        <div class="relative bg-gradient-to-br from-brand-100 via-brand-50 to-white px-6 pb-6 pt-8">
                            @if ($doctor->avatar)
                                <img src="{{ asset('storage/' . $doctor->avatar) }}"
                                     alt="{{ $doctor->name }}"
                                     class="mx-auto h-28 w-28 rounded-full border-4 border-white object-cover shadow-clay-sm"
                                     loading="lazy"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
                                <div class="mx-auto hidden h-28 w-28 place-items-center rounded-full border-4 border-white bg-brand-200 text-brand-700 shadow-clay-sm">
                                    <svg class="h-14 w-14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </div>
                            @else
                                <div class="mx-auto grid h-28 w-28 place-items-center rounded-full border-4 border-white bg-brand-200 text-brand-700 shadow-clay-sm">
                                    <svg class="h-14 w-14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <h3 class="text-lg font-bold text-slate-900">{{ $doctor->name }}</h3>
                            @if ($doctor->specialty)
                                <p class="mt-1 text-sm font-semibold text-brand-600">{{ $doctor->specialty }}</p>
                            @endif
                            @if ($doctor->bio)
                                <p class="mt-3 text-sm leading-relaxed text-slate-500 line-clamp-3">{{ $doctor->bio }}</p>
                            @endif
                            <a href="{{ route('doctors.show', $doctor->id) }}" class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 transition-colors hover:text-brand-800">
                                Xem chi tiết
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- ===================== GALLERY ===================== --}}
@if ($galleryImages->count() > 0)
    <section id="thu-vien-anh" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="section-eyebrow">Không gian phòng khám</span>
                    <h2 class="mt-5 text-3xl font-bold text-slate-900 sm:text-4xl">Thư viện hình ảnh</h2>
                    <p class="mt-4 text-lg text-slate-600">Không gian phòng khám, trang thiết bị và những khoảnh khắc đáng nhớ.</p>
                </div>
                <a href="{{ route('gallery.index') }}" class="btn-outline w-fit shrink-0">Xem thêm hình ảnh</a>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach ($galleryImages as $image)
                    <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" rel="noopener noreferrer" class="gallery-tile group relative aspect-square overflow-hidden rounded-3xl bg-brand-100 shadow-clay-sm">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="{{ $image->title }}"
                             class="h-full w-full object-cover"
                             loading="lazy"
                             onerror="this.style.display='none'">
                        <div class="absolute inset-0 flex items-end bg-gradient-to-t from-brand-950/70 via-brand-950/10 to-transparent p-4 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                            <span class="text-sm font-semibold text-white">{{ $image->title }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- ===================== POSTS ===================== --}}
@if ($latestPosts->count() > 0)
    <section id="tin-tuc" class="bg-white py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <span class="section-eyebrow">Góc kiến thức</span>
                    <h2 class="mt-5 text-3xl font-bold text-slate-900 sm:text-4xl">Tin tức &amp; kiến thức chăm sóc thú cưng</h2>
                    <p class="mt-4 text-lg text-slate-600">Cập nhật kiến thức hữu ích, lời khuyên từ chuyên gia thú y.</p>
                </div>
                <a href="{{ route('posts.index') }}" class="btn-outline w-fit shrink-0">Xem tất cả</a>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($latestPosts as $post)
                    <article class="card-clay card-hover flex flex-col overflow-hidden">
                        <div class="relative aspect-[16/10] overflow-hidden bg-brand-100">
                            @if ($post->thumbnail)
                                <img src="{{ asset('storage/' . $post->thumbnail) }}"
                                     alt="{{ $post->title }}"
                                     class="h-full w-full object-cover"
                                     loading="lazy"
                                     onerror="this.style.display='none'">
                            @else
                                <div class="grid h-full w-full place-items-center bg-gradient-to-br from-brand-100 to-brand-200/60 text-brand-500">
                                    <svg class="h-14 w-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
                                <span class="badge-soft">{{ $post->category }}</span>
                                <time datetime="{{ $post->published_at?->format('c') }}">{{ $post->published_at?->format('d/m/Y') }}</time>
                            </div>
                            <h3 class="mt-3 text-lg font-bold leading-snug text-slate-900 line-clamp-2">
                                <a href="{{ route('posts.show', $post->slug) }}" class="transition-colors hover:text-brand-700">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-500 line-clamp-3">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                            <a href="{{ route('posts.show', $post->slug) }}" class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 transition-colors hover:text-brand-800">
                                Đọc tiếp
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- ===================== TESTIMONIALS ===================== --}}
<section class="py-20 sm:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="section-eyebrow">Khách hàng nói gì</span>
            <h2 class="mt-5 text-3xl font-bold text-slate-900 sm:text-4xl">Được hơn 10.000 khách hàng tin tưởng</h2>
            <p class="mt-4 text-lg text-slate-600">Những chia sẻ chân thành từ các "sen" đã đồng hành cùng phòng khám.</p>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <figure class="card-clay card-hover flex h-full flex-col p-7">
                    <div class="flex gap-1 text-accent-500" aria-label="5 trên 5 sao">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.446a1 1 0 00-.364 1.118l1.287 3.957c.3.922-.755 1.688-1.539 1.118l-3.367-2.446a1 1 0 00-1.175 0l-3.367 2.446c-.783.57-1.838-.196-1.539-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.062 9.385c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.958z"/></svg>
                        @endfor
                    </div>
                    <blockquote class="mt-5 flex-1 leading-relaxed text-slate-600">"{{ $testimonial['quote'] }}"</blockquote>
                    <figcaption class="mt-6 border-t border-slate-100 pt-4">
                        <p class="font-bold text-slate-900">{{ $testimonial['name'] }}</p>
                        <p class="text-sm text-slate-500">{{ $testimonial['pet'] }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== FINAL CTA ===================== --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 py-20 text-white">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:28px_28px] opacity-30" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-sm font-semibold text-white backdrop-blur">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            Đồng hành cùng bạn mỗi ngày
        </span>

        <h2 class="mt-6 text-3xl font-bold text-white sm:text-4xl lg:text-5xl">
            Sẵn sàng chăm sóc cho "bạn nhỏ" của bạn?
        </h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-50/90">
            Đặt lịch khám, tiêm phòng hoặc spa ngay hôm nay. Đội ngũ bác sĩ tận tâm sẽ lo phần còn lại.
        </p>

        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="{{ route('booking.create') }}" class="btn-accent px-8 py-3.5 text-base">
                Đặt lịch ngay
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="tel:0281234567" class="btn-white px-8 py-3.5 text-base">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                Gọi hotline: 028 1234 567
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('heroSlider', () => ({
                current: 0,
                total: {{ max($banners->count(), 1) }},
                timer: null,
                paused: false,
                init() {
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        this.paused = true;
                        return;
                    }
                    this.start();
                },
                start() {
                    this.stop();
                    if (this.total < 2) {
                        return;
                    }
                    this.timer = setInterval(() => this.next(), 6000);
                },
                stop() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                next() {
                    this.current = (this.current + 1) % this.total;
                },
                prev() {
                    this.current = (this.current - 1 + this.total) % this.total;
                },
                goTo(index) {
                    this.current = index;
                },
                pause() {
                    this.stop();
                },
                resume() {
                    if (!this.paused) {
                        this.start();
                    }
                },
                toggle() {
                    this.paused = !this.paused;
                    this.paused ? this.stop() : this.start();
                },
                destroy() {
                    this.stop();
                }
            }));
        });
    </script>
@endpush
