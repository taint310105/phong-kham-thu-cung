@extends('layouts.master')

@php use Illuminate\Support\Str; @endphp

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', $seo['og_image'])
@section('og_type', $seo['og_type'] ?? 'article')
@section('canonical_url', $seo['canonical_url'] ?? route('posts.show', $post->slug))
@section('twitter_card', 'summary_large_image')

@push('head')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BlogPosting",
        "headline": "{{ $post->title }}",
        "description": "{{ $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 160) }}",
        "image": "{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('images/og-default.jpg') }}",
        "datePublished": "{{ $post->published_at?->format('c') }}",
        "dateModified": "{{ $post->updated_at->format('c') }}",
        "author": {
            "@type": "Person",
            "name": "{{ $post->author->name ?? config('app.name') }}"
        },
        "publisher": {
            "@type": "Organization",
            "name": "{{ config('app.name') }}",
            "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('images/logo.png') }}"
            }
        },
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "{{ route('posts.show', $post->slug) }}"
        }
    }
    </script>
@endpush

@section('content')
@include('partials.breadcrumbs', ['items' => [
    ['label' => 'Trang chủ', 'url' => route('home')],
    ['label' => 'Tin tức & Kiến thức', 'url' => route('posts.index')],
    ['label' => $post->category, 'url' => route('posts.index', ['category' => $post->category])],
    ['label' => $post->title],
]])

<article class="bg-brand-50/40 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Main article --}}
            <div class="lg:col-span-8">
                <div class="card-clay overflow-hidden">
                    <header class="border-b border-slate-100 p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                            <span class="badge-soft">{{ $post->category }}</span>
                            <time datetime="{{ $post->published_at?->format('c') }}">{{ $post->published_at?->format('d/m/Y') }}</time>
                            @if ($post->author)
                                <span aria-hidden="true">•</span>
                                <span>{{ $post->author->name }}</span>
                            @endif
                            <span aria-hidden="true">•</span>
                            <span>{{ $post->views_count }} lượt xem</span>
                        </div>

                        <h1 class="mt-4 text-3xl font-bold leading-tight text-slate-900 sm:text-4xl">{{ $post->title }}</h1>

                        @if ($post->excerpt)
                            <p class="mt-4 border-l-4 border-brand-500 pl-4 text-lg italic leading-relaxed text-slate-600">
                                {{ $post->excerpt }}
                            </p>
                        @endif
                    </header>

                    @if ($post->thumbnail)
                        <figure class="px-6 pt-6 sm:px-8">
                            <img src="{{ asset('storage/' . $post->thumbnail) }}"
                                 alt="{{ $post->title }}"
                                 class="aspect-[16/9] w-full rounded-2xl object-cover"
                                 onerror="this.parentElement.style.display='none'">
                        </figure>
                    @endif

                    <div class="prose p-6 leading-relaxed text-slate-700 sm:p-8">
                        {!! $post->sanitized_content !!}
                    </div>

                    @if ($post->meta_keywords)
                        <div class="border-t border-slate-100 p-6 sm:p-8">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-slate-500">Thẻ:</span>
                                @foreach (explode(',', $post->meta_keywords) as $tag)
                                    <a href="{{ route('posts.index', ['search' => trim($tag)]) }}" class="rounded-full bg-brand-50 px-3 py-1 text-sm font-medium text-brand-700 transition-colors hover:bg-brand-100">{{ trim($tag) }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Share --}}
                    <div class="border-t border-slate-100 p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-sm font-semibold text-slate-500">Chia sẻ:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('posts.show', $post->slug)) }}" target="_blank" rel="noopener noreferrer" class="grid h-10 w-10 place-items-center rounded-full bg-brand-600 text-white transition-colors hover:bg-brand-700" aria-label="Chia sẻ lên Facebook">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('posts.show', $post->slug)) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener noreferrer" class="grid h-10 w-10 place-items-center rounded-full bg-slate-800 text-white transition-colors hover:bg-slate-900" aria-label="Chia sẻ lên Twitter">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23 3a10.9 10.9 0 00-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 003 4s-4 9 5 13a11.64 11.64 0 00-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('posts.show', $post->slug)) }}" target="_blank" rel="noopener noreferrer" class="grid h-10 w-10 place-items-center rounded-full bg-sky-700 text-white transition-colors hover:bg-sky-800" aria-label="Chia sẻ lên LinkedIn">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                            <button type="button" onclick="navigator.clipboard.writeText('{{ route('posts.show', $post->slug) }}');this.querySelector('span').textContent='Đã sao chép'" class="inline-flex h-10 items-center gap-2 rounded-full bg-slate-100 px-4 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-200" aria-label="Sao chép liên kết">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <span>Sao chép</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-4 lg:col-span-4">
                <div class="card-clay p-6">
                    <h2 class="flex items-center gap-2 font-bold text-slate-900">
                        <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Cần bác sĩ tư vấn?
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Đặt lịch khám để được bác sĩ kiểm tra và tư vấn trực tiếp cho trường hợp của thú cưng.</p>
                    <a href="{{ route('booking.create') }}" class="btn-primary mt-4 w-full justify-center px-4 py-3">
                        Đặt lịch khám
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="tel:0281234567" class="btn-outline mt-2 w-full justify-center px-4 py-3">Gọi 028 1234 567</a>
                </div>

                @if ($relatedPosts->count() > 0)
                    <div class="card-clay p-6">
                        <h2 class="font-bold text-slate-900">Bài viết liên quan</h2>
                        <ul class="mt-4 space-y-4">
                            @foreach ($relatedPosts as $related)
                                <li class="border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                                    <a href="{{ route('posts.show', $related->slug) }}" class="group flex gap-3">
                                        <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-brand-100">
                                            @if ($related->thumbnail)
                                                <img src="{{ asset('storage/' . $related->thumbnail) }}" alt="{{ $related->title }}" class="h-full w-full object-cover" loading="lazy" onerror="this.style.display='none'">
                                            @else
                                                <div class="grid h-full w-full place-items-center text-brand-500">
                                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="line-clamp-2 text-sm font-semibold text-slate-900 transition-colors group-hover:text-brand-700">{{ $related->title }}</p>
                                            <time class="mt-1 block text-xs text-slate-400" datetime="{{ $related->published_at?->format('c') }}">{{ $related->published_at?->format('d/m/Y') }}</time>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ route('posts.index') }}" class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-800">
                            Xem tất cả bài viết
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</article>

{{-- CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 py-16 text-white">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:28px_28px] opacity-30" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white sm:text-4xl">Cần tư vấn trực tiếp từ bác sĩ?</h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-50/90">Đặt lịch khám để được bác sĩ kiểm tra và tư vấn cho trường hợp cụ thể của thú cưng bạn.</p>
        <a href="{{ route('booking.create') }}" class="btn-accent mt-8 px-8 py-3.5 text-base">
            Đặt lịch khám
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection
