<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <form action="{{ route('damage-report.store') }}" method="post" enctype="multipart/form-data" class="form">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label for="vehicle_id" class="form-label required">Kendaraan</label>
                    <select class="form-select select2-default @error('vehicle_id') is-invalid @enderror"
                        id="vehicle_id" name="vehicle_id" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" @selected(old('vehicle_id') == $vehicle->id)>
                                {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->license_plate }})
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="rental_id" class="form-label">Sewa Terkait <small class="text-muted">(opsional)</small></label>
                    <select class="form-select select2-default @error('rental_id') is-invalid @enderror"
                        id="rental_id" name="rental_id">
                        <option value="">-- Tidak Ada / Kerusakan Umum --</option>
                        @foreach ($rentals as $rental)
                            <option value="{{ $rental->id }}" @selected(old('rental_id') == $rental->id)>
                                Sewa #{{ $rental->id }} — {{ $rental->driver->name ?? '-' }} ({{ $rental->vehicle->brand ?? '' }} {{ $rental->vehicle->license_plate ?? '' }})
                            </option>
                        @endforeach
                    </select>
                    @error('rental_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="severity" class="form-label required">Tingkat Keparahan</label>
                    <select class="form-select select2-default @error('severity') is-invalid @enderror"
                        id="severity" name="severity" required>
                        <option value="Low" @selected(old('severity') == 'Low')>Low (Rendah - Baret halus, dll)</option>
                        <option value="Medium" @selected(old('severity') == 'Medium')>Medium (Sedang - Penyok pintu, dll)</option>
                        <option value="High" @selected(old('severity') == 'High')>High (Berat - Mesin rusak, kecelakaan berat, dll)</option>
                    </select>
                    @error('severity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="photos" class="form-label">Lampirkan Foto Kerusakan <small class="text-muted">(bisa pilih lebih dari satu)</small></label>
                    <input class="form-control @error('photos') is-invalid @enderror" type="file"
                        id="photos" name="photos[]" accept="image/*" multiple>
                    @error('photos')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div id="photos-preview-container" class="mt-2 d-flex flex-wrap gap-2"></div>
                </div>

                <div class="col-md-12">
                    <label for="description" class="form-label required">Deskripsi Kerusakan</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                        name="description" rows="4" required placeholder="Jelaskan bagian mana saja yang rusak dan kronologi singkatnya.">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="text-end mt-3">
                <a href="{{ route('damage-report.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Laporan</button>
            </div>

        </form>

    </div>

    @push('scripts')
        <script>
            document.getElementById('photos').addEventListener('change', function(e) {
                const container = document.getElementById('photos-preview-container');
                container.innerHTML = '';
                Array.from(e.target.files).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'rounded border border-secondary';
                        img.style.height = '100px';
                        img.style.width = '100px';
                        img.style.objectFit = 'cover';
                        container.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                });
            });
        </script>
    @endpush

</x-app>
