<x-guest-layout>
    <div class="mb-4 text-center">
        <h5 class="fw-bold text-white mb-1">Reset Password</h5>
        <p class="small text-muted-custom">Masukkan password baru Anda untuk memulihkan akun.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold text-white">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control form-control-custom" required autofocus autocomplete="username">
            @error('email')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold text-white">Password Baru</label>
            <input id="password" type="password" name="password" class="form-control form-control-custom" placeholder="Minimal 8 karakter" required autocomplete="new-password">
            @error('password')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label small fw-semibold text-white">Konfirmasi Password Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control form-control-custom" placeholder="Ulangi password baru" required autocomplete="new-password">
            @error('password_confirmation')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-blue-custom w-100 py-2.5">
            Reset Password Saya
        </button>
    </form>
</x-guest-layout>
