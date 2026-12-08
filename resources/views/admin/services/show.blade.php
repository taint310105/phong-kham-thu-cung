@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Chi tiết dịch vụ</h1>
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.services.edit', $service) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Chỉnh sửa
            </a>
            <a href="{{ route('admin.services.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Quay lại
            </a>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    @if ($service->image)
        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}" class="w-full h-64 object-cover">
    @endif

    <div class="p-6 space-y-4">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $service->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $service->slug }}</p>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $service->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                {{ $service->is_active ? 'Đang hiển thị' : 'Đang ẩn' }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-t border-gray-100 pt-4">
            <div>
                <dt class="text-xs uppercase tracking-wide text-gray-500">Danh mục</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">
                    {{ ['exam' => 'Khám bệnh', 'vaccine' => 'Tiêm phòng', 'spa' => 'Spa & chăm sóc'][$service->category] ?? $service->category }}
                </dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-gray-500">Giá</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ number_format($service->price) }}đ</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-gray-500">Thời lượng</dt>
                <dd class="mt-1 text-sm font-medium text-gray-900">{{ $service->duration_minutes }} phút</dd>
            </div>
        </dl>

        <div class="border-t border-gray-100 pt-4">
            <h3 class="text-sm font-semibold text-gray-900 mb-2">Mô tả</h3>
            <p class="text-sm text-gray-600 whitespace-pre-line">{{ $service->description ?: 'Chưa có mô tả.' }}</p>
        </div>

        <div class="border-t border-gray-100 pt-4 text-xs text-gray-500">
            Tạo lúc {{ $service->created_at->format('d/m/Y H:i') }} · Cập nhật {{ $service->updated_at->format('d/m/Y H:i') }}
        </div>
    </div>
</div>
@endsection
