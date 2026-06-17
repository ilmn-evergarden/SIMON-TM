<x-guest-layout>
    <div class="mb-4 text-center">
        <h5 class="fw-bold text-white mb-1">Lupa Password?</h5>
        <p class="small text-muted-custom">Masukkan email Anda dan kami akan mengirimkan link reset password baru.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="form-label small fw-semibold text-white">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-custom" placeholder="nama@email.com" required autofocus>
            @error('email')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-blue-custom w-100 py-2.5 mb-3">
            Kirim Link Reset Password
        </button>

        <!-- Back to Login -->
        <div class="text-center mt-3 pt-2 border-top border-custom">
            <a href="{{ route('login') }}" class="text-blue-custom text-decoration-none small fw-semibold">
                &larr; Kembali ke Halaman Masuk
            </a>
        </div>
    </form>
</x-guest-layout>
