@extends('layouts.master')

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', $seo['og_image'])
@section('og_type', $seo['og_type'] ?? 'article')
@section('canonical_url', route('services.show', $service->slug))

@push('head')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Service",
        "name": "{{ $service->name }}",
        "description": "{{ $service->description ?? 'Dịch vụ ' . $service->name . ' tại ' . config('app.name') }}",
        "provider": {
            "@type": "LocalBusiness",
            "name": "{{ config('app.name') }}",
            "url": "{{ config('app.url') }}",
            "telephone": "0281234567",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "123 Đường ABC",
                "addressLocality": "Quận 1",
                "addressRegion": "TP.HCM",
                "addressCountry": "VN"
            }
        },
        "offers": {
            "@type": "Offer",
            "price": "{{ $service->price }}",
            "priceCurrency": "VND",
            "availability": "https://schema.org/InStock"
        },
        "category": "{{ $service->category }}"
    }
    </script>
@endpush

@section('content')
@include('partials.breadcrumbs', ['items' => [
    ['label' => 'Trang chủ', 'url' => route('home')],
    ['label' => 'Dịch vụ', 'url' => route('services.index')],
    ['label' => $service->name],
]])

@php
    $categoryLabel = [
        'exam' => 'Khám bệnh',
        'vaccine' => 'Tiêm phòng',
        'spa' => 'Spa & Chăm sóc',
        'specialist' => 'Chuyên khoa',
        'dental' => 'Nha khoa',
    ][$service->category] ?? ucfirst((string) $service->category);
@endphp

{{-- Service Header --}}
<section class="bg-brand-50/40 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-start gap-8 lg:grid-cols-2 lg:gap-12">
            <div class="card-clay overflow-hidden p-2">
                @if ($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}"
                         alt="{{ $service->name }}"
                         class="aspect-[4/3] w-full rounded-3xl object-cover"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
                    <div class="hidden aspect-[4/3] w-full place-items-center rounded-3xl bg-gradient-to-br from-brand-100 to-brand-200/60 text-brand-500">
                        <svg class="h-24 w-24" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                @else
                    <div class="grid aspect-[4/3] w-full place-items-center rounded-3xl bg-gradient-to-br from-brand-100 via-brand-50 to-white text-brand-500">
                        <div class="text-center">
                            <svg class="mx-auto h-24 w-24" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            <p class="mt-3 font-display text-lg font-bold text-brand-700">{{ $service->name }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <div>
                <span class="badge-soft">{{ $categoryLabel }}</span>

                <h1 class="mt-4 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $service->name }}</h1>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2 rounded-2xl bg-white px-4 py-3 shadow-clay-sm">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-100 text-brand-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Thời lượng</p>
                            <p class="font-bold text-slate-900">{{ $service->duration_minutes }} phút</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 rounded-2xl bg-white px-4 py-3 shadow-clay-sm">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-accent-100 text-accent-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Chi phí</p>
                            <p class="font-bold text-accent-600">{{ number_format($service->price) }}đ</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 leading-relaxed text-slate-600">
                    {{ $service->description ?? 'Chi tiết dịch vụ đang được cập nhật. Vui lòng liên hệ để biết thêm thông tin.' }}
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="btn-primary px-7 py-3.5 text-base">
                        Đặt lịch ngay
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('services.index') }}" class="btn-outline px-7 py-3.5 text-base">
                        Xem dịch vụ khác
                    </a>
                </div>

                <div class="mt-6 flex items-start gap-3 rounded-2xl border border-brand-100 bg-white p-4 text-sm text-slate-600">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <p>Chi phí minh bạch, được tư vấn rõ ràng trước khi thực hiện. Không phát sinh phí ngoài báo giá.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Services --}}
@if ($relatedServices->count() > 0)
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="section-eyebrow">Có thể bạn cần</span>
                    <h2 class="mt-4 text-2xl font-bold text-slate-900 sm:text-3xl">Dịch vụ liên quan</h2>
                </div>
                <a href="{{ route('services.index') }}" class="btn-outline w-fit shrink-0">Xem tất cả</a>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($relatedServices as $related)
                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-brand-100/80 bg-white shadow-clay-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-clay-lg">
                        <div class="relative aspect-[16/10] overflow-hidden bg-brand-100">
                            @if ($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}"
                                     alt="{{ $related->name }}"
                                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                     loading="lazy"
                                     onerror="this.style.display='none'">
                            @else
                                <div class="grid h-full w-full place-items-center bg-gradient-to-br from-brand-100 to-brand-200/60 text-brand-500">
                                    <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="font-bold text-slate-900">{{ $related->name }}</h3>
                            <div class="mt-3 flex items-center justify-between">
                                <span class="font-display text-lg font-bold text-brand-700">{{ number_format($related->price) }}đ</span>
                                <span class="text-sm text-slate-400">{{ $related->duration_minutes }} phút</span>
                            </div>
                            <a href="{{ route('services.show', $related->slug) }}" class="btn-outline mt-5 w-full justify-center px-3 py-2 text-sm">
                                Xem chi tiết
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 py-16 text-white">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:28px_28px] opacity-30" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white sm:text-4xl">Sẵn sàng đặt lịch?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-50/90">Chọn khung giờ phù hợp và đặt lịch dịch vụ {{ $service->name }} ngay hôm nay.</p>
        <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="btn-accent mt-8 px-8 py-3.5 text-base">
            Đặt lịch ngay
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection
