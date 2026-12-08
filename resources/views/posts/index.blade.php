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
        "@type": "Blog",
        "name": "{{ config('app.name') }} - Tin tức & Kiến thức",
        "description": "{{ $seo['meta_description'] }}",
        "url": "{{ route('posts.index') }}",
        "publisher": {
            "@type": "Organization",
            "name": "{{ config('app.name') }}",
            "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('images/logo.png') }}"
            }
        }
    }
    </script>
@endpush

@section('content')
{{-- Page Header --}}
@include('partials.page-hero', [
    'eyebrow' => 'Góc kiến thức',
    'title' => 'Tin tức & Kiến thức',
    'subtitle' => 'Cập nhật tin tức, kiến thức chăm sóc thú cưng, dinh dưỡng, lịch tiêm phòng từ chuyên gia thú y',
])

{{-- Filter & Search --}}
<section class="sticky top-16 z-40 border-b border-brand-100/70 bg-white/90 py-4 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center">
            <form method="GET" action="{{ route('posts.index') }}" class="lg:w-80" role="search">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm bài viết..." class="w-full rounded-full border border-brand-200 bg-white py-2.5 pl-4 pr-11 text-sm text-slate-700 placeholder:text-slate-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-200" aria-label="Tìm kiếm bài viết">
                    <button type="submit" class="absolute right-1.5 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full text-slate-400 transition-colors hover:bg-brand-50 hover:text-brand-700" aria-label="Tìm kiếm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </form>

            <div class="flex flex-wrap gap-2 lg:ml-auto">
                <a href="{{ route('posts.index') }}" class="rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ !request('category') ? 'bg-brand-600 text-white shadow-clay-sm' : 'bg-white text-slate-600 ring-1 ring-brand-200 hover:text-brand-700' }}">Tất cả</a>
                @foreach ($categories as $category)
                    <a href="{{ route('posts.index', ['category' => $category]) }}" class="rounded-full px-4 py-2 text-sm font-semibold transition-colors {{ request('category') === $category ? 'bg-brand-600 text-white shadow-clay-sm' : 'bg-white text-slate-600 ring-1 ring-brand-200 hover:text-brand-700' }}">{{ $category }}</a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Posts Grid --}}
<section class="bg-brand-50/40 py-14 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="group flex flex-col overflow-hidden rounded-3xl border border-brand-100/80 bg-white shadow-clay-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-clay-lg">
                        <div class="relative aspect-[16/10] overflow-hidden bg-brand-100">
                            @if ($post->thumbnail)
                                <a href="{{ route('posts.show', $post->slug) }}" class="block h-full w-full">
                                    <img src="{{ asset('storage/' . $post->thumbnail) }}"
                                         alt="{{ $post->title }}"
                                         class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                         loading="lazy"
                                         onerror="this.style.display='none'">
                                </a>
                            @else
                                <div class="grid h-full w-full place-items-center bg-gradient-to-br from-brand-100 to-brand-200/60 text-brand-500">
                                    <svg class="h-14 w-14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                            @endif
                            <span class="absolute left-4 top-4 badge-soft bg-white/90 backdrop-blur">{{ $post->category }}</span>
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <time class="text-xs font-semibold uppercase tracking-wider text-slate-400" datetime="{{ $post->published_at?->format('c') }}">{{ $post->published_at?->format('d/m/Y') }}</time>
                            <h2 class="mt-2 text-lg font-bold leading-snug text-slate-900 line-clamp-2">
                                <a href="{{ route('posts.show', $post->slug) }}" class="transition-colors hover:text-brand-700">{{ $post->title }}</a>
                            </h2>
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-500 line-clamp-3">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                            <a href="{{ route('posts.show', $post->slug) }}" class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 transition-colors hover:text-brand-800">
                                Đọc tiếp
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @else
            <div class="card-clay mx-auto max-w-xl p-10 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-brand-100 text-brand-600">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </span>
                <h2 class="mt-5 text-xl font-bold text-slate-900">Không tìm thấy bài viết nào</h2>
                <p class="mt-2 text-slate-500">Thử từ khoá khác hoặc xem tất cả bài viết.</p>
                @if (request('search') || request('category'))
                    <a href="{{ route('posts.index') }}" class="btn-primary mt-6 px-6 py-3">
                        Xóa bộ lọc
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

{{-- CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 py-16 text-white">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:28px_28px] opacity-30" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white sm:text-4xl">Có câu hỏi về chăm sóc thú cưng?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-50/90">Đặt lịch khám để được bác sĩ tư vấn trực tiếp cho trường hợp cụ thể của bạn.</p>
        <a href="{{ route('booking.create') }}" class="btn-accent mt-8 px-8 py-3.5 text-base">
            Đặt lịch tư vấn
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection
