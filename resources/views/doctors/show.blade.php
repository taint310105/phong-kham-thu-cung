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
@php
    $formatTime = function ($time) {
        if (!$time) {
            return '';
        }
        return $time instanceof \DateTimeInterface
            ? $time->format('H:i')
            : \Carbon\Carbon::parse($time)->format('H:i');
    };
@endphp

@include('partials.breadcrumbs', ['items' => [
    ['label' => 'Trang chủ', 'url' => route('home')],
    ['label' => 'Đội ngũ bác sĩ', 'url' => route('doctors.index')],
    ['label' => $doctor->name],
]])

<section class="bg-brand-50/40 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-3">
            {{-- Sidebar --}}
            <aside class="lg:col-span-1">
                <div class="sticky top-24 space-y-4">
                    <div class="card-clay p-6 text-center">
                        <div class="relative mx-auto mb-5 w-fit">
                            @if ($doctor->avatar)
                                <img src="{{ asset('storage/' . $doctor->avatar) }}"
                                     alt="{{ $doctor->name }}"
                                     class="h-32 w-32 rounded-full border-4 border-white object-cover shadow-clay-sm"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
                                <div class="hidden h-32 w-32 place-items-center rounded-full border-4 border-white bg-brand-100 text-brand-600 shadow-clay-sm">
                                    <svg class="h-16 w-16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </div>
                            @else
                                <div class="grid h-32 w-32 place-items-center rounded-full border-4 border-white bg-brand-100 text-brand-600 shadow-clay-sm">
                                    <svg class="h-16 w-16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </div>
                            @endif
                            <span class="absolute bottom-1 right-1 grid h-8 w-8 place-items-center rounded-full bg-brand-600 text-white ring-4 ring-white" title="Bác sĩ đang công tác">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </div>

                        <h1 class="text-2xl font-bold text-slate-900">{{ $doctor->name }}</h1>
                        @if ($doctor->specialty)
                            <p class="mt-1 font-semibold text-brand-600">{{ $doctor->specialty }}</p>
                        @endif

                        <a href="{{ route('booking.create', ['doctor' => $doctor->id]) }}" class="btn-primary mt-6 w-full justify-center px-4 py-3">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Đặt lịch với bác sĩ này
                        </a>
                    </div>

                    <div class="card-clay p-6">
                        <h2 class="flex items-center gap-2 font-bold text-slate-900">
                            <svg class="h-5 w-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Lịch làm việc
                        </h2>

                        @if ($scheduleByDay->isNotEmpty())
                            <ul class="mt-4 space-y-3">
                                @foreach ($dayNames as $dayIndex => $dayName)
                                    <li class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                        <span class="font-medium text-slate-900">{{ $dayName }}</span>
                                        <span class="text-right text-sm">
                                            @if ($scheduleByDay->has($dayIndex))
                                                @foreach ($scheduleByDay[$dayIndex] as $schedule)
                                                    <span class="block text-slate-600">{{ $formatTime($schedule->start_time) }} – {{ $formatTime($schedule->end_time) }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-slate-400">Nghỉ</span>
                                            @endif
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-3 text-sm text-slate-500">Chưa có lịch làm việc</p>
                        @endif
                    </div>
                </div>
            </aside>

            {{-- Main --}}
            <div class="space-y-6 lg:col-span-2">
                @if ($doctor->bio)
                    <div class="card-clay p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-slate-900">Giới thiệu</h2>
                        <p class="mt-3 leading-relaxed text-slate-600">{{ $doctor->bio }}</p>
                    </div>
                @endif

                <div class="card-clay overflow-hidden">
                    <div class="border-b border-slate-100 p-6 sm:p-8 sm:pb-6">
                        <h2 class="text-xl font-bold text-slate-900">Lịch làm việc chi tiết</h2>
                        <p class="mt-1 text-sm text-slate-500">Khung giờ tiếp nhận thú cưng tại phòng khám.</p>
                    </div>

                    @if ($scheduleByDay->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-brand-50/60 text-xs uppercase tracking-wider text-slate-500">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 font-semibold">Thứ</th>
                                        <th scope="col" class="px-6 py-3 font-semibold">Buổi sáng</th>
                                        <th scope="col" class="px-6 py-3 font-semibold">Buổi chiều</th>
                                        <th scope="col" class="px-6 py-3 font-semibold">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($dayNames as $dayIndex => $dayName)
                                        <tr class="transition-colors hover:bg-brand-50/40">
                                            <th scope="row" class="px-6 py-3 font-semibold text-slate-900">{{ $dayName }}</th>
                                            @php
                                                $morning = $scheduleByDay->get($dayIndex)?->where('start_time', '<', '12:00:00')->first();
                                                $afternoon = $scheduleByDay->get($dayIndex)?->where('start_time', '>=', '12:00:00')->first();
                                            @endphp
                                            <td class="px-6 py-3 text-slate-600">
                                                @if ($morning)
                                                    {{ $formatTime($morning->start_time) }} – {{ $formatTime($morning->end_time) }}
                                                @else
                                                    <span class="text-slate-300">—</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-3 text-slate-600">
                                                @if ($afternoon)
                                                    {{ $formatTime($afternoon->start_time) }} – {{ $formatTime($afternoon->end_time) }}
                                                @else
                                                    <span class="text-slate-300">—</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-3">
                                                @if ($morning || $afternoon)
                                                    <span class="badge-soft">Làm việc</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">Nghỉ</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="p-6 text-slate-500 sm:p-8">Chưa cập nhật lịch làm việc</p>
                    @endif
                </div>

                @if ($doctor->phone || $doctor->email || $doctor->address)
                    <div class="card-clay p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-slate-900">Thông tin liên hệ</h2>
                        <dl class="mt-4 space-y-3">
                            @if ($doctor->phone)
                                <div class="flex items-center gap-3 text-slate-600">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-100 text-brand-700">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </span>
                                    <a href="tel:{{ preg_replace('/\s+/', '', $doctor->phone) }}" class="transition-colors hover:text-brand-700">{{ $doctor->phone }}</a>
                                </div>
                            @endif
                            @if ($doctor->email)
                                <div class="flex items-center gap-3 text-slate-600">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-100 text-brand-700">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </span>
                                    <a href="mailto:{{ $doctor->email }}" class="break-all transition-colors hover:text-brand-700">{{ $doctor->email }}</a>
                                </div>
                            @endif
                            @if ($doctor->address)
                                <div class="flex items-start gap-3 text-slate-600">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-100 text-brand-700">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </span>
                                    <span>{{ $doctor->address }}</span>
                                </div>
                            @endif
                        </dl>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-brand-700 via-brand-600 to-emerald-600 py-16 text-white">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:28px_28px] opacity-30" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white sm:text-4xl">Đặt lịch khám với {{ $doctor->name }}</h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-50/90">Chọn khung giờ phù hợp và đặt lịch ngay hôm nay.</p>
        <a href="{{ route('booking.create', ['doctor' => $doctor->id]) }}" class="btn-accent mt-8 px-8 py-3.5 text-base">
            Đặt lịch ngay
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endsection
