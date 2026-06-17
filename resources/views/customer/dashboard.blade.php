<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 text-light py-2">
            {{ __('Dashboard Pelanggan') }}
        </h2>
    </x-slot>

    <div class="container-xl py-4">
        <div class="row g-4">
            
            <!-- Welcome Header Card -->
            <div class="col-12">
                <div class="card card-custom p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-4">
                    <div>
                        <h1 class="h3 font-weight-bold text-white mb-2">
                            Halo, {{ Auth::user()->name }}
                        </h1>
                        <p class="text-muted mb-0 max-w-xl">
                            Selamat datang kembali di portal antrean. Di sini Anda dapat memantau status antrean servis kendaraan Anda secara real-time.
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="{{ route('queues.create') }}" class="btn btn-blue-custom px-4 py-2 font-semibold">
                            Ambil Antrean Baru
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="col-md-6">
                <div class="card card-custom p-4">
                    <p class="text-muted text-uppercase tracking-wider small font-semibold mb-2">Total Antrean Saya</p>
                    <p id="stat-my-queues" class="h1 font-mono text-white mb-0">{{ $myQueues }}</p>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card card-custom p-4">
                    <p class="text-muted text-uppercase tracking-wider small font-semibold mb-2">Antrean Aktif</p>
                    <p id="stat-active-queues" class="h1 font-mono text-blue-custom mb-0">{{ $activeQueue }}</p>
                </div>
            </div>

            <!-- Queue History Section -->
            <div class="col-12">
                <div class="card card-custom overflow-hidden">
                    <div class="card-header border-custom bg-transparent px-4 py-3">
                        <h3 class="h6 font-weight-bold text-slate-200 text-uppercase tracking-wider mb-1">
                            Daftar Riwayat Antrean
                        </h3>
                        <p class="text-muted small mb-0">
                            Riwayat lengkap dan status pendaftaran antrean Anda.
                        </p>
                    </div>

                    @if($recentQueues->isEmpty())
                        <!-- Empty State -->
                        <div class="card-body text-center py-5">
                            <h4 class="h6 text-white mb-2">Belum ada antrean terdaftar</h4>
                            <p class="text-muted small mb-4 mx-auto" style="max-width: 320px;">
                                Anda belum mengambil nomor antrean servis untuk saat ini.
                            </p>
                            <a href="{{ route('queues.create') }}" class="btn btn-blue-custom px-4 py-2 font-semibold">
                                Ambil Antrean Pertama
                            </a>
                        </div>
                    @else
                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="px-4 py-3">No. Tiket</th>
                                        <th scope="col" class="px-4 py-3">Layanan</th>
                                        <th scope="col" class="px-4 py-3">Detail Kendaraan</th>
                                        <th scope="col" class="px-4 py-3">Keluhan</th>
                                        <th scope="col" class="px-4 py-3">Tanggal Daftar</th>
                                        <th scope="col" class="px-4 py-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentQueues as $queue)
                                        <tr>
                                            <td class="px-4 py-3 font-mono font-bold text-blue-custom text-nowrap">
                                                {{ $queue->queue_number }}
                                            </td>
                                            <td class="px-4 py-3 font-weight-semibold text-white">
                                                {{ $queue->service->service_name ?? 'Layanan Umum' }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="text-white font-bold">{{ $queue->vehicle_name }}</div>
                                                <div class="small text-muted mt-1">
                                                    <span class="text-light font-mono">{{ $queue->plate_number }}</span> • {{ $queue->vehicle_color }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-muted text-truncate" style="max-width: 250px;" title="{{ $queue->complaint }}">
                                                {{ $queue->complaint }}
                                            </td>
                                            <td class="px-4 py-3 text-muted">
                                                <div>{{ $queue->created_at->format('d M Y') }}</div>
                                                <div class="small mt-1">{{ $queue->created_at->format('H:i') }} WIB</div>
                                            </td>
                                            <td class="px-4 py-3 text-center" id="queue-status-{{ $queue->id }}">
                                                @if($queue->status === 'menunggu')
                                                    <span class="badge badge-waiting-custom uppercase font-weight-bold">
                                                        Menunggu
                                                    </span>
                                                @elseif($queue->status === 'diproses')
                                                    <span class="badge badge-processing-custom uppercase font-weight-bold">
                                                        Diproses
                                                    </span>
                                                @elseif($queue->status === 'selesai')
                                                    <span class="badge badge-completed-custom uppercase font-weight-bold">
                                                        Selesai
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary uppercase font-weight-bold">
                                                        {{ ucfirst($queue->status) }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- Polling AJAX Script for Real-Time Status Updates -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Poll status every 4 seconds
            setInterval(async function() {
                try {
                    const response = await fetch("{{ route('customer.dashboard') }}", {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (!response.ok) return;

                    const data = await response.json();
                    if (data.success) {
                        // Update stats counts
                        const myQueuesStat = document.getElementById('stat-my-queues');
                        const activeQueuesStat = document.getElementById('stat-active-queues');
                        if (myQueuesStat) myQueuesStat.innerText = data.myQueues;
                        if (activeQueuesStat) activeQueuesStat.innerText = data.activeQueue;

                        // Update queue badges
                        data.queues.forEach(queue => {
                            const statusCell = document.getElementById(`queue-status-${queue.id}`);
                            if (statusCell) {
                                const currentBadge = statusCell.querySelector('.badge');
                                // Only render new HTML if the status badge actually changed
                                if (!currentBadge || currentBadge.innerText.trim().toLowerCase() !== queue.status.toLowerCase()) {
                                    statusCell.innerHTML = getBadgeHTML(queue.status);
                                }
                            }
                        });
                    }
                } catch (error) {
                    console.error('Polling error:', error);
                }
            }, 4000);

            function getBadgeHTML(status) {
                if (status === 'menunggu') {
                    return `<span class="badge badge-waiting-custom uppercase font-weight-bold">Menunggu</span>`;
                } else if (status === 'diproses') {
                    return `<span class="badge badge-processing-custom uppercase font-weight-bold">Diproses</span>`;
                } else if (status === 'selesai') {
                    return `<span class="badge badge-completed-custom uppercase font-weight-bold">Selesai</span>`;
                } else {
                    return `<span class="badge bg-secondary uppercase font-weight-bold">${status.charAt(0).toUpperCase() + status.slice(1)}</span>`;
                }
            }
        });
    </script>
</x-app-layout>