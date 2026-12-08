@extends('layouts.master')

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', $seo['og_image'])
@section('og_type', 'website')

@push('head')
    <style>
        .category-tab { transition: all 0.2s ease; }
        .service-card:hover .service-media img { transform: scale(1.06); }
        .service-media img { transition: transform 0.5s ease; }
    </style>
@endpush

@section('content')
@php
    $tabLabels = [
        'exam' => ['label' => 'Khám bệnh', 'icon' => 'stethoscope'],
        'vaccine' => ['label' => 'Tiêm phòng', 'icon' => 'syringe'],
        'spa' => ['label' => 'Spa & Chăm sóc', 'icon' => 'sparkles'],
        'specialist' => ['label' => 'Chuyên khoa', 'icon' => 'shield'],
        'dental' => ['label' => 'Nha khoa', 'icon' => 'tooth'],
    ];
    $tabKeys = $services->keys()->all();
    if (empty($tabKeys)) {
        $tabKeys = ['exam', 'vaccine', 'spa'];
    }
@endphp

{{-- Page Header --}}
@include('partials.page-hero', [
    'eyebrow' => 'Dịch vụ thú y',
    'title' => 'Dịch vụ của chúng tôi',
    'subtitle' => 'Đa dạng dịch vụ chăm sóc sức khỏe và làm đẹp cho thú cưng, đáp ứng mọi nhu cầu',
])

<div x-data="serviceTabs">
    {{-- Category Tabs --}}
    <section class="sticky top-16 z-40 border-b border-brand-100/70 bg-white/90 py-4 backdrop-blur">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-2" role="tablist" aria-label="Danh mục dịch vụ">
                @foreach ($tabKeys as $key)
                    @php $tab = $tabLabels[$key] ?? ['label' => ucfirst($key), 'icon' => 'sparkles']; @endphp
                    <button type="button"
                            role="tab"
                            :aria-selected="activeTab === '{{ $key }}' ? 'true' : 'false'"
                            aria-controls="panel-{{ $key }}"
                            id="tab-{{ $key }}"
                            @click="activeTab = '{{ $key }}'"
                            :class="activeTab === '{{ $key }}' ? 'bg-brand-600 text-white shadow-clay-sm' : 'bg-white text-slate-600 border-brand-200 hover:border-brand-400 hover:text-brand-700'"
                            class="category-tab inline-flex items-center gap-2 rounded-full border-2 px-5 py-2 text-sm font-semibold">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Services Content --}}
    <section class="bg-brand-50/40 py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @foreach ($tabKeys as $key)
                @php
                    $tab = $tabLabels[$key] ?? ['label' => ucfirst($key), 'icon' => 'sparkles'];
                    $items = $services[$key] ?? collect();
                @endphp
                <div id="panel-{{ $key }}" role="tabpanel" aria-labelledby="tab-{{ $key }}" x-show="activeTab === '{{ $key }}'" x-transition.opacity.duration.200ms>
                    <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-900">{{ $tab['label'] }}</h2>
                            <p class="mt-1 text-sm text-slate-500">Chọn dịch vụ phù hợp và đặt lịch trực tuyến.</p>
                        </div>
                        <span class="badge-soft w-fit">{{ $items->count() }} dịch vụ</span>
                    </div>

                    @if ($items->isNotEmpty())
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($items as $service)
                                <article class="service-card flex flex-col overflow-hidden rounded-3xl border border-brand-100/80 bg-white shadow-clay-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-clay-lg">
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
                                        <span class="absolute left-4 top-4 badge-soft bg-white/90 backdrop-blur">{{ $tab['label'] }}</span>
                                    </div>

                                    <div class="flex flex-1 flex-col p-6">
                                        <h3 class="text-lg font-bold text-slate-900">{{ $service->name }}</h3>
                                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-500 line-clamp-3">{{ $service->description }}</p>

                                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                            <div>
                                                <p class="font-display text-xl font-bold text-brand-700">{{ number_format($service->price) }}đ</p>
                                                <p class="text-xs text-slate-400">{{ $service->duration_minutes }} phút</p>
                                            </div>
                                            <div class="flex gap-2">
                                                <a href="{{ route('services.show', $service->slug) }}" class="rounded-full border-2 border-brand-600 px-4 py-2 text-sm font-semibold text-brand-700 transition-colors hover:bg-brand-50">Chi tiết</a>
                                                <a href="{{ route('booking.create', ['service' => $service->id]) }}" class="rounded-full bg-brand-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-700">Đặt lịch</a>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="card-clay mx-auto max-w-xl p-10 text-center">
                            <span class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-brand-100 text-brand-600">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </span>
                            <h3 class="mt-5 text-xl font-bold text-slate-900">Danh mục đang được cập nhật</h3>
                            <p class="mt-2 text-slate-500">Vui lòng liên hệ hotline để được tư vấn dịch vụ phù hợp.</p>
                            <a href="tel:0281234567" class="btn-primary mt-6 px-6 py-3">Gọi tư vấn</a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</div>

{{-- CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 py-16 text-white">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:28px_28px] opacity-30" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white sm:text-4xl">Chưa tìm thấy dịch vụ phù hợp?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-50/90">Liên hệ với chúng tôi để được tư vấn dịch vụ chuyên biệt cho thú cưng của bạn.</p>
        <a href="{{ route('contact') }}" class="btn-accent mt-8 px-8 py-3.5 text-base">
            Liên hệ tư vấn
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('serviceTabs', () => ({
                activeTab: 'exam',
                init() {
                    const hash = window.location.hash.slice(1);
                    if (@json($tabKeys).includes(hash)) {
                        this.activeTab = hash;
                    }
                }
            }));
        });
    </script>
@endpush
