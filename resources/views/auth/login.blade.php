<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-xl font-semibold text-slate-900">Masuk ke Sistem</h2>
        <p class="mt-1 text-sm text-slate-500">Gunakan email dan kata sandi yang diberikan Admin.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@ntb.test"
                class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-slate-900 focus:ring-slate-900"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-slate-900 focus:ring-slate-900"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between text-sm">
            <label for="remember_me" class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-slate-900 focus:ring-slate-900"
                >
                <span>Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-slate-600 hover:text-slate-900 underline underline-offset-2">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <button
            type="submit"
            class="w-full py-2.5 px-4 rounded-md bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2 transition"
        >
            Masuk
        </button>
    </form>

    <p class="mt-8 pt-6 border-t border-slate-200 text-xs text-slate-500">
        Belum punya akun? Hubungi Admin untuk pembuatan akun baru.
    </p>
</x-guest-layout>