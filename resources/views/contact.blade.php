@extends('layouts.master')

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', asset('images/og-contact.jpg'))
@section('og_type', 'website')

@section('content')
{{-- Page Header --}}
@include('partials.page-hero', [
    'eyebrow' => 'Hỗ trợ 24/7',
    'title' => 'Liên hệ & Đặt lịch',
    'subtitle' => 'Chúng tôi luôn sẵn sàng hỗ trợ bạn và "bạn nhỏ" yêu quý',
])

{{-- Contact Info & Form --}}
<section class="bg-brand-50/40 py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-2">
            {{-- Contact Info --}}
            <div>
                <span class="section-eyebrow">Thông tin phòng khám</span>
                <h2 class="mt-4 text-2xl font-bold text-slate-900">Ghé thăm hoặc gọi cho chúng tôi</h2>

                <div class="mt-6 space-y-4">
                    @php
                        $contactItems = [
                            [
                                'title' => 'Địa chỉ',
                                'body' => '123 Đường ABC, Quận 1, TP.HCM',
                                'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
                                'tone' => 'bg-brand-100 text-brand-700',
                            ],
                            [
                                'title' => 'Điện thoại',
                                'body' => '<a href="tel:0281234567" class="transition-colors hover:text-brand-700">028 1234 567</a>',
                                'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
                                'tone' => 'bg-accent-100 text-accent-600',
                            ],
                            [
                                'title' => 'Email',
                                'body' => '<a href="mailto:info@phongkhamthucung.nauto.io.vn" class="break-all transition-colors hover:text-brand-700">info@phongkhamthucung.nauto.io.vn</a>',
                                'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                                'tone' => 'bg-brand-100 text-brand-700',
                            ],
                            [
                                'title' => 'Giờ làm việc',
                                'body' => 'Thứ 2 – Thứ 7: 08:00 – 17:00<br>Chủ nhật: 08:00 – 12:00',
                                'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                                'tone' => 'bg-accent-100 text-accent-600',
                            ],
                        ];
                    @endphp

                    @foreach ($contactItems as $item)
                        <div class="card-clay flex items-start gap-4 p-5">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl {{ $item['tone'] }}">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-bold text-slate-900">{{ $item['title'] }}</h3>
                                <p class="mt-1 text-slate-600">{!! $item['body'] !!}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Map --}}
                <div class="mt-8">
                    <h3 class="mb-3 font-bold text-slate-900">Bản đồ</h3>
                    <div class="aspect-video overflow-hidden rounded-3xl border border-brand-100 bg-brand-100 shadow-clay-sm">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.5!2d106.6!3d10.7!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDQyJzAwLjQiTiAxMDZcsDM2JzAwLjAiRQ!5e0!3m2!1svi!2s!4v1234567890"
                                title="Bản đồ phòng khám"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            {{-- Booking CTA --}}
            <div class="card-clay relative overflow-hidden p-8">
                <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-brand-100 blur-2xl" aria-hidden="true"></div>

                <div class="relative">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-600 text-white shadow-clay-sm">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>

                    <h2 class="mt-5 text-2xl font-bold text-slate-900">Đặt lịch khám nhanh</h2>
                    <p class="mt-2 text-slate-600">Đặt lịch trực tuyến, chúng tôi sẽ liên hệ xác nhận trong vòng 30 phút.</p>

                    @auth
                        <div class="mt-6 space-y-4">
                            <a href="{{ route('booking.create') }}" class="btn-primary w-full justify-center px-6 py-3.5 text-base">
                                Đặt lịch ngay
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            <p class="text-center text-sm text-slate-500">Hoặc gọi hotline <a href="tel:0281234567" class="font-semibold text-brand-700 hover:text-brand-800">028 1234 567</a> để được hỗ trợ trực tiếp</p>
                        </div>
                    @else
                        <div class="mt-6 space-y-4">
                            <a href="{{ route('login') }}" class="btn-primary w-full justify-center px-6 py-3.5 text-base">
                                Đăng nhập để đặt lịch
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            </a>
                            <p class="text-center text-sm text-slate-500">Chưa có tài khoản? <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:text-brand-800">Đăng ký ngay</a></p>
                            <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                                <span class="h-px flex-1 bg-slate-200"></span>
                                hoặc
                                <span class="h-px flex-1 bg-slate-200"></span>
                            </div>
                            <a href="tel:0281234567" class="btn-outline w-full justify-center px-6 py-3">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                Gọi 028 1234 567
                            </a>
                        </div>
                    @endauth

                    {{-- Quick Info --}}
                    <dl class="mt-8 grid grid-cols-2 gap-4 border-t border-slate-100 pt-6 text-center">
                        <div class="rounded-2xl bg-brand-50 p-4">
                            <dt class="sr-only">Thời gian phản hồi</dt>
                            <dd class="font-display text-2xl font-bold text-brand-700">30'</dd>
                            <dd class="text-sm text-slate-500">Phút phản hồi</dd>
                        </div>
                        <div class="rounded-2xl bg-accent-50 p-4">
                            <dt class="sr-only">Hỗ trợ online</dt>
                            <dd class="font-display text-2xl font-bold text-accent-600">24/7</dd>
                            <dd class="text-sm text-slate-500">Hỗ trợ online</dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex items-start gap-3 rounded-2xl bg-brand-950 p-4 text-brand-100">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-accent-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <p class="text-sm leading-relaxed">Trường hợp khẩn cấp ngoài giờ, vui lòng gọi hotline để được hướng dẫn xử lý kịp thời.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="bg-white py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="section-eyebrow">Giải đáp</span>
            <h2 class="mt-4 text-3xl font-bold text-slate-900 sm:text-4xl">Câu hỏi thường gặp</h2>
            <p class="mt-4 text-lg text-slate-600">Những thắc mắc phổ biến của khách hàng trước khi đến phòng khám.</p>
        </div>

        <div class="mx-auto mt-10 max-w-3xl space-y-3">
            @php
                $faqs = [
                    ['Làm thế nào để đặt lịch khám?', 'Bạn có thể đặt lịch online qua website, gọi hotline 028 1234 567, hoặc đến trực tiếp phòng khám.'],
                    ['Cần mang gì khi đưa thú cưng đi khám?', 'Mang sổ tiêm phòng (nếu có), lịch sử bệnh án cũ, và mẫu phân/nước tiểu nếu bác sĩ yêu cầu.'],
                    ['Phòng khám có chấp nhận bảo hiểm thú cưng không?', 'Hiện tại chúng tôi chưa kết nối trực tiếp với bảo hiểm, nhưng cung cấp hóa đơn chi tiết để bạn hoàn trả.'],
                    ['Có dịch vụ khám tại nhà không?', 'Hiện tại chúng tôi chỉ khám tại phòng khám. Dịch vụ khám tại nhà đang trong kế hoạch phát triển.'],
                    ['Thú cưng sợ bác sĩ, có cách nào giúp đỡ không?', 'Nên mang đồ chơi/thức ăn yêu thích, đến sớm 10 phút để thú cưng quen không gian, và báo cho bác sĩ biết.'],
                ];
            @endphp

            @foreach ($faqs as $faq)
                <details class="group rounded-2xl border border-brand-100 bg-brand-50/50 p-5 open:bg-white open:shadow-clay-sm">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
                        <span>{{ $faq[0] }}</span>
                        <svg class="h-5 w-5 shrink-0 text-brand-600 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <p class="mt-3 leading-relaxed text-slate-600">{{ $faq[1] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endsection
