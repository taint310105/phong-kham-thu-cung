@extends('layouts.master')

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', $seo['og_image'])
@section('og_type', 'website')

@section('content')
{{-- Page Header --}}
@include('partials.page-hero', [
    'eyebrow' => 'Không gian phòng khám',
    'title' => 'Thư viện hình ảnh',
    'subtitle' => 'Không gian phòng khám, trang thiết bị, đội ngũ y tế và những khoảnh khắc chăm sóc thú cưng',
])

{{-- Banner Slider --}}
@if ($banners->count() > 0)
    <section class="bg-white pt-12 sm:pt-16" aria-label="Banner nổi bật">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl shadow-clay" x-data="gallerySlider" @mouseenter="pause()" @mouseleave="resume()" @focusin="pause()" @focusout="resume()">
                <div class="flex transition-transform duration-700 ease-out" :style="{ transform: 'translateX(-' + (currentSlide * 100) + '%)' }">
                    @foreach ($banners as $banner)
                        <div class="w-full shrink-0">
                            @if ($banner->image_path)
                                <a href="{{ $banner->link_url ?? '#' }}" class="block">
                                    <img src="{{ asset('storage/' . $banner->image_path) }}"
                                         alt="{{ $banner->title }}"
                                         class="aspect-[16/9] w-full object-cover"
                                         loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                         onerror="this.style.display='none'">
                                </a>
                            @else
                                <div class="grid aspect-[16/9] w-full place-items-center bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 p-8 text-center">
                                    <p class="max-w-xl font-display text-2xl font-bold text-white sm:text-3xl">{{ $banner->title }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($banners->count() > 1)
                    {{-- Arrows --}}
                    <div class="pointer-events-none absolute inset-0 flex items-center justify-between px-4">
                        <button type="button" @click="prev()" class="pointer-events-auto grid h-10 w-10 place-items-center rounded-full border border-white/30 bg-white/20 text-white backdrop-blur transition-colors hover:bg-white/35" aria-label="Ảnh trước">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" @click="next()" class="pointer-events-auto grid h-10 w-10 place-items-center rounded-full border border-white/30 bg-white/20 text-white backdrop-blur transition-colors hover:bg-white/35" aria-label="Ảnh sau">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    {{-- Dots --}}
                    <div class="absolute bottom-4 left-1/2 flex -translate-x-1/2 items-center gap-2">
                        @foreach ($banners as $index => $banner)
                            <button type="button" @click="goTo({{ $index }})" :class="currentSlide === {{ $index }} ? 'bg-white w-7' : 'bg-white/50 w-2.5'" class="h-2.5 rounded-full transition-all duration-300" aria-label="Ảnh {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

{{-- Gallery Grid --}}
<section class="bg-brand-50/40 py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($galleryImages->isNotEmpty())
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                @foreach ($galleryImages as $image)
                    <article class="group relative aspect-square overflow-hidden rounded-3xl bg-brand-100 shadow-clay-sm">
                        <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" rel="noopener noreferrer" class="block h-full w-full">
                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                 alt="{{ $image->title }}"
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                 loading="lazy"
                                 onerror="this.style.display='none'">
                            <span class="absolute inset-0 flex items-end bg-gradient-to-t from-brand-950/75 via-brand-950/10 to-transparent p-4 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                <span class="text-sm font-semibold text-white">{{ $image->title }}</span>
                            </span>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $galleryImages->links() }}
            </div>
        @else
            <div class="card-clay mx-auto max-w-xl p-10 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-brand-100 text-brand-600">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
                <h2 class="mt-5 text-xl font-bold text-slate-900">Thư viện đang được cập nhật</h2>
                <p class="mt-2 text-slate-500">Hình ảnh phòng khám sẽ sớm được chia sẻ tại đây.</p>
            </div>
        @endif
    </div>
</section>

{{-- CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 py-16 text-white">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:28px_28px] opacity-30" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white sm:text-4xl">Muốn đến trực tiếp xem phòng khám?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-50/90">Đặt lịch khám để được tham quan cơ sở vật chất và gặp gỡ đội ngũ bác sĩ.</p>
        <a href="{{ route('booking.create') }}" class="btn-accent mt-8 px-8 py-3.5 text-base">
            Đặt lịch tham quan
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('gallerySlider', () => ({
                currentSlide: 0,
                totalSlides: {{ max($banners->count(), 1) }},
                interval: null,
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
                    if (this.totalSlides < 2) {
                        return;
                    }
                    this.interval = setInterval(() => this.next(), 5000);
                },
                stop() {
                    if (this.interval) {
                        clearInterval(this.interval);
                        this.interval = null;
                    }
                },
                next() {
                    this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                },
                prev() {
                    this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                },
                goTo(index) {
                    this.currentSlide = index;
                },
                pause() {
                    this.stop();
                },
                resume() {
                    if (!this.paused) {
                        this.start();
                    }
                },
                destroy() {
                    this.stop();
                }
            }));
        });
    </script>
@endpush
