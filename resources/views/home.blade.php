@extends('layouts.master')

@php use Illuminate\Support\Str; @endphp

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', $seo['og_image'])
@section('og_type', 'website')

@section('content')

@push('head')
    <!-- Homepage specific styles -->
    <style>
        .hero-slide { transition: opacity 0.5s ease-in-out; }
        .service-card:hover .service-icon { transform: scale(1.1); }
        .service-icon { transition: transform 0.3s ease; }
        .doctor-card:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
        .doctor-card { transition: all 0.3s ease; }
        .gallery-item:hover img { transform: scale(1.05); }
        .gallery-item img { transition: transform 0.3s ease; }
    </style>
@endpush

{{-- Hero Banner / Slider --}}
@if($banners->count() > 0)
<section class="relative" aria-label="Banner chính">
    <div class="relative h-[500px] sm:h-[600px] overflow-hidden">
        @foreach($banners as $index => $banner)
            <div class="hero-slide absolute inset-0 {{ $index === 0 ? 'block' : 'hidden' }}"
                 x-show="currentSlide === {{ $index }}"
                 x-transition:enter="transition-opacity duration-500"
                 x-transition:leave="transition-opacity duration-500"
                 role="group"
                 aria-roledescription="slide"
                 aria-label="{{ $index + 1 }} / {{ $banners->count() }}">
                @if($banner->image_path)
                    <img src="{{ asset('storage/' . $banner->image_path) }}"
                         alt="{{ $banner->title }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-r from-emerald-500 to-teal-600 flex items-center justify-center">
                        <span class="text-white text-3xl font-bold">{{ $banner->title }}</span>
                    </div>
                @endif
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="absolute inset-0 flex items-center justify-center px-4">
                    <div class="max-w-4xl text-center text-white">
                        <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold mb-4 animate-fade-in-down">{{ $banner->title }}</h1>
                        @if($banner->link_url)
                            <a href="{{ $banner->link_url }}"
                               class="inline-block px-8 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg animate-fade-in-up">
                                Đặt lịch ngay
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        {{-- Navigation arrows --}}
        @if($banners->count() > 1)
        <div x-data="{ currentSlide: 0, interval: null }"
             x-init="interval = setInterval(() => { currentSlide = (currentSlide + 1) % {{ $banners->count() }} }, 5000)"
             class="absolute inset-0 flex items-center justify-between px-4">
            <button @click="currentSlide = (currentSlide - 1 + {{ $banners->count() }}) % {{ $banners->count() }}"
                    class="p-3 bg-white/20 hover:bg-white/30 rounded-full text-white transition-colors"
                    aria-label="Slide trước">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button @click="currentSlide = (currentSlide + 1) % {{ $banners->count() }}"
                    class="p-3 bg-white/20 hover:bg-white/30 rounded-full text-white transition-colors"
                    aria-label="Slide sau">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        {{-- Dots indicator --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex space-x-2">
            @foreach($banners as $index => $banner)
                <button @click="currentSlide = {{ $index }}"
                        :class="currentSlide === {{ $index }} ? 'bg-white' : 'bg-white/50'"
                        class="w-2.5 h-2.5 rounded-full transition-all hover:bg-white"
                        aria-label="Đến slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

{{-- Quick CTA Bar --}}
<section class="bg-emerald-600 py-4 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left">
        <div class="flex items-center space-x-3">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span class="font-medium">Đặt lịch khám online - Nhanh chóng, tiện lợi</span>
        </div>
        <a href="{{ route('booking.create') }}"
           class="px-6 py-2 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors whitespace-nowrap">
            Đặt lịch ngay
        </a>
        <div class="flex items-center space-x-3">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <span class="font-medium">Hotline: 028 1234 567</span>
        </div>
    </div>
</section>

{{-- About / Intro --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-6">Chăm sóc toàn diện cho thú cưng yêu quý</h2>
                <p class="text-gray-600 text-lg mb-4 leading-relaxed">
                    {{ config('app.name') }} là phòng khám thú cưng uy tín tại TP.HCM với đội ngũ bác sĩ giàu kinh nghiệm,
                    trang thiết bị y tế hiện đại và không gian thân thiện. Chúng tôi cam kết mang đến dịch vụ chăm sóc
                    sức khỏe tốt nhất cho "bạn nhỏ" của bạn.
                </p>
                <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                    Từ khám bệnh tổng quát, tiêm phòng theo chuẩn quốc tế, đến spa chăm sóc lông và phẫu thuật chuyên khoa -
                    tất cả đều có sẵn tại một nơi. Hệ thống đặt lịch online giúp bạn chủ động quản lý lịch hẹn mọi lúc, mọi nơi.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('services.index') }}" class="px-6 py-3 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition-colors">
                        Xem tất cả dịch vụ
                    </a>
                    <a href="{{ route('doctors.index') }}" class="px-6 py-3 border-2 border-emerald-600 text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors">
                        Gặp đội ngũ bác sĩ
                    </a>
                </div>
            </div>
            <div class="relative">
                @if($galleryImages->count() > 0)
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($galleryImages->take(4) as $image)
                            <div class="aspect-[4/3] overflow-hidden rounded-xl shadow-lg">
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                     alt="{{ $image->title }}"
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="aspect-[4/3] bg-gradient-to-br from-emerald-100 to-teal-100 rounded-xl flex items-center justify-center">
                        <svg class="h-24 w-24 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Services --}}
<section class="py-16 bg-gray-50" id="dich-vu">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Dịch vụ của chúng tôi</h2>
            <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Đa dạng dịch vụ chăm sóc sức khỏe và làm đẹp cho thú cưng, đáp ứng mọi nhu cầu</p>
        </div>

        @foreach(['exam' => ['label' => 'Khám bệnh', 'icon' => 'stethoscope', 'color' => 'blue'], 'vaccine' => ['label' => 'Tiêm phòng', 'icon' => 'syringe', 'color' => 'green'], 'spa' => ['label' => 'Spa & Chăm sóc', 'icon' => 'sparkles', 'color' => 'purple']] as $key => $category)
            @if(isset($services[$key]))
            <div class="mb-16">
                <h3 id="{{ $key }}" class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <span class="w-10 h-10 rounded-lg bg-{{ $category['color'] }}-100 text-{{ $category['color'] }}-600 flex items-center justify-center mr-3">
                        @if($category['icon'] === 'stethoscope')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        @elseif($category['icon'] === 'syringe')
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010.986 9H7a2 2 0 00-2 2v4a2 2 0 002 2h4a2 2 0 002-2v-.5a1 1 0 011-1h.5a1 1 0 011 1v.5a2 2 0 002 2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-3.5a1 1 0 01-.862-1.5l3.197-2.132a1 1 0 00-.338-1.342 1 1 0 00-1.342.338z"/></svg>
                        @else
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.52 0-1.029.212-1.39.563a6.195 6.195 0 00-.29 2.866L5 14.5M9.75 3.104c.52 0 1.029.212 1.39.563a6.195 6.195 0 01.29 2.866l-2.81 8.436M15 15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12.75V6.563c0-1.027.54-1.955 1.357-2.431a25.054 25.054 0 014.478 0A2.237 2.237 0 0110.5 4.5h.113M15 15l3-3m0 0l-3-3m3 3H9"/></svg>
                        @endif
                    </span>
                    {{ $category['label'] }}
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($services[$key] as $service)
                    <article class="service-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}"
                                 alt="{{ $service->name }}"
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                                <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        <div class="p-6">
                            <h4 class="text-xl font-semibold text-gray-900 mb-2">{{ $service->name }}</h4>
                            <p class="text-gray-600 mb-4 line-clamp-3">{{ $service->description }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-bold text-emerald-600">{{ number_format($service->price) }}đ</span>
                                <span class="text-gray-500 text-sm">{{ $service->duration_minutes }} phút</span>
                            </div>
                            <a href="{{ route('booking.create', ['service' => $service->id]) }}"
                               class="mt-4 block w-full text-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium transition-colors">
                                Đặt lịch
                            </a>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

        <div class="text-center mt-8">
            <a href="{{ route('services.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-emerald-600 text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors">
                Xem tất cả dịch vụ
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- Doctors Team --}}
<section class="py-16 bg-white" id="doi-ngu-bac-si">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Đội ngũ bác sĩ thú y</h2>
            <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Chuyên môn cao, tận tâm, giàu kinh nghiệm - Đặt niềm tin vào tay chúng tôi</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($doctors as $doctor)
            <article class="doctor-card bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden text-center p-6">
                @if($doctor->avatar)
                    <img src="{{ asset('storage/' . $doctor->avatar) }}"
                         alt="{{ $doctor->name }}"
                         class="w-32 h-32 mx-auto mb-4 rounded-full object-cover border-4 border-emerald-100">
                @else
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-emerald-100 flex items-center justify-center border-4 border-emerald-100">
                        <svg class="h-16 w-16 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                @endif
                <h4 class="text-xl font-bold text-gray-900">{{ $doctor->name }}</h4>
                @if($doctor->specialty)
                    <p class="text-emerald-600 font-medium mb-2">{{ $doctor->specialty }}</p>
                @endif
                @if($doctor->bio)
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $doctor->bio }}</p>
                @endif
                <a href="{{ route('doctors.show', $doctor->id) }}"
                   class="inline-flex items-center text-emerald-600 hover:text-emerald-700 font-medium text-sm transition-colors">
                    Xem chi tiết
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('doctors.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-emerald-600 text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors">
                Xem tất cả bác sĩ
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- Gallery --}}
@if($galleryImages->count() > 0)
<section class="py-16 bg-gray-50" id="thu-vien-anh">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Thư viện hình ảnh</h2>
            <p class="text-gray-600 mt-2 max-w-2xl mx-auto">Không gian phòng khám, trang thiết bị và những khoảnh khắc đáng nhớ</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($galleryImages as $image)
            <article class="gallery-item group relative aspect-square overflow-hidden rounded-xl shadow-sm">
                <img src="{{ asset('storage/' . $image->image_path) }}"
                     alt="{{ $image->title }}"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-colors flex items-center justify-center">
                    <span class="text-white text-lg font-medium opacity-0 group-hover:opacity-100 transition-opacity">{{ $image->title }}</span>
                </div>
            </article>
            @endforeach
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('gallery.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-emerald-600 text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors">
                Xem thêm hình ảnh
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- Latest Posts --}}
@if($latestPosts->count() > 0)
<section class="py-16 bg-white" id="tin-tuc">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-12">
            <div>
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Tin tức & Kiến thức chăm sóc thú cưng</h2>
                <p class="text-gray-600 mt-2">Cập nhật kiến thức hữu ích, lời khuyên từ chuyên gia thú y</p>
            </div>
            <a href="{{ route('posts.index') }}" class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 border-2 border-emerald-600 text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors">
                Xem tất cả
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($latestPosts as $post)
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                @if($post->thumbnail)
                    <img src="{{ asset('storage/' . $post->thumbnail) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                        <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                @endif
                <div class="p-6">
                    <div class="flex items-center space-x-2 text-sm text-gray-500 mb-3">
                        <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full">{{ $post->category }}</span>
                        <time datetime="{{ $post->published_at?->format('c') }}">{{ $post->published_at?->format('d/m/Y') }}</time>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">
                        <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-emerald-600 transition-colors">{{ $post->title }}</a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                    <a href="{{ route('posts.show', $post->slug) }}"
                       class="inline-flex items-center text-emerald-600 hover:text-emerald-700 font-medium text-sm transition-colors">
                        Đọc tiếp
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="py-16 bg-emerald-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Sẵn sàng chăm sóc cho "bạn nhỏ" của bạn?</h2>
        <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">Đặt lịch khám, tiêm phòng hoặc spa ngay hôm nay. Đội ngũ bác sĩ tận tâm sẽ lo phần còn lại.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('booking.create') }}"
               class="px-8 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
                Đặt lịch ngay
            </a>
            <a href="tel:0281234567"
               class="px-8 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white/10 transition-colors text-lg">
                Gọi hotline: 028 1234 567
            </a>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        // Hero slider auto-play
        document.addEventListener('alpine:init', () => {
            Alpine.data('heroSlider', () => ({
                currentSlide: 0,
                totalSlides: {{ $banners->count() }},
                interval: null,
                init() {
                    this.interval = setInterval(() => this.next(), 5000);
                },
                next() {
                    this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                },
                prev() {
                    this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                },
                goTo(slide) {
                    this.currentSlide = slide;
                },
                destroy() {
                    clearInterval(this.interval);
                }
            }));
        });
    </script>
@endpush

@endsection