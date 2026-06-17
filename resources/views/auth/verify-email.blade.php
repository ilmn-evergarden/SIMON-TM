<x-guest-layout>
    <div class="mb-4 text-center">
        <h5 class="fw-bold text-white mb-1">Verifikasi Email Anda</h5>
        <p class="small text-muted-custom">Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi email Anda dengan mengklik link yang baru saja kami kirimkan.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small py-2 px-3 mb-4" role="alert" style="font-size: 12px; background-color: var(--emerald-bg); border-color: var(--emerald-border); color: var(--emerald-primary);">
            Link verifikasi baru telah dikirimkan ke alamat email yang Anda daftarkan.
        </div>
    @endif

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-4 pt-2 border-top border-custom">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-blue-custom btn-sm py-2 px-3">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-decoration-none text-muted-custom hover-text-white small p-0">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
