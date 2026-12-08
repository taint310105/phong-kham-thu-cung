{{--
    Shared inner-page hero.
    Usage: @include('partials.page-hero', ['title' => '...', 'subtitle' => '...', 'eyebrow' => '...'])
--}}
<section class="page-hero">
    <div class="pointer-events-none absolute inset-0 bg-dot-grid bg-[size:26px_26px] opacity-40" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-400/25 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-accent-500/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 sm:py-20 lg:px-8">
        @if (!empty($eyebrow))
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-sm font-semibold text-brand-100 backdrop-blur">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <ellipse cx="6.6" cy="7.4" rx="1.9" ry="2.5"/>
                    <ellipse cx="11.9" cy="5.9" rx="1.9" ry="2.7"/>
                    <ellipse cx="17.2" cy="7.4" rx="1.9" ry="2.5"/>
                    <path d="M12 10.6c-2.8 0-5.1 2-5.1 4.4 0 2.1 1.8 3.5 3.5 2.8.6-.2 1.1-.4 1.6-.4s1 .2 1.6.4c1.7.7 3.5-.7 3.5-2.8 0-2.4-2.3-4.4-5.1-4.4z"/>
                </svg>
                {{ $eyebrow }}
            </span>
        @endif

        <h1 class="mx-auto mt-5 max-w-3xl text-4xl font-bold text-white sm:text-5xl">
            {{ $title }}
        </h1>

        @if (!empty($subtitle))
            <p class="mx-auto mt-4 max-w-2xl text-lg text-brand-100/90">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
