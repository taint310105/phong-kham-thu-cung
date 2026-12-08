</section>    </div>
        </a>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            Đặt lịch khám
        <a href="{{ route('booking.create') }}" class="inline-flex items-center px-8 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
        <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">Đặt lịch khám để được bác sĩ kiểm tra và tư vấn cho trường hợp cụ thể của thú cưng bạn</p>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Cần tư vấn trực tiếp từ bác sĩ?</h2>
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
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Đọc tiếp
                       class="inline-flex items-center text-emerald-600 hover:text-emerald-700 font-medium text-sm transition-colors">
                    <a href="{{ route('posts.show', $related->slug) }}"
                    </h3>
                        <a href="{{ route('posts.show', $related->slug) }}" class="hover:text-emerald-600 transition-colors">{{ $related->title }}</a>
                    <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                    </div>
                        <time datetime="{{ $related->published_at?->format('c') }}">{{ $related->published_at?->format('d/m/Y') }}</time>
                        <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full">{{ $related->category }}</span>
                    <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
                <div class="p-4">
                @endif
                    </div>
                        <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <div class="w-full h-40 bg-gray-100 flex items-center justify-center">
                @else
                    </a>
                             class="w-full h-40 object-cover">
                             alt="{{ $related->title }}"
                        <img src="{{ asset('storage/' . $related->thumbnail) }}"
                    <a href="{{ route('posts.show', $related->slug) }}">
                @if($related->thumbnail)
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
            @foreach($relatedPosts as $related)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">Bài viết liên quan</h2>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-12 bg-gray-50">
@if($relatedPosts->count() > 0)
{{-- Related Posts --}}

</article>
    </div>
        </div>
            </div>
                </button>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        aria-label="Sao chép liên kết">
                        class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 text-sm font-medium transition-colors"
                <button onclick="navigator.clipboard.writeText('{{ route('posts.show', $post->slug) }}')"
                </a>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                   aria-label="Chia sẻ lên LinkedIn">
                   class="px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 text-sm font-medium transition-colors"
                   target="_blank" rel="noopener noreferrer"
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('posts.show', $post->slug)) }}"
                </a>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                   aria-label="Chia sẻ lên Twitter">
                   class="px-4 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 text-sm font-medium transition-colors"
                   target="_blank" rel="noopener noreferrer"
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('posts.show', $post->slug)) }}&text={{ urlencode($post->title) }}"
                </a>
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                   aria-label="Chia sẻ lên Facebook">
                   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors"
                   target="_blank" rel="noopener noreferrer"
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('posts.show', $post->slug)) }}"
                <span class="text-sm font-medium text-gray-500">Chia sẻ:</span>
            <div class="flex flex-wrap items-center gap-4">
        <div class="mt-10 pt-6 border-t border-gray-200">
        {{-- Share --}}

        @endif
            </div>
                </div>
                    @endforeach
                        </a>
                            {{ trim($tag) }}
                           class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm hover:bg-emerald-100 hover:text-emerald-700 transition-colors">
                        <a href="{{ route('posts.index', ['search' => trim($tag)]) }}"
                    @foreach(explode(',', $post->meta_keywords) as $tag)
                    <span class="text-sm font-medium text-gray-500">Thẻ:</span>
                <div class="flex flex-wrap items-center gap-2">
            <div class="mt-10 pt-6 border-t border-gray-200">
        @if($post->meta_keywords)
        {{-- Tags --}}

        </div>
            {!! $post->content !!}
        <div class="prose prose-emerald max-w-none">
        {{-- Content --}}

        @endif
            </figure>
                <figcaption class="text-center text-sm text-gray-500 mt-2">{{ $post->title }}</figcaption>
                     class="w-full aspect-[16/9] object-cover rounded-xl shadow-lg">
                     alt="{{ $post->title }}"
                <img src="{{ asset('storage/' . $post->thumbnail) }}"
            <figure class="mb-8">
        @if($post->thumbnail)
        {{-- Featured Image --}}

        </header>
            @endif
                </div>
                    {{ $post->excerpt }}
                <div class="text-lg text-gray-600 border-l-4 border-emerald-500 pl-4 italic mb-6">
            @if($post->excerpt)

            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 leading-tight mb-4">{{ $post->title }}</h1>

            </div>
                <span>{{ $post->views_count }} lượt xem</span>
                <span>•</span>
                @endif
                    <span>{{ $post->author->name }}</span>
                    <span>•</span>
                @if($post->author)
                <time datetime="{{ $post->published_at?->format('c') }}">{{ $post->published_at?->format('d/m/Y') }}</time>
                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full">{{ $post->category }}</span>
            <div class="flex items-center space-x-2 text-sm text-gray-500 mb-4">
        <header class="mb-8">
        {{-- Header --}}
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
<article class="py-12 bg-white">
{{-- Article --}}

</section>
    </div>
        </nav>
            <span class="text-gray-900 font-medium truncate max-w-xs">{{ $post->title }}</span>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('posts.index', ['category' => $post->category]) }}" class="text-gray-500 hover:text-emerald-600">{{ $post->category }}</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('posts.index') }}" class="text-gray-500 hover:text-emerald-600">Tin tức & Kiến thức</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-emerald-600">Trang chủ</a>
        <nav class="flex items-center space-x-2 text-sm" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="bg-gray-50 py-4">
{{-- Breadcrumb --}}

@endpush
    </script>
    }
        }
            "@id": "{{ route('posts.show', $post->slug) }}"
            "@type": "WebPage",
        "mainEntityOfPage": {
        },
            }
                "url": "{{ asset('images/logo.png') }}"
                "@type": "ImageObject",
            "logo": {
            "name": "{{ config('app.name') }}",
            "@type": "Organization",
        "publisher": {
        },
            "name": "{{ $post->author->name ?? config('app.name') }}"
            "@type": "Person",
        "author": {
        "dateModified": "{{ $post->updated_at->format('c') }}",
        "datePublished": "{{ $post->published_at?->format('c') }}",
        "image": "{{ $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('images/og-default.jpg') }}",
        "description": "{{ $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 160) }}",
        "headline": "{{ $post->title }}",
        "@type": "BlogPosting",
        "@context": "https://schema.org",
    {
    <script type="application/ld+json">
    <!-- Article Schema.org JSON-LD -->
@push('head')

@section('twitter_card', 'summary_large_image')
@section('canonical_url', $seo['canonical_url'] ?? route('posts.show', $post->slug))
@section('og_type', $seo['og_type'] ?? 'article')
@section('og_image', $seo['og_image'])
@section('meta_keywords', $seo['meta_keywords'])
@section('meta_description', $seo['meta_description'])
@section('title', $seo['title'])

@extends('layouts.master')
