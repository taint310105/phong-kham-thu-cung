@extends('layouts.master')

@section('title', $seo['title'])
@section('meta_description', $seo['meta_description'])
@section('meta_keywords', $seo['meta_keywords'])
@section('og_image', $seo['og_image'])
@section('og_type', $seo['og_type'] ?? 'profile')
@section('canonical_url', route('doctors.show', $doctor->id))

@push('head')
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Person",
        "name": "{{ $doctor->name }}",
        "jobTitle": "Bác sĩ thú y",
        "worksFor": {
            "@type": "LocalBusiness",
            "name": "{{ config('app.name') }}",
            "url": "{{ config('app.url') }}"
        },
        "knowsAbout": ["{{ $doctor->specialty ?? 'Thú y' }}"],
        "description": "{{ $doctor->bio ?? $doctor->name . ' - Bác sĩ thú y tại ' . config('app.name') }}",
        "image": "{{ $doctor->avatar ? asset('storage/' . $doctor->avatar) : asset('images/og-default.jpg') }}",
        "url": "{{ route('doctors.show', $doctor->id) }}"
    }
    </script>
@endpush

@section('content')
{{-- Breadcrumb --}}
<section class="bg-gray-50 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-sm" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-blue-600">Trang chủ</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <a href="{{ route('doctors.index') }}" class="text-gray-500 hover:text-blue-600">Đội ngũ bác sĩ</a>
            <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
            <span class="text-gray-900 font-medium">{{ $doctor->name }}</span>
        </nav>
    </div>
</section>

{{-- Doctor Profile --}}
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">
            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-xl p-6 sticky top-24">
                    <div class="text-center mb-6">
                        @if($doctor->avatar)
                            <img src="{{ asset('storage/' . $doctor->avatar) }}" alt="{{ $doctor->name }}" class="w-32 h-32 mx-auto mb-4 rounded-full object-cover border-4 border-blue-100">
                        @else
                            <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-blue-100 flex items-center justify-center border-4 border-blue-100">
                                <svg class="h-16 w-16 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>
                        @endif
                        <h2 class="text-2xl font-bold text-gray-900">{{ $doctor->name }}</h2>
                        @if($doctor->specialty)
                            <p class="text-blue-600 font-medium mt-1">{{ $doctor->specialty }}</p>
                        @endif
                    </div>

                    <div class="space-y-4 mb-6">
                        <div class="p-4 bg-white rounded-lg border border-gray-100">
                            <h4 class="font-semibold text-gray-900 mb-2">Lịch làm việc</h4>
                            @if($scheduleByDay->isNotEmpty())
                                @foreach($dayNames as $dayIndex => $dayName)
                                    @if($scheduleByDay->has($dayIndex))
                                        <div class="mb-3 pb-3 border-b border-gray-100 last:border-0 last:pb-0">
                                            <div class="font-medium text-gray-900">{{ $dayName }}</div>
                                            @foreach($scheduleByDay[$dayIndex] as $schedule)
                                                <div class="text-sm text-gray-600">
                                                    {{ $schedule->start_time->format('H:i') }} - {{ $schedule->end_time->format('H:i') }}
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-sm text-gray-400">{{ $dayName }}: Nghỉ</div>
                                    @endif
                                @endforeach
                            @else
                                <p class="text-gray-500 text-sm">Chưa có lịch làm việc</p>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('booking.create', ['doctor' => $doctor->id]) }}" class="block w-full px-4 py-3 bg-blue-600 text-white font-semibold rounded-lg text-center hover:bg-blue-700 transition-colors">
                        Đặt lịch với bác sĩ này
                    </a>
                </div>
            </div>

            {{-- Main Content --}}
            <div class="lg:col-span-2">
                @if($doctor->bio)
                <div class="prose prose-blue max-w-none mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Giới thiệu</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $doctor->bio }}</p>
                </div>
                @endif

                <div class="prose prose-blue max-w-none mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Lịch làm việc chi tiết</h3>
                    @if($scheduleByDay->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Thứ</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Buổi sáng</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Buổi chiều</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($dayNames as $dayIndex => $dayName)
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-gray-900">{{ $dayName }}</td>
                                            @php
                                                $morning = $scheduleByDay[$dayIndex]?->where('start_time', '<', '12:00:00')->first();
                                                $afternoon = $scheduleByDay[$dayIndex]?->where('start_time', '>=', '12:00:00')->first();
                                            @endphp
                                            <td class="px-4 py-3 text-gray-600">
                                                @if($morning)
                                                    {{ $morning->start_time->format('H:i') }} - {{ $morning->end_time->format('H:i') }}
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                @if($afternoon)
                                                    {{ $afternoon->start_time->format('H:i') }} - {{ $afternoon->end_time->format('H:i') }}
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                @if($morning || $afternoon)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Làm việc</span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Nghỉ</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">Chưa cập nhật lịch làm việc</p>
                    @endif
                </div>

                <div class="prose prose-blue max-w-none">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Thông tin liên hệ</h3>
                    <dl class="space-y-3">
                        @if($doctor->phone)
                            <div class="flex items-center text-gray-600">
                                <svg class="h-5 w-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>{{ $doctor->phone }}</span>
                            </div>
                        @endif
                        @if($doctor->email)
                            <div class="flex items-center text-gray-600">
                                <svg class="h-5 w-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>{{ $doctor->email }}</span>
                            </div>
                        @endif
                        @if($doctor->address)
                            <div class="flex items-start text-gray-600">
                                <svg class="h-5 w-5 text-blue-500 mr-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 0111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $doctor->address }}</span>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-16 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold mb-4">Đặt lịch khám với {{ $doctor->name }}</h2>
        <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">Chọn khung giờ phù hợp và đặt lịch ngay hôm nay</p>
        <a href="{{ route('booking.create', ['doctor' => $doctor->id]) }}" class="inline-flex items-center px-8 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-colors text-lg">
            Đặt lịch ngay
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection