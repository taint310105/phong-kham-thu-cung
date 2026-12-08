@extends('layouts.master')

@section('title', 'Tài khoản của tôi - ' . config('app.name'))

@section('content')
<section class="bg-brand-50/40 py-12 sm:py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-brand-100 text-brand-600 shadow-clay-sm">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </span>
            <h1 class="mt-5 text-3xl font-bold text-slate-900">Tài khoản của tôi</h1>
            <p class="mt-2 text-lg text-slate-600">Chào mừng {{ auth()->user()->name }}! Quản lý lịch hẹn và hồ sơ thú cưng tại đây.</p>
        </div>

        <div class="mx-auto mt-10 grid max-w-4xl grid-cols-1 gap-6 md:grid-cols-3">
            <a href="{{ route('booking.create') }}" class="card-clay card-hover p-6 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-brand-100 text-brand-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-bold text-slate-900">Đặt lịch khám</h2>
                <p class="mt-1 text-sm text-slate-500">Đặt lịch khám, tiêm phòng, spa cho thú cưng.</p>
            </a>

            <a href="{{ route('customer.appointments.index') }}" class="card-clay card-hover p-6 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-accent-100 text-accent-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-bold text-slate-900">Lịch hẹn của tôi</h2>
                <p class="mt-1 text-sm text-slate-500">Xem và quản lý các lịch hẹn đã đặt.</p>
            </a>

            <a href="{{ route('customer.pets.index') }}" class="card-clay card-hover p-6 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-brand-100 text-brand-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </span>
                <h2 class="mt-4 text-lg font-bold text-slate-900">Thú cưng của tôi</h2>
                <p class="mt-1 text-sm text-slate-500">Quản lý hồ sơ sức khỏe của từng bé.</p>
            </a>
        </div>
    </div>
</section>
@endsection
