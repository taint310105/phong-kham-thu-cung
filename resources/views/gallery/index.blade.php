@endpush    </script>
        });
            }));
                }
                    clearInterval(this.interval);
                destroy() {
                },
                    this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                prev() {
                },
                    this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                next() {
                },
                    this.interval = setInterval(() => this.next(), 5000);
                init() {
                interval: null,
                totalSlides: {{ $banners->count() }},
                currentSlide: 0,
            Alpine.data('gallerySlider', () => ({
        document.addEventListener('alpine:init', () => {
    <script>
@push('scripts')

</section>
    </div>
        </a>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            Đặt lịch tham quan
        <a href="{{ route('booking.create') }}" class="inline-flex items-center px-8 py-3 bg-white text-purple-600 font-semibold rounded-lg hover:bg-purple-50 transition-colors text-lg">
        <p class="text-purple-100 text-lg mb-8 max-w-2xl mx-auto">Đặt lịch khám để được tham quan cơ sở vật chất và gặp gỡ đội ngũ bác sĩ</p>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Muốn đến trực tiếp xem phòng khám?</h2>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="py-16 bg-purple-600 text-white">
{{-- CTA --}}

</section>
    </div>
        @endif
            </div>
                <p class="text-gray-500 text-lg">Chưa có hình ảnh nào trong thư viện</p>
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <div class="text-center py-16">
        @else
            </div>
                {{ $galleryImages->links() }}
            <div class="flex justify-center">
            {{-- Pagination --}}

            </div>
                @endforeach
                </article>
                    </div>
                        <p class="text-white text-center font-medium opacity-0 group-hover:opacity-100 transition-opacity transform translate-y-2 group-hover:translate-y-0">{{ $image->title }}</p>
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-colors flex items-center justify-center p-4">
                    </a>
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                             alt="{{ $image->title }}"
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                    <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" rel="noopener noreferrer">
                <article class="gallery-item group relative aspect-square overflow-hidden rounded-xl shadow-sm bg-gray-100">
                @foreach($galleryImages as $image)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
        @if($galleryImages->isNotEmpty())
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-12 bg-gray-50">
{{-- Gallery Grid --}}

@endif
</section>
    </div>
        </div>
            @endif
            </div>
                @endforeach
                            aria-label="Ảnh {{ $index + 1 }}"></button>
                            class="w-2.5 h-2.5 rounded-full transition-all hover:bg-white pointer-events-auto"
                            :class="currentSlide === {{ $index }} ? 'bg-white' : 'bg-white/50'"
                    <button @click="currentSlide = {{ $index }}"
                @foreach($banners as $index => $banner)
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
            {{-- Dots --}}

            </div>
                </button>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        aria-label="Ảnh sau">
                        class="pointer-events-auto p-3 bg-white/20 hover:bg-white/30 rounded-full text-white transition-colors"
                <button @click="next()"
                </button>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        aria-label="Ảnh trước">
                        class="pointer-events-auto p-3 bg-white/20 hover:bg-white/30 rounded-full text-white transition-colors"
                <button @click="prev()"
            <div class="absolute inset-0 flex items-center justify-between px-4 pointer-events-none">
            @if($banners->count() > 1)
            {{-- Navigation --}}

            </div>
                </div>
                    @endforeach
                        </div>
                            @endif
                                </a>
                                         class="w-full aspect-[16/9] object-cover">
                                         alt="{{ $banner->title }}"
                                    <img src="{{ asset('storage/' . $banner->image_path) }}"
                                <a href="{{ $banner->link_url ?? '#' }}">
                            @if($banner->image_path)
                        <div class="w-full flex-shrink-0">
                    @foreach($banners as $banner)
                <div class="flex" :style="{ transform: 'translateX(-' + (currentSlide * 100) + '%)' }" x-transition>
            <div class="overflow-hidden rounded-xl shadow-lg">
        <div class="relative" x-data="{ currentSlide: 0, interval: null }" x-init="interval = setInterval(() => next(), 5000)">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-8 bg-white">
@if($banners->count() > 0)
{{-- Banner Slider --}}

</section>
    </div>
        <p class="text-xl text-purple-100 max-w-2xl mx-auto">Không gian phòng khám, trang thiết bị, đội ngũ y tế và những khoảnh khắc chăm sóc thú cưng</p>
        <h1 class="text-4xl sm:text-5xl font-bold mb-4">Thư viện hình ảnh</h1>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="bg-gradient-to-r from-purple-600 to-indigo-700 text-white py-16">
{{-- Page Header --}}

@section('og_type', 'website')
@section('og_image', $seo['og_image'])
@section('meta_keywords', $seo['meta_keywords'])
@section('meta_description', $seo['meta_description'])
@section('title', $seo['title'])

@extends('layouts.master')
