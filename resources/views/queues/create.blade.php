<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 text-light py-2">
            {{ __('Ambil Antrean Servis') }}
        </h2>
    </x-slot>

    <div class="container-xl py-4" style="max-width: 768px;">
        <div class="row g-4">
            
            <!-- Success Alert -->
            @if(session('success'))
                <div class="col-12">
                    <div class="alert alert-success bg-transparent border-success text-success p-3 rounded-3 d-flex align-items-center justify-content-between mb-0" role="alert">
                        <div>{{ session('success') }}</div>
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-success border-0 text-decoration-underline font-weight-bold">
                            Lihat di Dashboard &rarr;
                        </a>
                    </div>
                </div>
            @endif

            <!-- Form Card -->
            <div class="col-12">
                <div class="card card-custom overflow-hidden">
                    <div class="card-header border-custom bg-transparent px-4 py-3">
                        <h3 class="h6 font-weight-bold text-white mb-1">Formulir Pendaftaran Antrean</h3>
                        <p class="text-muted small mb-0">
                            Silakan lengkapi detail kendaraan dan keluhan Anda di bawah ini untuk mendapatkan nomor tiket antrean servis.
                        </p>
                    </div>

                    <div class="card-body p-4 bg-transparent">
                        <form action="{{ route('queues.store') }}" method="POST" class="row g-3">
                            @csrf

                            <!-- Service Selection -->
                            <div class="col-12">
                                <label for="service_id" class="form-label text-muted small text-uppercase tracking-wider font-semibold mb-1">
                                    Jenis Layanan <span class="text-danger">*</span>
                                </label>
                                <select name="service_id" id="service_id" required class="form-select bg-dark border-custom text-light py-2 px-3 shadow-none">
                                    <option value="">Pilih Layanan Servis</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                            {{ $service->service_name }} (Estimasi: {{ $service->estimated_duration }} Menit)
                                        </option>
                                    @endforeach
                                </select>
                                @error('service_id')
                                    <div class="text-danger small font-semibold mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Vehicle Name -->
                            <div class="col-md-6">
                                <label for="vehicle_name" class="form-label text-muted small text-uppercase tracking-wider font-semibold mb-1">
                                    Nama Kendaraan <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="vehicle_name" id="vehicle_name" required value="{{ old('vehicle_name') }}"
                                       placeholder="cth: Honda Vario 150 / Yamaha NMAX"
                                       class="form-control bg-dark border-custom text-light py-2 px-3 shadow-none">
                                @error('vehicle_name')
                                    <div class="text-danger small font-semibold mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Vehicle Color -->
                            <div class="col-md-6">
                                <label for="vehicle_color" class="form-label text-muted small text-uppercase tracking-wider font-semibold mb-1">
                                    Warna Kendaraan <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="vehicle_color" id="vehicle_color" required value="{{ old('vehicle_color') }}"
                                       placeholder="cth: Hitam Doff / Merah Metalik"
                                       class="form-control bg-dark border-custom text-light py-2 px-3 shadow-none">
                                @error('vehicle_color')
                                    <div class="text-danger small font-semibold mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Plate Number -->
                            <div class="col-12">
                                <label for="plate_number" class="form-label text-muted small text-uppercase tracking-wider font-semibold mb-1">
                                    Nomor Plat Kendaraan <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="plate_number" id="plate_number" required value="{{ old('plate_number') }}"
                                       placeholder="cth: B 1234 ABC"
                                       class="form-control bg-dark border-custom text-light py-2 px-3 shadow-none uppercase">
                                @error('plate_number')
                                    <div class="text-danger small font-semibold mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Complaint -->
                            <div class="col-12">
                                <label for="complaint" class="form-label text-muted small text-uppercase tracking-wider font-semibold mb-1">
                                    Keluhan Kendaraan <span class="text-danger">*</span>
                                </label>
                                <textarea name="complaint" id="complaint" rows="4" required placeholder="Jelaskan masalah atau keluhan kendaraan Anda secara singkat..."
                                          class="form-control bg-dark border-custom text-light py-2 px-3 shadow-none">{{ old('complaint') }}</textarea>
                                @error('complaint')
                                    <div class="text-danger small font-semibold mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="col-12 d-flex justify-content-end gap-2 border-top border-custom pt-3 mt-3">
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-light border-custom px-4">
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-blue-custom px-4">
                                    Ambil Antrean
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>