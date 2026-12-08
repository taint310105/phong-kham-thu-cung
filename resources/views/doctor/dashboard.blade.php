@extends('layouts.master')

@section('title', 'Dashboard Bác sĩ - ' . config('app.name'))

<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center py-12">
            <svg class="h-16 w-16 text-blue-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Bác sĩ</h1>
            <p class="text-gray-600 text-lg">Chào bác sĩ {{ auth()->user()->name }}! Tính năng này đang được phát triển.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow">
                <svg class="h-12 w-12 text-blue-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Lịch hẹn hôm nay</h3>
                <p class="text-gray-500">Xem và quản lý lịch khám</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow">
                <svg class="h-12 w-12 text-green-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Viết bệnh án</h3>
                <p class="text-gray-500">Ghi nhận triệu chứng, chẩn đoán</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow">
                <svg class="h-12 w-12 text-purple-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010.986 9H7a2 2 0 00-2 2v4a2 2 0 002 2h4a2 2 0 002-2v-.5a1 1 0 011-1h.5a1 1 0 011 1v.5a2 2 0 002 2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-3.5a1 1 0 01-.862-1.5l3.197-2.132a1 1 0 00-.338-1.342 1 1 0 00-1.342.338z"/></svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">Kê đơn thuốc</h3>
                <p class="text-gray-500">Thêm thuốc, liều lượng, hướng dẫn</p>
            </div>
        </div>
    </div>
</div>