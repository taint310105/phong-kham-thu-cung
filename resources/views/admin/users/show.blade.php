@extends('layouts.admin')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">Chi tiết người dùng</h1>
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                Chỉnh sửa
            </a>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium transition-colors">
                Quay lại
            </a>
        </div>
    </div>
@endsection

@php
    $roleLabels = ['admin' => 'Quản trị viên', 'doctor' => 'Bác sĩ', 'customer' => 'Khách hàng'];
@endphp

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center">
        @if ($user->avatar)
            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-full object-cover">
        @else
            <span class="h-16 w-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl font-semibold">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </span>
        @endif
        <div class="ml-4">
            <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
            <p class="text-sm text-gray-500">{{ $user->email }}</p>
        </div>
        <span class="ml-auto px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
            {{ $roleLabels[$user->role] ?? $user->role }}
        </span>
    </div>

    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-gray-100 mt-6 pt-6">
        <div>
            <dt class="text-xs uppercase tracking-wide text-gray-500">Số điện thoại</dt>
            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->phone ?: '—' }}</dd>
        </div>
        <div>
            <dt class="text-xs uppercase tracking-wide text-gray-500">Địa chỉ</dt>
            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->address ?: '—' }}</dd>
        </div>
        <div>
            <dt class="text-xs uppercase tracking-wide text-gray-500">Chuyên môn</dt>
            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->specialty ?: '—' }}</dd>
        </div>
        <div>
            <dt class="text-xs uppercase tracking-wide text-gray-500">Ngày tạo</dt>
            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $user->created_at->format('d/m/Y H:i') }}</dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-xs uppercase tracking-wide text-gray-500">Giới thiệu</dt>
            <dd class="mt-1 text-sm text-gray-600 whitespace-pre-line">{{ $user->bio ?: 'Chưa có thông tin.' }}</dd>
        </div>
    </dl>

    @if ($user->id !== auth()->id())
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="border-t border-gray-100 mt-6 pt-6" onsubmit="return confirm('Bạn có chắc chắn muốn xóa người dùng này?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium transition-colors">
                Xóa người dùng
            </button>
        </form>
    @endif
</div>
@endsection
