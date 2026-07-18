<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <form action="{{ route('vehicle.update', $vehicle) }}" method="post" enctype="multipart/form-data" class="form">
            @csrf
            @method('put')

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label for="photo" class="form-label">Foto Kendaraan</label>
                    <input class="form-control @error('photo') is-invalid @enderror" type="file" id="upload"
                        name="photo" accept="image/*">
                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <img src="{{ $vehicle->photo ? asset('storage/' . $vehicle->photo) : asset('niceadmin/img/noprofil.png') }}"
                        alt="Preview" class="w-100 rounded mt-2" id="preview">
                </div>

                <div class="col-md-9">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="category_id" class="form-label required">Kategori</label>
                            <select class="form-select select2-default @error('category_id') is-invalid @enderror"
                                id="category_id" name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $vehicle->category_id) == $category->id)>
                                        {{ $category->name }} - Rp {{ number_format($category->base_fare, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="brand" class="form-label required">Merek</label>
                            <input class="form-control @error('brand') is-invalid @enderror" type="text" id="brand"
                                name="brand" required value="{{ old('brand', $vehicle->brand) }}">
                            @error('brand')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="model" class="form-label required">Model</label>
                            <input class="form-control @error('model') is-invalid @enderror" type="text" id="model"
                                name="model" required value="{{ old('model', $vehicle->model) }}">
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="license_plate" class="form-label required">Nomor Polisi</label>
                            <input class="form-control @error('license_plate') is-invalid @enderror" type="text"
                                id="license_plate" name="license_plate" required
                                value="{{ old('license_plate', $vehicle->license_plate) }}"
                                style="text-transform:uppercase;">
                            @error('license_plate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-2">
                            <label for="year" class="form-label required">Tahun</label>
                            <input class="form-control @error('year') is-invalid @enderror" type="number" id="year"
                                name="year" required value="{{ old('year', $vehicle->year) }}" min="1990" max="{{ date('Y') + 1 }}">
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="color" class="form-label required">Warna</label>
                            <input class="form-control @error('color') is-invalid @enderror" type="text" id="color"
                                name="color" required value="{{ old('color', $vehicle->color) }}">
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="fuel_type" class="form-label required">Bahan Bakar</label>
                            <select class="form-select select2-default @error('fuel_type') is-invalid @enderror"
                                id="fuel_type" name="fuel_type" required>
                                <option value="Gasoline" @selected(old('fuel_type', $vehicle->fuel_type) == 'Gasoline')>Bensin (Gasoline)</option>
                                <option value="Diesel" @selected(old('fuel_type', $vehicle->fuel_type) == 'Diesel')>Diesel</option>
                                <option value="Electric" @selected(old('fuel_type', $vehicle->fuel_type) == 'Electric')>Elektrik</option>
                            </select>
                            @error('fuel_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label required">Status</label>
                            <select class="form-select select2-default @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                                <option value="Available" @selected(old('status', $vehicle->status) == 'Available')>Tersedia (Available)</option>
                                <option value="Rented" @selected(old('status', $vehicle->status) == 'Rented')>Disewa (Rented)</option>
                                <option value="Maintenance" @selected(old('status', $vehicle->status) == 'Maintenance')>Perawatan (Maintenance)</option>
                                <option value="OutOfService" @selected(old('status', $vehicle->status) == 'OutOfService')>Tidak Beroperasi (Out of Service)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="current_mileage" class="form-label required">Odometer Saat Ini (km)</label>
                            <input class="form-control @error('current_mileage') is-invalid @enderror" type="number"
                                id="current_mileage" name="current_mileage" required
                                value="{{ old('current_mileage', $vehicle->current_mileage) }}" min="0">
                            @error('current_mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="last_service_mileage" class="form-label">Odometer Servis Terakhir (km)</label>
                            <input class="form-control @error('last_service_mileage') is-invalid @enderror" type="number"
                                id="last_service_mileage" name="last_service_mileage"
                                value="{{ old('last_service_mileage', $vehicle->last_service_mileage) }}" min="0">
                            @error('last_service_mileage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('vehicle.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>

    @push('scripts')
        <script>
            document.getElementById('upload').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('preview').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    @endpush

</x-app>
