@extends('layouts.master')

@section('title', 'Đặt lịch thành công - ' . config('app.name'))
@section('meta_description', 'Lịch hẹn đã đặt thành công - Phòng khám sẽ liên hệ xác nhận trong thời gian sớm nhất.')

@section('content')
<section class="bg-brand-50/40 py-12 sm:py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto">
            <div class="mt-8 flex items-center justify-center h-32">
                <svg class="h-16 w-16 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h2 class="mt-6 text-3xl font-bold text-slate-900">Đặt lịch thành công!</h2>
            <p class="mt-2 text-lg text-slate-500">Mã lịch: #{{ $summary['id'] }}</p>
            <div class="mt-6 p-4 rounded-xl bg-white shadow-clay-sm">
                <dl class="grid grid-cols-2 gap-2 text-sm text-slate-600">
                    <div>
                        <dt class="font-semibold text-slate-700">Dịch vụ</dt>
                        <dd class="font-medium text-slate-900">{{ $summary['service_name'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-700">Bác sĩ</dt>
                        <dd class="font-medium text-slate-900">{{ $summary['doctor_name'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-700">Ngày</dt>
                        <dd class="font-medium text-slate-900">{{ $summary['date'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-700">Khung giờ</dt>
                        <dd class="font-medium text-slate-900">{{ $summary['time_slot'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-700">Tổng tiền</dt>
                        <dd class="font-medium text-slate-900">{{ $summary['total_amount'] }}</dd>
                    </div>
                </dl>
            </div>
            <p class="mt-6 text-sm text-slate-400">Phòng khám sẽ gọi điện xác nhận lịch hẹn với bạn trong thời gian sớm nhất.</p>
        </div>
    </div>
</section>
@endsection
