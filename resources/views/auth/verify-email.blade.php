<x-guest-layout>
    <div class="mb-6">
        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-brand-100 text-brand-700">
            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </span>
        <h1 class="mt-4 text-2xl font-bold text-slate-900">Xác thực email</h1>
        <p class="mt-1 text-sm leading-relaxed text-slate-500">
            Cảm ơn bạn đã đăng ký! Vui lòng kiểm tra hộp thư và nhấn vào liên kết xác thực chúng tôi vừa gửi.
            Nếu chưa nhận được, bạn có thể yêu cầu gửi lại.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-2xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm font-medium text-brand-800">
            Liên kết xác thực mới đã được gửi đến email bạn đăng ký.
        </div>
    @endif

    <div class="flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full justify-center py-3 text-sm">
                Gửi lại email xác thực
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full rounded-xl px-4 py-3 text-sm font-semibold text-slate-500 transition-colors hover:text-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                Đăng xuất
            </button>
        </form>
    </div>
</x-guest-layout>
