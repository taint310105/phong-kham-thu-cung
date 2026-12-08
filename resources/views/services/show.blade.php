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
{{-- Breadcrumb --}}
<section class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-sm" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-emerald-600">Trang chủ</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('services.index') }}" class="text-gray-500 hover:text-emerald-600">Dịch vụ</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <span class="text-gray-900 font-medium">{{ $service->name }}</span>
        </nav>
    </div>
</section>

{{-- Service Header --}}
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-start">
            <div>
                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full aspect-[4/3] object-cover rounded-xl shadow-lg">
                @else
                    <div class="w-full aspect-[4/3] bg-gradient-to-br from-emerald-100 to-teal-100 rounded-xl flex items-center justify-center">
                        <svg class="h-24 w-24 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>

            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium">
                        {{ $service->category === 'exam' ? 'Khám bệnh' : ($service->category === 'vaccine' ? 'Tiêm phòng' : 'Spa & Chăm sóc') }}
                    </span>
                </div>

                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">{{ $service->name }}</h1>

                <div class="flex flex-wrap items-center gap-6 mb-6">
                    <div class="flex items-center text-gray-600">
                        <svg class="h-5 w-5 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-medium">{{ $service->duration_minutes }} phút</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <svg class="h-5 w-5 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="font-medium text-2xl text-emerald-600">{{ number_format($service->price) }}đ</span>
                    </div>
                </div>

                <div class="prose prose-emerald max-w-none mb-6">
                    <p class="text-gray-600 leading-relaxed">{{ $service->description ?? 'Chi tiết dịch vụ đang được cập nhật. Vui lòng liên hệ để biết thêm thông tin.' }}</p>
                </div>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="px-8 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition-colors text-lg">
                        Đặt lịch ngay
                    </a>
                    <a href="{{ route('services.index') }}" class="px-8 py-3 border-2 border-emerald-600 text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
                        Xem dịch vụ khác
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Related Services --}}
@if($relatedServices->count() > 0)
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Dịch vụ liên quan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedServices as $related)
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                @if($related->image)
                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-40 object-cover">
                @else
                    <div class="w-full h-40 bg-gray-100 flex items-center justify-center">
                        <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="font-semibold text-gray-900 mb-1">{{ $related->name }}</h3>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-emerald-600">{{ number_format($related->price) }}đ</span>
                        <span class="text-gray-500 text-sm">{{ $related->duration_minutes }} phút</span>
                    </div>
                    <a href="{{ route('services.show', $related->slug) }}" class="mt-3 block w-full text-center px-3 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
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
<section class="py-16 bg-emerald-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Sẵn sàng đặt lịch?</h2>
        <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">Chọn khung giờ phù hợp và đặt lịch dịch vụ {{ $service->name }} ngay hôm nay</p>
        <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="inline-flex items-center px-8 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
            Đặt lịch ngay
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection