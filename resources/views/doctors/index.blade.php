@extends('layouts.master')

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', $seo['og_image'])
@section('og_type', 'website')

@section('content')
{{-- Page Header --}}
@include('partials.page-hero', [
    'eyebrow' => 'Đội ngũ chuyên môn',
    'title' => 'Đội ngũ bác sĩ thú y',
    'subtitle' => 'Chuyên môn cao, tận tâm, giàu kinh nghiệm - Đặt niềm tin vào tay chúng tôi',
])

<section class="bg-brand-50/40 py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($doctors->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($doctors as $doctor)
                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-brand-100/80 bg-white shadow-clay-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-clay-lg">
                        <div class="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-brand-100 via-brand-50 to-white">
                            @if ($doctor->avatar)
                                <img src="{{ asset('storage/' . $doctor->avatar) }}"
                                     alt="{{ $doctor->name }}"
                                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                     loading="lazy"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
                                <div class="absolute inset-0 hidden place-items-center">
                                    <span class="grid h-24 w-24 place-items-center rounded-full bg-white text-brand-600 shadow-clay">
                                        <svg class="h-12 w-12" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    </span>
                                </div>
                            @else
                                <div class="grid h-full w-full place-items-center">
                                    <span class="grid h-24 w-24 place-items-center rounded-full bg-white text-brand-600 shadow-clay">
                                        <svg class="h-12 w-12" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    </span>
                                </div>
                            @endif
                            @if ($doctor->specialty)
                                <span class="absolute left-4 top-4 badge-soft bg-white/90 backdrop-blur">{{ $doctor->specialty }}</span>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <h2 class="text-lg font-bold text-slate-900">{{ $doctor->name }}</h2>
                            @if ($doctor->specialty)
                                <p class="mt-1 text-sm font-semibold text-brand-600">{{ $doctor->specialty }}</p>
                            @endif
                            @if ($doctor->bio)
                                <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-500 line-clamp-3">{{ $doctor->bio }}</p>
                            @endif

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                <a href="{{ route('doctors.show', $doctor->id) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-700 transition-colors hover:text-brand-800">
                                    Xem chi tiết
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                                <a href="{{ route('booking.create') }}" class="rounded-full bg-brand-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-700">Đặt lịch</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="card-clay mx-auto max-w-xl p-10 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-brand-100 text-brand-600">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </span>
                <h2 class="mt-5 text-xl font-bold text-slate-900">Đội ngũ đang được cập nhật</h2>
                <p class="mt-2 text-slate-500">Thông tin bác sĩ sẽ sớm được chia sẻ tại đây.</p>
                <a href="{{ route('contact') }}" class="btn-primary mt-6 px-6 py-3">Liên hệ tư vấn</a>
            </div>
        @endif
    </div>
</section>

{{-- CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 py-16 text-white">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:28px_28px] opacity-30" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white sm:text-4xl">Muốn gặp bác sĩ nào cụ thể?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-50/90">Xem chi tiết hồ sơ, lịch làm việc và đặt lịch khám trực tiếp với bác sĩ ưng ý.</p>
        <a href="{{ route('booking.create') }}" class="btn-accent mt-8 px-8 py-3.5 text-base">
            Đặt lịch khám
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection
