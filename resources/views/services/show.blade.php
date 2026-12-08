</section>    </div>
        </a>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            Đặt lịch ngay
        <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="inline-flex items-center px-8 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
        <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">Chọn khung giờ phù hợp và đặt lịch dịch vụ {{ $service->name }} ngay hôm nay</p>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Sẵn sàng đặt lịch?</h2>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="py-16 bg-emerald-600 text-white">
{{-- CTA --}}

@endif
</section>
    </div>
        </div>
            @endforeach
            </article>
                </div>
                    </a>
                        Xem chi tiết
                       class="mt-3 block w-full text-center px-3 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    <a href="{{ route('services.show', $related->slug) }}"
                    </div>
                        <span class="text-gray-500 text-sm">{{ $related->duration_minutes }} phút</span>
                        <span class="text-lg font-bold text-emerald-600">{{ number_format($related->price) }}đ</span>
                    <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900 mb-1">{{ $related->name }}</h3>
                <div class="p-4">
                @endif
                    </div>
                        <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <div class="w-full h-40 bg-gray-100 flex items-center justify-center">
                @else
                         class="w-full h-40 object-cover">
                         alt="{{ $related->name }}"
                    <img src="{{ asset('storage/' . $related->image) }}"
                @if($related->image)
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
            @foreach($relatedServices as $related)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Dịch vụ liên quan</h2>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-12 bg-gray-50">
@if($relatedServices->count() > 0)
{{-- Related Services --}}

</section>
    </div>
        </div>
            </div>
                </div>
                    </a>
                        Xem dịch vụ khác
                       class="px-8 py-3 border-2 border-emerald-600 text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
                    <a href="{{ route('services.index') }}"
                    </a>
                        Đặt lịch ngay
                       class="px-8 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition-colors text-lg">
                    <a href="{{ route('booking.create', ['service' => $service->id]) }}"
                <div class="flex flex-wrap gap-4">

                </div>
                    <p class="text-gray-600 leading-relaxed">{{ $service->description ?? 'Chi tiết dịch vụ đang được cập nhật. Vui lòng liên hệ để biết thêm thông tin.' }}</p>
                <div class="prose prose-emerald max-w-none mb-6">

                </div>
                    </div>
                        <span class="font-medium text-2xl text-emerald-600">{{ number_format($service->price) }}đ</span>
                        <svg class="h-5 w-5 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="flex items-center text-gray-600">
                    </div>
                        <span class="font-medium">{{ $service->duration_minutes }} phút</span>
                        <svg class="h-5 w-5 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="flex items-center text-gray-600">
                <div class="flex flex-wrap items-center gap-6 mb-6">

                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">{{ $service->name }}</h1>

                </div>
                    </span>
                        {{ $service->category === 'exam' ? 'Khám bệnh' : ($service->category === 'vaccine' ? 'Tiêm phòng' : 'Spa & Chăm sóc') }}
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium">
                <div class="flex items-center space-x-2 mb-4">
            <div>

            </div>
                @endif
                    </div>
                        <svg class="h-24 w-24 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <div class="w-full aspect-[4/3] bg-gradient-to-br from-emerald-100 to-teal-100 rounded-xl flex items-center justify-center">
                @else
                         class="w-full aspect-[4/3] object-cover rounded-xl shadow-lg">
                         alt="{{ $service->name }}"
                    <img src="{{ asset('storage/' . $service->image) }}"
                @if($service->image)
            <div>
        <div class="grid lg:grid-cols-2 gap-12 items-start">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-12 bg-white">
{{-- Service Header --}}

</section>
    </div>
        </nav>
            <span class="text-gray-900 font-medium">{{ $service->name }}</span>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('services.index') }}" class="text-gray-500 hover:text-emerald-600">Dịch vụ</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-emerald-600">Trang chủ</a>
        <nav class="flex items-center space-x-2 text-sm" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="bg-gray-50 py-4">
{{-- Breadcrumb --}}

@endpush
    </script>
    }
        "category": "{{ $service->category }}"
        },
            "availability": "https://schema.org/InStock"
            "priceCurrency": "VND",
            "price": "{{ $service->price }}",
            "@type": "Offer",
        "offers": {
        },
            }
                "addressCountry": "VN"
                "addressRegion": "TP.HCM",
                "addressLocality": "Quận 1",
                "streetAddress": "123 Đường ABC",
                "@type": "PostalAddress",
            "address": {
            "telephone": "0281234567",
            "url": "{{ config('app.url') }}",
            "name": "{{ config('app.name') }}",
            "@type": "LocalBusiness",
        "provider": {
        "description": "{{ $service->description ?? 'Dịch vụ ' . $service->name . ' tại ' . config('app.name') }}",
        "name": "{{ $service->name }}",
        "@type": "Service",
        "@context": "https://schema.org",
    {
    <script type="application/ld+json">
    <!-- Service Schema.org JSON-LD -->
@push('head')

@section('canonical_url', route('services.show', $service->slug))
@section('og_type', $seo['og_type'] ?? 'article')
@section('og_image', $seo['og_image'])
@section('meta_keywords', $seo['meta_keywords'])
@section('meta_description', $seo['meta_description'])
@section('title', $seo['title'])

@extends('layouts.master')
