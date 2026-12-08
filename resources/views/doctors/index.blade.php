</section>    </div>
        </a>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            Đặt lịch khám
        <a href="{{ route('booking.create') }}" class="inline-flex items-center px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-colors text-lg">
        <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">Xem chi tiết hồ sơ, lịch làm việc và đặt lịch khám trực tiếp với bác sĩ ưng ý</p>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Muốn gặp bác sĩ nào cụ thể?</h2>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="py-16 bg-blue-600 text-white">
{{-- CTA --}}

</section>
    </div>
        @endif
            </div>
                <p class="text-gray-500 text-lg">Chưa có bác sĩ nào trong hệ thống</p>
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            <div class="text-center py-16">
        @if($doctors->isEmpty())

        </div>
            @endforeach
            </article>
                </div>
                    </a>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Xem chi tiết & đặt lịch
                       class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm transition-colors">
                    <a href="{{ route('doctors.show', $doctor->id) }}"
                    @endif
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $doctor->bio }}</p>
                    @if($doctor->bio)
                    @endif
                        <p class="text-blue-600 font-medium mb-3">{{ $doctor->specialty }}</p>
                    @if($doctor->specialty)
                    <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $doctor->name }}</h3>
                <div class="p-6">
                @endif
                    </div>
                        <svg class="h-20 w-20 text-blue-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    <div class="w-full h-64 bg-blue-100 flex items-center justify-center">
                @else
                         class="w-full h-64 object-cover">
                         alt="{{ $doctor->name }}"
                    <img src="{{ asset('storage/' . $doctor->avatar) }}"
                @if($doctor->avatar)
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300">
            @foreach($doctors as $doctor)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-16 bg-gray-50">
{{-- Doctors Grid --}}

</section>
    </div>
        <p class="text-xl text-blue-100 max-w-2xl mx-auto">Chuyên môn cao, tận tâm, giàu kinh nghiệm - Đặt niềm tin vào tay chúng tôi</p>
        <h1 class="text-4xl sm:text-5xl font-bold mb-4">Đội ngũ bác sĩ thú y</h1>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-16">
{{-- Page Header --}}

@section('og_type', 'website')
@section('og_image', $seo['og_image'])
@section('meta_keywords', $seo['meta_keywords'])
@section('meta_description', $seo['meta_description'])
@section('title', $seo['title'])

@extends('layouts.master')
