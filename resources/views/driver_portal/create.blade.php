<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container-fluid py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-calendar-plus me-2 text-primary"></i>Form Pemesanan Kendaraan
                        </h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('driver.store-order') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold required">Kendaraan</label>
                                <select name="vehicle_id" id="vehicle_id"
                                    class="form-select @error('vehicle_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kendaraan --</option>
                                    @foreach ($vehicles as $v)
                                        <option value="{{ $v->id }}"
                                            data-fare="{{ $v->category->base_fare ?? 0 }}"
                                            @selected(old('vehicle_id', $selectedVehicle?->id) == $v->id)>
                                            {{ $v->brand }} {{ $v->model }} ({{ $v->license_plate }})
                                            &mdash; Rp {{ number_format($v->category->base_fare ?? 0, 0, ',', '.') }}/hari
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold required">Tanggal Mulai</label>
                                    <input type="date" name="start_date" id="start_date"
                                        class="form-control @error('start_date') is-invalid @enderror"
                                        min="{{ date('Y-m-d') }}"
                                        value="{{ old('start_date') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold required">Tanggal Selesai</label>
                                    <input type="date" name="end_date" id="end_date"
                                        class="form-control @error('end_date') is-invalid @enderror"
                                        min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                        value="{{ old('end_date') }}" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div id="price-preview" class="alert alert-info d-none mb-4">
                                <i class="bi bi-calculator me-2"></i>
                                Estimasi: <strong><span id="total-days">0</span> hari</strong>
                                &times; Rp <span id="fare-per-day">0</span>
                                = <strong class="text-success">Rp <span id="total-price">0</span></strong>
                            </div>

                            <div class="alert alert-warning small mb-4">
                                <i class="bi bi-info-circle me-1"></i>
                                Pesanan akan berstatus <strong>Pending</strong> hingga disetujui oleh Admin.
                            </div>

                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('driver.vehicles') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send me-1"></i> Kirim Pesanan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const vehicleSelect = document.getElementById('vehicle_id');
        const startDate     = document.getElementById('start_date');
        const endDate       = document.getElementById('end_date');
        const pricePreview  = document.getElementById('price-preview');
        const totalDaysEl   = document.getElementById('total-days');
        const fareEl        = document.getElementById('fare-per-day');
        const totalPriceEl  = document.getElementById('total-price');

        function updatePreview() {
            const opt  = vehicleSelect.options[vehicleSelect.selectedIndex];
            const fare = parseInt(opt?.dataset?.fare || 0);
            const s    = new Date(startDate.value);
            const e    = new Date(endDate.value);

            if (fare && startDate.value && endDate.value && e > s) {
                const days  = Math.max(1, Math.round((e - s) / (1000 * 60 * 60 * 24)));
                const total = days * fare;
                totalDaysEl.textContent  = days;
                fareEl.textContent       = fare.toLocaleString('id-ID');
                totalPriceEl.textContent = total.toLocaleString('id-ID');
                pricePreview.classList.remove('d-none');
            } else {
                pricePreview.classList.add('d-none');
            }
        }

        vehicleSelect.addEventListener('change', updatePreview);
        startDate.addEventListener('change', updatePreview);
        endDate.addEventListener('change', updatePreview);
        updatePreview();
    </script>
    @endpush

</x-app>
