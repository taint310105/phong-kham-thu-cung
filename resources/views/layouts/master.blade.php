<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-pt-20">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0d9488">

    <!-- Primary SEO Tags -->
    <title>@yield('title', config('app.name', 'Phòng khám Thú cưng'))</title>
    <meta name="description" content="@yield('meta_description', 'Phòng khám thú cưng uy tín - Khám bệnh, tiêm phòng, spa chăm sóc thú cưng chuyên nghiệp. Đặt lịch online nhanh chóng.')">
    <meta name="keywords" content="@yield('meta_keywords', 'phòng khám thú cưng, khám bệnh thú cưng, tiêm phòng chó mèo, spa thú cưng, đặt lịch khám thú cưng')">
    <meta name="author" content="{{ config('app.name') }}">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', 'Phòng khám thú cưng uy tín - Khám bệnh, tiêm phòng, spa chăm sóc thú cưng chuyên nghiệp.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:locale" content="vi_VN">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:url" content="@yield('twitter_url', url()->current())">
    <meta name="twitter:title" content="@yield('twitter_title', config('app.name'))">
    <meta name="twitter:description" content="@yield('twitter_description', 'Phòng khám thú cưng uy tín - Khám bệnh, tiêm phòng, spa chăm sóc thú cưng chuyên nghiệp.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/og-default.jpg'))">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- Fonts: Varela Round (display) + Nunito Sans (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;500;600;700;800&family=Varela+Round&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Additional Head Content -->
    @stack('head')
</head>
<body class="flex min-h-screen flex-col font-sans antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-white focus:px-5 focus:py-3 focus:font-semibold focus:text-brand-700 focus:shadow-clay">
        Bỏ qua điều hướng, đến nội dung chính
    </a>

    <!-- Navigation -->
    @include('layouts.navigation')

    <!-- Page Content -->
    <main id="main-content" class="min-h-screen flex-1 pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    @stack('scripts')
</body>
</html>
