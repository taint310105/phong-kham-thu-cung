<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0d9488">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts: Varela Round (display) + Nunito Sans (body) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600;700;800&family=Varela+Round&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-brand-50/50 font-sans text-slate-900 antialiased">
        <div class="grid min-h-screen lg:grid-cols-2">
            {{-- Brand panel --}}
            <aside class="relative isolate hidden overflow-hidden bg-brand-950 p-12 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:30px_30px] opacity-25" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -right-24 top-0 h-96 w-96 rounded-full bg-brand-400/20 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-accent-500/10 blur-3xl" aria-hidden="true"></div>

                <a href="{{ route('home') }}" class="relative flex items-center gap-3" aria-label="{{ config('app.name') }} - Trang chủ">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 text-white shadow-clay-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <ellipse cx="6.6" cy="7.4" rx="1.9" ry="2.5"/>
                            <ellipse cx="11.9" cy="5.9" rx="1.9" ry="2.7"/>
                            <ellipse cx="17.2" cy="7.4" rx="1.9" ry="2.5"/>
                            <path d="M12 10.6c-2.8 0-5.1 2-5.1 4.4 0 2.1 1.8 3.5 3.5 2.8.6-.2 1.1-.4 1.6-.4s1 .2 1.6.4c1.7.7 3.5-.7 3.5-2.8 0-2.4-2.3-4.4-5.1-4.4z"/>
                        </svg>
                    </span>
                    <span class="font-display text-xl font-bold text-white">{{ config('app.name') }}</span>
                </a>

                <div class="relative max-w-md">
                    <h2 class="text-3xl font-bold leading-tight text-white sm:text-4xl">
                        Chăm sóc tận tâm cho người bạn bốn chân
                    </h2>
                    <p class="mt-4 text-lg leading-relaxed text-brand-100/80">
                        Đăng nhập để quản lý lịch hẹn, hồ sơ thú cưng và theo dõi quá trình điều trị mọi lúc, mọi nơi.
                    </p>

                    <ul class="mt-8 space-y-4">
                        @foreach ([
                            'Đặt lịch khám trực tuyến trong 1 phút',
                            'Lưu hồ sơ sức khỏe của từng bé',
                            'Nhắc lịch tiêm phòng và tái khám tự động',
                        ] as $item)
                            <li class="flex items-center gap-3 text-brand-100">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white/10 text-brand-300">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                </span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <p class="relative text-sm text-brand-300/70">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. Bảo lưu mọi quyền.
                </p>
            </aside>

            {{-- Form panel --}}
            <main class="flex items-center justify-center px-4 py-12 sm:px-8">
                <div class="w-full max-w-md">
                    <div class="mb-8 flex items-center justify-center lg:hidden">
                        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('app.name') }} - Trang chủ">
                            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 text-white shadow-clay-sm">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <ellipse cx="6.6" cy="7.4" rx="1.9" ry="2.5"/>
                                    <ellipse cx="11.9" cy="5.9" rx="1.9" ry="2.7"/>
                                    <ellipse cx="17.2" cy="7.4" rx="1.9" ry="2.5"/>
                                    <path d="M12 10.6c-2.8 0-5.1 2-5.1 4.4 0 2.1 1.8 3.5 3.5 2.8.6-.2 1.1-.4 1.6-.4s1 .2 1.6.4c1.7.7 3.5-.7 3.5-2.8 0-2.4-2.3-4.4-5.1-4.4z"/>
                                </svg>
                            </span>
                            <span class="font-display text-lg font-bold text-slate-900">{{ config('app.name') }}</span>
                        </a>
                    </div>

                    <div class="card-clay p-6 sm:p-8">
                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-sm text-slate-500">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-semibold text-brand-700 transition-colors hover:text-brand-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Về trang chủ
                        </a>
                    </p>
                </div>
            </main>
        </div>
    </body>
</html>
