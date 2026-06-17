<x-guest-layout>
    <div class="mb-4 text-center">
        <h5 class="fw-bold text-white mb-1">Registrasi Akun</h5>
        <p class="small text-muted-custom">Daftar sekarang untuk memesan antrean secara online</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label small fw-semibold text-white">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control form-control-custom" placeholder="Nama Anda" required autofocus autocomplete="name">
            @error('name')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold text-white">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-custom" placeholder="nama@email.com" required autocomplete="username">
            @error('email')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold text-white">Password</label>
            <input id="password" type="password" name="password" class="form-control form-control-custom" placeholder="Minimal 8 karakter" required autocomplete="new-password">
            @error('password')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label small fw-semibold text-white">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control form-control-custom" placeholder="Ulangi password" required autocomplete="new-password">
            @error('password_confirmation')
                <div class="text-danger small mt-1" style="font-size: 11px;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-blue-custom w-100 py-2.5 mb-3">
            Daftar Akun Baru
        </button>

        <!-- Login Link -->
        <div class="text-center mt-3 pt-2 border-top border-custom">
            <p class="small text-muted-custom mb-0">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-custom text-decoration-none fw-semibold">Masuk di sini &rarr;</a>
            </p>
        </div>
    </form>
</x-guest-layout>
