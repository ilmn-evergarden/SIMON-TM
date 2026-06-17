<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-4 text-center">
        <h5 class="fw-bold text-white mb-1">Selamat Datang Kembali</h5>
        <p class="small text-muted-custom">Silakan masuk ke akun Anda untuk melanjutkan</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold text-white">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-custom" placeholder="nama@email.com" required autofocus autocomplete="username">
            @error('email')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label small fw-semibold text-white mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-blue-custom text-decoration-none" href="{{ route('password.request') }}" style="font-size: 11px;">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" class="form-control form-control-custom" placeholder="••••••••" required autocomplete="current-password">
            @error('password')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
            <label class="form-check-label text-muted-custom small" for="remember_me">
                Ingat saya di perangkat ini
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-blue-custom w-100 py-2.5 mb-3">
            Masuk ke Akun
        </button>

        <!-- Register Link -->
        @if (Route::has('register'))
            <div class="text-center mt-3 pt-2 border-top border-custom">
                <p class="small text-muted-custom mb-0">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-blue-custom text-decoration-none fw-semibold">Daftar Sekarang &rarr;</a>
                </p>
            </div>
        @endif
    </form>
</x-guest-layout>
