<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 text-light py-2">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="container-xl py-4">
        <div class="row g-4">
            
            <!-- Welcome Admin Header -->
            <div class="col-12">
                <div class="card card-custom p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-4">
                    <div>
                        <h1 class="h3 font-weight-bold text-white mb-2">
                            Selamat Datang, Admin Bengkel
                        </h1>
                        <p class="text-muted mb-0 max-w-xl">
                            Berikut adalah ringkasan aktivitas antrean servis kendaraan hari ini. Gunakan panel admin untuk memperbarui dan mengelola alur kerja antrean.
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="{{ route('admin.queues.index') }}" class="btn btn-outline-light border-custom px-4 py-2 font-semibold">
                            Kelola Antrean Kerja
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Grid -->
            <div class="col-6 col-lg-3">
                <div class="card card-custom p-4">
                    <p class="text-muted text-uppercase tracking-wider small font-semibold mb-2">Total Antrean</p>
                    <p class="h1 font-mono text-white mb-0">{{ $totalQueue }}</p>
                </div>
            </div>
            
            <div class="col-6 col-lg-3">
                <div class="card card-custom p-4">
                    <p class="text-amber-500 text-uppercase tracking-wider small font-semibold mb-2">Menunggu</p>
                    <p class="h1 font-mono text-amber-500 mb-0">{{ $waiting }}</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card card-custom p-4">
                    <p class="text-blue-custom text-uppercase tracking-wider small font-semibold mb-2">Diproses</p>
                    <p class="h1 font-mono text-blue-custom mb-0">{{ $processing }}</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card card-custom p-4">
                    <p class="text-success text-uppercase tracking-wider small font-semibold mb-2">Selesai</p>
                    <p class="h1 font-mono text-success mb-0">{{ $completed }}</p>
                </div>
            </div>

            <!-- Active Work Feed -->
            <div class="col-12">
                <div class="card card-custom overflow-hidden">
                    <div class="card-header border-custom bg-transparent px-4 py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 font-weight-bold text-slate-200 text-uppercase tracking-wider mb-1">
                                Pekerjaan Aktif Saat Ini
                            </h3>
                            <p class="text-muted small mb-0">
                                Menampilkan maksimal 5 antrean aktif (menunggu atau sedang diproses).
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('admin.queues.index') }}" class="text-blue-custom font-semibold small text-decoration-none">
                                Lihat Semua &rarr;
                            </a>
                        </div>
                    </div>

                    @if($activeQueues->isEmpty())
                        <div class="card-body text-center py-5">
                            <p class="h6 text-white mb-1">Semua antrean selesai dikerjakan</p>
                            <p class="text-muted small mb-0">Tidak ada antrean aktif saat ini.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($activeQueues as $queue)
                                <div class="list-group-item bg-transparent border-custom p-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="d-inline-flex align-items-center justify-content-center border border-custom bg-dark text-blue-custom font-mono font-bold rounded-3 px-3 py-2 h5 mb-0" style="min-width: 60px;">
                                            {{ $queue->queue_number }}
                                        </span>
                                        <div>
                                            <div class="h6 text-white font-weight-bold mb-1">
                                                {{ $queue->vehicle_name }} <span class="text-muted small">({{ $queue->vehicle_color }})</span>
                                            </div>
                                            <div class="small text-muted">
                                                Pelanggan: <span class="text-light font-weight-medium">{{ $queue->user->name }}</span> • Layanan: <span class="text-light font-weight-medium">{{ $queue->service->service_name ?? 'Layanan Umum' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between w-100 w-sm-auto gap-3">
                                        @if($queue->status === 'menunggu')
                                            <span class="badge badge-waiting-custom uppercase font-weight-bold">
                                                Menunggu
                                            </span>
                                        @else
                                            <span class="badge badge-processing-custom uppercase font-weight-bold">
                                                Diproses
                                            </span>
                                        @endif
                                        <a href="{{ route('admin.queues.index') }}" class="btn btn-sm btn-outline-light border-custom px-3 py-1.5 font-semibold">
                                            Kelola
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>