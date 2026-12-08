@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Chi tiết hình ảnh</h1>
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.gallery.edit', $gallery) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Chỉnh sửa
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Quay lại
            </a>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full max-h-96 object-contain bg-gray-50">

    <div class="p-6 space-y-4">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $gallery->title }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $gallery->image_path }}</p>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $gallery->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                {{ $gallery->is_active ? 'Đang hiển thị' : 'Đang ẩn' }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-gray-100 pt-4">
            <div>
                <dt class="text-xs uppercase tracking-wide text-gray-500">Loại</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ $gallery->type === 'banner' ? 'Banner' : 'Thư viện' }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-gray-500">Thứ tự</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ $gallery->sort_order }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-gray-500">Liên kết</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ $gallery->link_url ?: '—' }}</dd>
            </div>
        </dl>

        <div class="border-t border-gray-100 pt-4 text-xs text-gray-500">
            Tạo lúc {{ $gallery->created_at->format('d/m/Y H:i') }} · Cập nhật {{ $gallery->updated_at->format('d/m/Y H:i') }}
        </div>
    </div>
</div>
@endsection
