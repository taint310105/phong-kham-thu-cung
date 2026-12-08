@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Chi tiết bài viết</h1>
        <div class="flex items-center space-x-2">
            <a href="{{ route('posts.show', $post) }}" target="_blank" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Xem trên website
            </a>
            <a href="{{ route('admin.posts.edit', $post) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Chỉnh sửa
            </a>
            <a href="{{ route('admin.posts.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Quay lại
            </a>
        </div>
    </div>
@endsection

@section('content')
<article class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    @if ($post->thumbnail)
        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-64 object-cover">
    @endif

    <div class="p-6">
        <div class="flex flex-wrap items-center gap-2 mb-3">
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">{{ $post->category }}</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                {{ $post->status === 'published' ? 'Đã xuất bản' : 'Nháp' }}
            </span>
            <span class="text-xs text-gray-500">{{ $post->views_count }} lượt xem</span>
        </div>

        <h2 class="text-3xl font-bold text-gray-900">{{ $post->title }}</h2>
        <p class="text-sm text-gray-500 mt-2">
            {{ $post->author->name ?? 'N/A' }}
            @if ($post->published_at)
                · {{ $post->published_at->format('d/m/Y H:i') }}
            @endif
        </p>

        @if ($post->excerpt)
            <p class="mt-4 text-base text-gray-600 font-medium">{{ $post->excerpt }}</p>
        @endif

        <div class="mt-6 border-t border-gray-100 pt-6 prose prose-sm max-w-none text-gray-700">
            {!! $post->sanitized_content !!}
        </div>

        @if ($post->meta_title || $post->meta_description)
            <div class="mt-8 border-t border-gray-100 pt-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">SEO</h3>
                <dl class="space-y-2 text-sm">
                    @if ($post->meta_title)
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500">Meta title</dt>
                            <dd class="text-gray-900">{{ $post->meta_title }}</dd>
                        </div>
                    @endif
                    @if ($post->meta_description)
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500">Meta description</dt>
                            <dd class="text-gray-700">{{ $post->meta_description }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        @endif
    </div>
</article>
@endsection
