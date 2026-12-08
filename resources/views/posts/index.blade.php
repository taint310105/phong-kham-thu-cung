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
<section class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl sm:text-5xl font-bold mb-4">Tin tức & Kiến thức</h1>
        <p class="text-xl text-emerald-100 max-w-2xl">Cập nhật tin tức, kiến thức chăm sóc thú cưng, dinh dưỡng, lịch tiêm phòng từ chuyên gia thú y</p>
    </div>
</section>

{{-- Filter & Search --}}
<section class="py-8 bg-white border-b border-gray-100 sticky top-16 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row gap-4 items-stretch">
            {{-- Search --}}
            <form method="GET" action="{{ route('posts.index') }}" class="flex-1">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm bài viết..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" aria-label="Tìm kiếm bài viết">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-emerald-600" aria-label="Tìm kiếm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </form>

            {{-- Category Filter --}}
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('posts.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ !request('category') ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Tất cả</a>
                @foreach($categories as $category)
                    <a href="{{ route('posts.index', ['category' => $category]) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('category') === $category ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">{{ $category }}</a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Posts Grid --}}
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($posts->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($posts as $post)
                <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    @if($post->thumbnail)
                        <a href="{{ route('posts.show', $post->slug) }}">
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        </a>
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
                        <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 font-medium text-sm transition-colors">
                            Đọc tiếp
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                <p class="text-gray-500 text-lg">Không tìm thấy bài viết nào</p>
                @if(request('search') || request('category'))
                    <a href="{{ route('posts.index') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors">
                        Xóa bộ lọc
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>

{{-- CTA --}}
<section class="py-16 bg-emerald-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Có câu hỏi về chăm sóc thú cưng?</h2>
        <p class="text-emerald-100 text-lg mb-8 max-w-2xl mx-auto">Đặt lịch khám để được bác sĩ tư vấn trực tiếp cho trường hợp cụ thể của bạn</p>
        <a href="{{ route('booking.create') }}" class="inline-flex items-center px-8 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors text-lg">
            Đặt lịch tư vấn
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection