</section>    </div>
        </a>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            Đặt lịch tư vấn
        <a href="{{ route('booking.create') }}" class="inline-flex items-center px-8 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
        <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">Đặt lịch khám để được bác sĩ tư vấn trực tiếp cho trường hợp cụ thể của bạn</p>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Có câu hỏi về chăm sóc thú cưng?</h2>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="py-16 bg-emerald-600 text-white">
{{-- CTA --}}

</section>
    </div>
        @endif
            </div>
                @endif
                    </a>
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Xóa bộ lọc
                    <a href="{{ route('posts.index') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors">
                @if(request('search') || request('category'))
                <p class="text-gray-500 text-lg">Không tìm thấy bài viết nào</p>
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            <div class="text-center py-16">
        @else
            </div>
                {{ $posts->links() }}
            <div class="mt-10">
            {{-- Pagination --}}

            </div>
                @endforeach
                </article>
                    </div>
                        </a>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            Đọc tiếp
                           class="inline-flex items-center text-emerald-600 hover:text-emerald-700 font-medium text-sm transition-colors">
                        <a href="{{ route('posts.show', $post->slug) }}"
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                        </h3>
                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-emerald-600 transition-colors">{{ $post->title }}</a>
                        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">
                        </div>
                            <time datetime="{{ $post->published_at?->format('c') }}">{{ $post->published_at?->format('d/m/Y') }}</time>
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full">{{ $post->category }}</span>
                        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-3">
                    <div class="p-6">
                    @endif
                        </div>
                            <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                    @else
                        </a>
                                 class="w-full h-48 object-cover">
                                 alt="{{ $post->title }}"
                            <img src="{{ asset('storage/' . $post->thumbnail) }}"
                        <a href="{{ route('posts.show', $post->slug) }}">
                    @if($post->thumbnail)
                <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                @foreach($posts as $post)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @if($posts->isNotEmpty())
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-12 bg-gray-50">
{{-- Posts Grid --}}

</section>
    </div>
        </div>
            </div>
                @endforeach
                    </a>
                        {{ $category }}
                       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('category') === $category ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <a href="{{ route('posts.index', ['category' => $category]) }}"
                @foreach($categories as $category)
                </a>
                    Tất cả
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ !request('category') ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <a href="{{ route('posts.index') }}"
            <div class="flex flex-wrap gap-2">
            {{-- Category Filter --}}

            </form>
                </div>
                    </button>
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-600" aria-label="Tìm kiếm">
                           aria-label="Tìm kiếm bài viết">
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                           placeholder="Tìm kiếm bài viết..."
                           value="{{ request('search') }}"
                           name="search"
                    <input type="text"
                <div class="relative">
            <form method="GET" action="{{ route('posts.index') }}" class="flex-1">
            {{-- Search --}}
        <div class="flex flex-col md:flex-row gap-4 items-stretch">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-8 bg-white border-b border-gray-100 sticky top-16 z-40">
{{-- Filter & Search --}}

</section>
    </div>
        <p class="text-xl text-emerald-100 max-w-2xl">Cập nhật tin tức, kiến thức chăm sóc thú cưng, dinh dưỡng, lịch tiêm phòng từ chuyên gia thú y</p>
        <h1 class="text-4xl sm:text-5xl font-bold mb-4">Tin tức & Kiến thức</h1>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white py-16">
{{-- Page Header --}}

@endpush
    </script>
    }
        }
            }
                "url": "{{ asset('images/logo.png') }}"
                "@type": "ImageObject",
            "logo": {
            "name": "{{ config('app.name') }}",
            "@type": "Organization",
        "publisher": {
        "url": "{{ route('posts.index') }}",
        "description": "{{ $seo['meta_description'] }}",
        "name": "{{ config('app.name') }} - Tin tức & Kiến thức",
        "@type": "Blog",
        "@context": "https://schema.org",
    {
    <script type="application/ld+json">
    <!-- Blog Schema.org JSON-LD -->
@push('head')

@section('og_type', 'website')
@section('og_image', $seo['og_image'])
@section('meta_keywords', $seo['meta_keywords'])
@section('meta_description', $seo['meta_description'])
@section('title', $seo['title'])

@extends('layouts.master')
