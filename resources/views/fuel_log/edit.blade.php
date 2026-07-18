<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <form action="{{ route('fuel-log.update', $fuelLog) }}" method="post" enctype="multipart/form-data" class="form">
            @csrf
            @method('put')

            <div class="row g-3">

                <div class="col-md-6">
                    <label for="vehicle_id" class="form-label required">Kendaraan</label>
                    <select class="form-select select2-default @error('vehicle_id') is-invalid @enderror"
                        id="vehicle_id" name="vehicle_id" required>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" @selected(old('vehicle_id', $fuelLog->vehicle_id) == $vehicle->id)>
                                {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->license_plate }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="driver_id" class="form-label">Pengemudi <small class="text-muted">(opsional)</small></label>
                    <select class="form-select select2-default @error('driver_id') is-invalid @enderror"
                        id="driver_id" name="driver_id">
                        <option value="">-- Tidak Ada / Admin --</option>
                        @foreach ($drivers as $driver)
                            <option value="{{ $driver->id }}" @selected(old('driver_id', $fuelLog->driver_id) == $driver->id)>
                                {{ $driver->name }} (SIM {{ $driver->sim_type }})
                            </option>
                        @endforeach
                    </select>
                    @error('driver_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="log_date" class="form-label required">Tanggal & Waktu Pengisian</label>
                    <input class="form-control @error('log_date') is-invalid @enderror" type="datetime-local"
                        id="log_date" name="log_date" required
                        value="{{ old('log_date', $fuelLog->log_date->format('Y-m-d\TH:i')) }}">
                    @error('log_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="liters" class="form-label required">Jumlah Liter</label>
                    <div class="input-group">
                        <input class="form-control @error('liters') is-invalid @enderror" type="number"
                            id="liters" name="liters" required value="{{ old('liters', $fuelLog->liters) }}"
                            min="0.1" step="0.1">
                        <span class="input-group-text">L</span>
                    </div>
                    @error('liters')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="cost" class="form-label required">Total Biaya (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input class="form-control @error('cost') is-invalid @enderror" type="number"
                            id="cost" name="cost" required value="{{ old('cost', $fuelLog->cost) }}"
                            min="0" step="500">
                    </div>
                    @error('cost')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="odometer" class="form-label required">Odometer Saat Pengisian (km)</label>
                    <div class="input-group">
                        <input class="form-control @error('odometer') is-invalid @enderror" type="number"
                            id="odometer" name="odometer" required value="{{ old('odometer', $fuelLog->odometer) }}" min="0">
                        <span class="input-group-text">km</span>
                    </div>
                    @error('odometer')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="receipt_image" class="form-label">Ganti Foto Struk <small class="text-muted">(opsional)</small></label>
                    <input class="form-control @error('receipt_image') is-invalid @enderror" type="file"
                        id="receipt_image" name="receipt_image" accept="image/*">
                    @error('receipt_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($fuelLog->receipt_image_path)
                        <img src="{{ asset('storage/' . $fuelLog->receipt_image_path) }}" alt="Struk"
                            class="mt-2 rounded" style="max-height:120px;" id="receipt-preview">
                    @else
                        <img src="" alt="Preview" class="mt-2 rounded d-none" id="receipt-preview" style="max-height:120px;">
                    @endif
                </div>

            </div>

            <div class="text-end mt-3">
                <a href="{{ route('fuel-log.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>

        </form>

    </div>

    @push('scripts')
        <script>
            document.getElementById('receipt_image').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        const img = document.getElementById('receipt-preview');
                        img.src = e.target.result;
                        img.classList.remove('d-none');
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endpush

</x-app>
