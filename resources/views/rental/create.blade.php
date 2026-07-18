<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <form action="{{ route('rental.store') }}" method="post" class="form">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label for="driver_id" class="form-label required">Driver (Penyewa)</label>
                    <select class="form-select select2-default @error('driver_id') is-invalid @enderror"
                        id="driver_id" name="driver_id" required>
                        <option value="">-- Pilih Driver Penyewa --</option>
                        @foreach ($drivers as $driver)
                            <option value="{{ $driver->id }}" @selected(old('driver_id') == $driver->id)>
                                {{ $driver->name }} (NIK: {{ $driver->nik ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('driver_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="vehicle_id" class="form-label required">Kendaraan <small class="text-muted">(hanya yang tersedia)</small></label>
                    <select class="form-select select2-default @error('vehicle_id') is-invalid @enderror"
                        id="vehicle_id" name="vehicle_id" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}"
                                data-fare="{{ $vehicle->category->base_fare }}"
                                @selected(old('vehicle_id') == $vehicle->id)>
                                {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->license_plate }})
                                — Rp {{ number_format($vehicle->category->base_fare, 0, ',', '.') }}/hari
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="start_date" class="form-label required">Tanggal Mulai Sewa</label>
                    <input class="form-control @error('start_date') is-invalid @enderror" type="date"
                        id="start_date" name="start_date" required value="{{ old('start_date', date('Y-m-d')) }}"
                        min="{{ date('Y-m-d') }}">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="end_date" class="form-label required">Tanggal Selesai Sewa</label>
                    <input class="form-control @error('end_date') is-invalid @enderror" type="date"
                        id="end_date" name="end_date" required value="{{ old('end_date') }}"
                        min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Auto-calculated summary --}}
                <div class="col-12">
                    <div class="alert alert-info d-none" id="price-summary">
                        <div class="row text-center">
                            <div class="col">
                                <div class="fs-6 text-muted">Durasi</div>
                                <div class="fs-4 fw-bold" id="summary-days">-</div>
                            </div>
                            <div class="col">
                                <div class="fs-6 text-muted">Tarif / Hari</div>
                                <div class="fs-4 fw-bold" id="summary-rate">-</div>
                            </div>
                            <div class="col">
                                <div class="fs-6 text-muted">Estimasi Total</div>
                                <div class="fs-4 fw-bold text-success" id="summary-total">-</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="text-end mt-3">
                <a href="{{ route('rental.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Buat Pemesanan</button>
            </div>

        </form>

    </div>

    @push('scripts')
        <script>
            const vehicleSelect = document.getElementById('vehicle_id');
            const startInput = document.getElementById('start_date');
            const endInput = document.getElementById('end_date');
            const summary = document.getElementById('price-summary');

            function formatRupiah(n) {
                return 'Rp ' + n.toLocaleString('id-ID');
            }

            function recalculate() {
                const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
                const fare = parseInt(selectedOption?.dataset?.fare || 0);
                const start = new Date(startInput.value);
                const end = new Date(endInput.value);

                if (!fare || !startInput.value || !endInput.value || end <= start) {
                    summary.classList.add('d-none');
                    return;
                }

                const diffMs = end - start;
                const days = Math.max(1, Math.round(diffMs / (1000 * 60 * 60 * 24)));
                const total = days * fare;

                document.getElementById('summary-days').textContent = days + ' hari';
                document.getElementById('summary-rate').textContent = formatRupiah(fare);
                document.getElementById('summary-total').textContent = formatRupiah(total);
                summary.classList.remove('d-none');

                // Ensure end_date min stays after start_date
                endInput.min = startInput.value;
            }

            vehicleSelect.addEventListener('change', recalculate);
            startInput.addEventListener('change', recalculate);
            endInput.addEventListener('change', recalculate);
        </script>
    @endpush

</x-app>
