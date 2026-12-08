{{--
    Shared breadcrumb bar.

    Usage:
    @include('partials.breadcrumbs', ['items' => [
        ['label' => 'Trang chủ', 'url' => route('home')],
        ['label' => 'Dịch vụ', 'url' => route('services.index')],
        ['label' => $service->name],
    ]])
--}}
<nav class="border-b border-brand-100/70 bg-brand-50/40" aria-label="Breadcrumb">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 py-3 text-sm">
            @foreach ($items as $item)
                @if (!empty($item['url']) && !$loop->last)
                    <li class="flex items-center gap-2">
                        <a href="{{ $item['url'] }}" class="font-medium text-slate-500 transition-colors hover:text-brand-700">{{ $item['label'] }}</a>
                        <svg class="h-4 w-4 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                    </li>
                @else
                    <li class="flex items-center gap-2">
                        <span class="max-w-[16rem] truncate font-semibold text-slate-700 sm:max-w-xs" @if ($loop->last) aria-current="page" @endif>{{ $item['label'] }}</span>
                        @unless ($loop->last)
                            <svg class="h-4 w-4 text-slate-300" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        @endunless
                    </li>
                @endif
            @endforeach
        </ol>
    </div>
</nav>
