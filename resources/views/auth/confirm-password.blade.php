<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Xác nhận mật khẩu</h1>
        <p class="mt-1 text-sm text-slate-500">
            Đây là khu vực bảo mật. Vui lòng nhập lại mật khẩu để tiếp tục.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" value="Mật khẩu" />
            <x-text-input id="password" class="mt-1.5 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-3 text-sm">
            Xác nhận
        </x-primary-button>
    </form>
</x-guest-layout>
