<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 text-light py-2">
            {{ __('Kelola Antrean Layanan') }}
        </h2>
    </x-slot>

    @php
        $total = $queues->count();
        $waiting = $queues->where('status', 'menunggu')->count();
        $processing = $queues->where('status', 'diproses')->count();
        $completed = $queues->where('status', 'selesai')->count();
    @endphp

    <div class="container-xl py-4">
        <div class="row g-4">

            <!-- Success Alert Banner (for non-AJAX fallbacks) -->
            @if(session('success'))
                <div class="col-12" id="standard-success-alert">
                    <div class="alert alert-success bg-transparent border-success text-success p-3 rounded-3 mb-0" role="alert">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Mini Summary Dashboard Cards -->
            <div class="col-6 col-lg-3">
                <div class="card card-custom p-4">
                    <p class="text-muted text-uppercase tracking-wider small font-semibold mb-2">Total Antrean</p>
                    <p id="stat-total" class="h2 font-mono text-white mb-0">{{ $total }}</p>
                </div>
            </div>
            
            <div class="col-6 col-lg-3">
                <div class="card card-custom p-4">
                    <p class="text-amber-500 text-uppercase tracking-wider small font-semibold mb-2">Menunggu</p>
                    <p id="stat-waiting" class="h2 font-mono text-amber-500 mb-0">{{ $waiting }}</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card card-custom p-4">
                    <p class="text-blue-custom text-uppercase tracking-wider small font-semibold mb-2">Diproses</p>
                    <p id="stat-processing" class="h2 font-mono text-blue-custom mb-0">{{ $processing }}</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card card-custom p-4">
                    <p class="text-success text-uppercase tracking-wider small font-semibold mb-2">Selesai</p>
                    <p id="stat-completed" class="h2 font-mono text-success mb-0">{{ $completed }}</p>
                </div>
            </div>

            <!-- Queue List & Control Board -->
            <div class="col-12">
                <div class="card card-custom overflow-hidden">
                    <div class="card-header border-custom bg-transparent px-4 py-3">
                        <h3 class="h6 font-weight-bold text-slate-200 text-uppercase tracking-wider mb-1">
                            Daftar Antrean Kerja
                        </h3>
                        <p class="text-muted small mb-0">
                            Gunakan tombol status di sebelah kanan untuk memperbarui tahapan kerja secara langsung.
                        </p>
                    </div>

                    <!-- Search & Filter Form -->
                    <div class="card-body border-custom border-bottom bg-transparent p-4">
                        <form action="{{ route('admin.queues.index') }}" method="GET" class="row g-3 align-items-end">
                            <!-- Search Input -->
                            <div class="col-md-6">
                                <label for="search" class="form-label text-muted small text-uppercase tracking-wider font-semibold mb-1">Pencarian</label>
                                <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                       placeholder="Cari nama pelanggan, nomor tiket, plat kendaraan..." 
                                       class="form-control bg-dark border-custom text-light shadow-none">
                            </div>

                            <!-- Filter by Status -->
                            <div class="col-md-3">
                                <label for="status" class="form-label text-muted small text-uppercase tracking-wider font-semibold mb-1">Status</label>
                                <select name="status" id="status" class="form-select bg-dark border-custom text-light shadow-none">
                                    <option value="">Semua Status</option>
                                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>

                            <!-- Filter by Service -->
                            <div class="col-md-3">
                                <label for="service_id" class="form-label text-muted small text-uppercase tracking-wider font-semibold mb-1">Layanan</label>
                                <select name="service_id" id="service_id" class="form-select bg-dark border-custom text-light shadow-none">
                                    <option value="">Semua Layanan</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>
                                            {{ $service->service_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Action Buttons -->
                            <div class="col-12 d-flex justify-content-end gap-2 border-top border-custom pt-3 mt-3">
                                @if(request()->anyFilled(['search', 'status', 'service_id']))
                                    <a href="{{ route('admin.queues.index') }}" class="btn btn-outline-light border-custom px-4">
                                        Bersihkan
                                    </a>
                                @endif
                                <button type="submit" class="btn btn-blue-custom px-4">
                                    Cari & Filter
                                </button>
                            </div>
                        </form>
                    </div>

                    @if($queues->isEmpty())
                        <!-- Empty State -->
                        <div class="card-body text-center py-5">
                            @if(request()->anyFilled(['search', 'status', 'service_id']))
                                <h4 class="h6 text-white mb-2">Tidak menemukan antrean</h4>
                                <p class="text-muted small mb-4 mx-auto" style="max-width: 320px;">
                                    Kriteria pencarian or filter Anda tidak cocok dengan antrean mana pun.
                                </p>
                                <a href="{{ route('admin.queues.index') }}" class="btn btn-outline-light border-custom px-4">
                                    Reset Pencarian
                                </a>
                            @else
                                <h4 class="h6 text-white mb-2">Tidak ada antrean hari ini</h4>
                                <p class="text-muted small mb-0">
                                    Belum ada pelanggan yang mendaftar atau mengambil nomor antrean.
                                </p>
                            @endif
                        </div>
                    @else
                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="px-4 py-3">No. Tiket</th>
                                        <th scope="col" class="px-4 py-3">Pelanggan</th>
                                        <th scope="col" class="px-4 py-3">Detail Kendaraan</th>
                                        <th scope="col" class="px-4 py-3">Layanan</th>
                                        <th scope="col" class="px-4 py-3">Keluhan</th>
                                        <th scope="col" class="px-4 py-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($queues as $queue)
                                        <tr>
                                            <td class="px-4 py-3 font-mono font-bold text-blue-custom text-nowrap">
                                                {{ $queue->queue_number }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="text-white font-bold">{{ $queue->user->name ?? 'Pelanggan Umum' }}</div>
                                                <div class="small text-muted mt-1">{{ $queue->user->email ?? '-' }}</div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="text-white font-bold">{{ $queue->vehicle_name }}</div>
                                                <div class="small text-muted mt-1">
                                                    <span class="text-light font-mono">{{ $queue->plate_number }}</span> • {{ $queue->vehicle_color }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-white fw-semibold">
                                                {{ $queue->service->service_name ?? 'Layanan Umum' }}
                                            </td>
                                            <td class="px-4 py-3 text-muted text-truncate" style="max-width: 200px;" title="{{ $queue->complaint }}">
                                                {{ $queue->complaint }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <div class="d-inline-flex align-items-center justify-content-center gap-2" id="status-container-{{ $queue->id }}">
                                                    <!-- Current status badge -->
                                                    <span class="badge {{ $queue->status === 'menunggu' ? 'badge-waiting-custom' : ($queue->status === 'diproses' ? 'badge-processing-custom' : 'badge-completed-custom') }} px-2.5 py-1.5 text-uppercase font-bold tracking-wider" style="font-size: 10px; min-width: 85px; text-align: center;">
                                                        {{ $queue->status }}
                                                    </span>

                                                    <!-- Action wrapper -->
                                                    <div class="action-wrapper d-inline-flex align-items-center gap-1.5">
                                                        @if($queue->status === 'menunggu')
                                                            <form action="{{ route('queues.update', $queue) }}" method="POST" class="status-form m-0" data-queue-id="{{ $queue->id }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="diproses">
                                                                <button type="submit" class="btn btn-action-custom btn-blue-custom" title="Mulai Proses Pengerjaan">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                                                                    Mulai
                                                                </button>
                                                            </form>
                                                        @elseif($queue->status === 'diproses')
                                                            <form action="{{ route('queues.update', $queue) }}" method="POST" class="status-form m-0" data-queue-id="{{ $queue->id }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="selesai">
                                                                <button type="submit" class="btn btn-action-custom btn-success border-0" style="background-color: #238636;" title="Tandai Selesai">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check"><path d="M20 6 9 17l-5-5"/></svg>
                                                                    Selesai
                                                                </button>
                                                            </form>
                                                            <form action="{{ route('queues.update', $queue) }}" method="POST" class="status-form m-0" data-queue-id="{{ $queue->id }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="menunggu">
                                                                <button type="submit" class="btn btn-action-custom btn-outline-warning" style="border-color: rgba(210,153,34,0.4);" title="Kembalikan ke Menunggu">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-undo-2"><path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/></svg>
                                                                </button>
                                                            </form>
                                                        @elseif($queue->status === 'selesai')
                                                            <span class="text-success d-inline-flex align-items-center justify-content-center px-1" title="Selesai Dikerjakan">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-check text-success"><path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/></svg>
                                                            </span>
                                                            <form action="{{ route('queues.update', $queue) }}" method="POST" class="status-form m-0" data-queue-id="{{ $queue->id }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="diproses">
                                                                <button type="submit" class="btn btn-action-custom btn-outline-secondary border-custom" style="color: var(--text-muted);" title="Kembalikan ke Diproses">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-undo-2"><path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/></svg>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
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

    <!-- AJAX Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Event delegation to capture forms that are added dynamically
            document.addEventListener('submit', async function(e) {
                const form = e.target;
                if (!form.classList.contains('status-form')) return;
                
                e.preventDefault();

                const queueId = form.getAttribute('data-queue-id');
                const url = form.getAttribute('action');
                const container = document.getElementById(`status-container-${queueId}`);
                const submitBtn = form.querySelector('button[type="submit"]');

                if (!container || !submitBtn) return;

                const badge = container.querySelector('.badge');
                const actionWrapper = container.querySelector('.action-wrapper');

                // Disable all buttons in this container to prevent double clicks
                const allButtons = container.querySelectorAll('button');
                allButtons.forEach(btn => btn.disabled = true);
                
                // Show loading state on the badge itself
                let originalBadgeHTML = '';
                if (badge) {
                    originalBadgeHTML = badge.innerHTML;
                    badge.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true" style="width: 8px; height: 8px; border-width: 1.5px; vertical-align: middle;"></span> Loading...`;
                    badge.style.opacity = '0.7';
                }

                // Dim the action wrapper
                if (actionWrapper) {
                    actionWrapper.style.opacity = '0.4';
                    actionWrapper.style.pointerEvents = 'none';
                }

                const originalBtnHTML = submitBtn.innerHTML;
                submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 10px; height: 10px; border-width: 2px;"></span>`;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams(new FormData(form))
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Re-render the status container inner content
                        container.innerHTML = getStatusContainerHTML(queueId, data.status, url);

                        // Update stats counters
                        document.getElementById('stat-waiting').innerText = data.stats.waiting;
                        document.getElementById('stat-processing').innerText = data.stats.processing;
                        document.getElementById('stat-completed').innerText = data.stats.completed;

                        showToast(data.message);

                        const alertBanner = document.getElementById('standard-success-alert');
                        if (alertBanner) alertBanner.remove();

                    } else {
                        alert('Gagal memperbarui status antrean.');
                        allButtons.forEach(btn => btn.disabled = false);
                        submitBtn.innerHTML = originalBtnHTML;
                        if (badge) {
                            badge.innerHTML = originalBadgeHTML;
                            badge.style.opacity = '1';
                        }
                        if (actionWrapper) {
                            actionWrapper.style.opacity = '1';
                            actionWrapper.style.pointerEvents = 'auto';
                        }
                    }
                } catch (error) {
                    console.error('AJAX Error:', error);
                    alert('Terjadi kesalahan koneksi jaringan.');
                    allButtons.forEach(btn => btn.disabled = false);
                    submitBtn.innerHTML = originalBtnHTML;
                    if (badge) {
                        badge.innerHTML = originalBadgeHTML;
                        badge.style.opacity = '1';
                    }
                    if (actionWrapper) {
                        actionWrapper.style.opacity = '1';
                        actionWrapper.style.pointerEvents = 'auto';
                    }
                }
            });

            // Helper to generate dynamic status layout based on current status
            function getStatusContainerHTML(queueId, status, actionUrl) {
                let badgeClass = '';
                let badgeText = '';
                let actionHTML = '';

                if (status === 'menunggu') {
                    badgeClass = 'badge-waiting-custom';
                    badgeText = 'Menunggu';
                    actionHTML = `
                        <form action="${actionUrl}" method="POST" class="status-form m-0" data-queue-id="${queueId}">
                            <input type="hidden" name="_token" value="${getCsrfToken()}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="status" value="diproses">
                            <button type="submit" class="btn btn-action-custom btn-blue-custom" title="Mulai Proses Pengerjaan">
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                                Mulai
                            </button>
                        </form>
                    `;
                } else if (status === 'diproses') {
                    badgeClass = 'badge-processing-custom';
                    badgeText = 'Diproses';
                    actionHTML = `
                        <form action="${actionUrl}" method="POST" class="status-form m-0" data-queue-id="${queueId}">
                            <input type="hidden" name="_token" value="${getCsrfToken()}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="status" value="selesai">
                            <button type="submit" class="btn btn-action-custom btn-success border-0" style="background-color: #238636;" title="Tandai Selesai">
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check"><path d="M20 6 9 17l-5-5"/></svg>
                                Selesai
                            </button>
                        </form>
                        <form action="${actionUrl}" method="POST" class="status-form m-0" data-queue-id="${queueId}">
                            <input type="hidden" name="_token" value="${getCsrfToken()}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="status" value="menunggu">
                            <button type="submit" class="btn btn-action-custom btn-outline-warning" style="border-color: rgba(210,153,34,0.4);" title="Kembalikan ke Menunggu">
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-undo-2"><path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/></svg>
                            </button>
                        </form>
                    `;
                } else if (status === 'selesai') {
                    badgeClass = 'badge-completed-custom';
                    badgeText = 'Selesai';
                    actionHTML = `
                        <span class="text-success d-inline-flex align-items-center justify-content-center px-1" title="Selesai Dikerjakan">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-check text-success"><path d="M18 6 7 17l-5-5"/><path d="m22 10-7.5 7.5L13 16"/></svg>
                        </span>
                        <form action="${actionUrl}" method="POST" class="status-form m-0" data-queue-id="${queueId}">
                            <input type="hidden" name="_token" value="${getCsrfToken()}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="status" value="diproses">
                            <button type="submit" class="btn btn-action-custom btn-outline-secondary border-custom" style="color: var(--text-muted);" title="Kembalikan ke Diproses">
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-undo-2"><path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/></svg>
                            </button>
                        </form>
                    `;
                }

                return `
                    <span class="badge ${badgeClass} px-2.5 py-1.5 text-uppercase font-bold tracking-wider" style="font-size: 10px; min-width: 85px; text-align: center;">
                        ${badgeText}
                    </span>
                    <div class="action-wrapper d-inline-flex align-items-center gap-1.5">
                        ${actionHTML}
                    </div>
                `;
            }

            function getCsrfToken() {
                return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            }

            function showToast(message) {
                let toast = document.createElement('div');
                toast.className = 'fixed-toast';
                toast.innerHTML = `
                    <span class="small fw-bold text-light">${message}</span>
                `;
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.classList.add('show');
                }, 100);
                
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }
        });
    </script>
</x-app-layout>