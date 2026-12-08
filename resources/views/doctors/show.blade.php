</section>    </div>
        </a>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            Đặt lịch ngay
        <a href="{{ route('booking.create', ['doctor' => $doctor->id]) }}" class="inline-flex items-center px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-colors text-lg">
        <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">Chọn khung giờ phù hợp và đặt lịch ngay hôm nay</p>
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Đặt lịch khám với {{ $doctor->name }}</h2>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
<section class="py-16 bg-blue-600 text-white">
{{-- CTA --}}

</section>
    </div>
        </div>
            </div>
                </div>
                    </dl>
                        @endif
                            </div>
                                <span>{{ $doctor->address }}</span>
                                <svg class="h-5 w-5 text-blue-500 mr-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 0111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <div class="flex items-start text-gray-600">
                        @if($doctor->address)
                        @endif
                            </div>
                                <span>{{ $doctor->email }}</span>
                                <svg class="h-5 w-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <div class="flex items-center text-gray-600">
                        @if($doctor->email)
                        @endif
                            </div>
                                <span>{{ $doctor->phone }}</span>
                                <svg class="h-5 w-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <div class="flex items-center text-gray-600">
                        @if($doctor->phone)
                    <dl class="space-y-3">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Thông tin liên hệ</h3>
                <div class="prose prose-blue max-w-none">

                </div>
                    @endif
                        <p class="text-gray-500">Chưa cập nhật lịch làm việc</p>
                    @else
                        </div>
                            </table>
                                </tbody>
                                    @endforeach
                                        </tr>
                                            </td>
                                                @endif
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Nghỉ</span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Làm việc</span>
                                                @if($morning || $afternoon)
                                            <td class="px-4 py-3">
                                            </td>
                                                @endif
                                                    <span class="text-gray-400">-</span>
                                                @else
                                                    {{ $afternoon->start_time->format('H:i') }} - {{ $afternoon->end_time->format('H:i') }}
                                                @if($afternoon)
                                            <td class="px-4 py-3 text-gray-600">
                                            </td>
                                                @endif
                                                    <span class="text-gray-400">-</span>
                                                @else
                                                    {{ $morning->start_time->format('H:i') }} - {{ $morning->end_time->format('H:i') }}
                                                @if($morning)
                                            <td class="px-4 py-3 text-gray-600">
                                            @endphp
                                                $afternoon = $scheduleByDay[$dayIndex]?->where('start_time', '>=', '12:00:00')->first();
                                                $morning = $scheduleByDay[$dayIndex]?->where('start_time', '<', '12:00:00')->first();
                                            @php
                                            <td class="px-4 py-3 font-medium text-gray-900">{{ $dayName }}</td>
                                        <tr>
                                    @foreach($dayNames as $dayIndex => $dayName)
                                <tbody class="divide-y divide-gray-100">
                                </thead>
                                    </tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Trạng thái</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Buổi chiều</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Buổi sáng</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Thứ</th>
                                    <tr class="bg-gray-50">
                                <thead>
                            <table class="w-full">
                        <div class="overflow-x-auto">
                    @if($scheduleByDay->isNotEmpty())
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Lịch làm việc chi tiết</h3>
                <div class="prose prose-blue max-w-none mb-8">

                @endif
                </div>
                    <p class="text-gray-600 leading-relaxed">{{ $doctor->bio }}</p>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Giới thiệu</h3>
                <div class="prose prose-blue max-w-none mb-8">
                @if($doctor->bio)
            <div class="lg:col-span-2">
            {{-- Main Content --}}

            </div>
                </div>
                    </a>
                        Đặt lịch với bác sĩ này
                       class="block w-full px-4 py-3 bg-blue-600 text-white font-semibold rounded-lg text-center hover:bg-blue-700 transition-colors">
                    <a href="{{ route('booking.create', ['doctor' => $doctor->id]) }}"

                    </div>
                        </div>
                            @endif
                                <p class="text-gray-500 text-sm">Chưa có lịch làm việc</p>
                            @else
                                @endforeach
                                    @endif
                                        <div class="text-sm text-gray-400">{{ $dayName }}: Nghỉ</div>
                                    @else
                                        </div>
                                            @endforeach
                                                </div>
                                                    {{ $schedule->start_time->format('H:i') }} - {{ $schedule->end_time->format('H:i') }}
                                                <div class="text-sm text-gray-600">
                                            @foreach($scheduleByDay[$dayIndex] as $schedule)
                                            <div class="font-medium text-gray-900">{{ $dayName }}</div>
                                        <div class="mb-3 pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                                    @if($scheduleByDay->has($dayIndex))
                                @foreach($dayNames as $dayIndex => $dayName)
                            @if($scheduleByDay->isNotEmpty())
                            <h4 class="font-semibold text-gray-900 mb-2">Lịch làm việc</h4>
                        <div class="p-4 bg-white rounded-lg border border-gray-100">
                    <div class="space-y-4 mb-6">

                    </div>
                        @endif
                            <p class="text-blue-600 font-medium mt-1">{{ $doctor->specialty }}</p>
                        @if($doctor->specialty)
                        <h2 class="text-2xl font-bold text-gray-900">{{ $doctor->name }}</h2>
                        @endif
                            </div>
                                <svg class="h-16 w-16 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-blue-100 flex items-center justify-center border-4 border-blue-100">
                        @else
                                 class="w-32 h-32 mx-auto mb-4 rounded-full object-cover border-4 border-blue-100">
                                 alt="{{ $doctor->name }}"
                            <img src="{{ asset('storage/' . $doctor->avatar) }}"
                        @if($doctor->avatar)
                    <div class="text-center mb-6">
                <div class="bg-gray-50 rounded-xl p-6 sticky top-24">
            <div class="lg:col-span-1">
            {{-- Sidebar --}}
        <div class="grid lg:grid-cols-3 gap-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="py-12 bg-white">
{{-- Doctor Profile --}}

</section>
    </div>
        </nav>
            <span class="text-gray-900 font-medium">{{ $doctor->name }}</span>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('doctors.index') }}" class="text-gray-500 hover:text-blue-600">Đội ngũ bác sĩ</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600">Trang chủ</a>
        <nav class="flex items-center space-x-2 text-sm" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<section class="bg-gray-50 py-4">
{{-- Breadcrumb --}}

@endpush
    </script>
    }
        "url": "{{ route('doctors.show', $doctor->id) }}"
        "image": "{{ $doctor->avatar ? asset('storage/' . $doctor->avatar) : asset('images/og-default.jpg') }}",
        "description": "{{ $doctor->bio ?? $doctor->name . ' - Bác sĩ thú y tại ' . config('app.name') }}",
        "knowsAbout": ["{{ $doctor->specialty ?? 'Thú y' }}"],
        },
            "url": "{{ config('app.url') }}"
            "name": "{{ config('app.name') }}",
            "@type": "LocalBusiness",
        "worksFor": {
        "jobTitle": "Bác sĩ thú y",
        "name": "{{ $doctor->name }}",
        "@type": "Person",
        "@context": "https://schema.org",
    {
    <script type="application/ld+json">
    <!-- Doctor Schema.org JSON-LD -->
@push('head')

@section('canonical_url', route('doctors.show', $doctor->id))
@section('og_type', $seo['og_type'] ?? 'profile')
@section('og_image', $seo['og_image'])
@section('meta_keywords', $seo['meta_keywords'])
@section('meta_description', $seo['meta_description'])
@section('title', $seo['title'])

@extends('layouts.master')
