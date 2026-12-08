@extends('layouts.master')

@php use Illuminate\Support\Str; @endphp

@section('title', 'Hồ sơ thú cưng - ' . config('app.name'))

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Hồ sơ thú cưng</h1>
                <p class="text-gray-600 mt-1">Quản lý thông tin các "bạn nhỏ" của bạn</p>
            </div>
            <a href="{{ route('customer.pets.create') }}"
               class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Thêm thú cưng
            </a>
        </div>

        @if($pets->isEmpty())
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Chưa có thú cưng nào</h3>
                <p class="text-gray-500 mb-6">Hãy thêm hồ sơ cho "bạn nhỏ" đầu tiên của bạn</p>
                <a href="{{ route('customer.pets.create') }}" class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium transition-colors">
                    Thêm thú cưng ngay
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pets as $pet)
                <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                    @if($pet->image)
                        <img src="{{ asset('storage/' . $pet->image) }}" alt="{{ $pet->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                            <svg class="h-16 w-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                    @endif
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">{{ $pet->name }}</h3>
                                <p class="text-gray-500 text-sm">{{ $pet->species }} - {{ $pet->breed }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full {{ $pet->gender === 'male' ? 'bg-brand-100 text-brand-700' : 'bg-pink-100 text-pink-700' }}">
                                {{ $pet->gender === 'male' ? 'Đực' : 'Cái' }}
                            </span>
                        </div>
                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <div class="flex items-center">
                                <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Tuổi: {{ $pet->age }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Cân nặng: {{ $pet->weight }} kg</span>
                            </div>
                        </div>
                        @if($pet->notes)
                            <div class="bg-gray-50 rounded-lg p-3 mb-4">
                                <p class="text-sm text-gray-600">{{ Str::limit($pet->notes, 100) }}</p>
                            </div>
                        @endif
                        <div class="flex space-x-2">
                            <a href="{{ route('customer.pets.show', $pet) }}" class="flex-1 px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium text-center transition-colors">
                                Xem chi tiết
                            </a>
                            <a href="{{ route('customer.pets.edit', $pet) }}" class="flex-1 px-3 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 text-sm font-medium text-center transition-colors">
                                Chỉnh sửa
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($pets->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $pets->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection