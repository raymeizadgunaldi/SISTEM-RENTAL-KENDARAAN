<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <form action="{{ route('maintenance-record.store') }}" method="post" class="form">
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
                                — Status: {{ $vehicle->status }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="maintenance_type" class="form-label required">Jenis Perawatan</label>
                    <select class="form-select select2-default @error('maintenance_type') is-invalid @enderror"
                        id="maintenance_type" name="maintenance_type" required>
                        <option value="Routine" @selected(old('maintenance_type') == 'Routine')>Routine (Rutin)</option>
                        <option value="Repair" @selected(old('maintenance_type') == 'Repair')>Repair (Perbaikan)</option>
                    </select>
                    @error('maintenance_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="scheduled_date" class="form-label required">Tanggal Jadwal</label>
                    <input class="form-control @error('scheduled_date') is-invalid @enderror" type="datetime-local"
                        id="scheduled_date" name="scheduled_date" required value="{{ old('scheduled_date', now()->format('Y-m-d\TH:i')) }}">
                    @error('scheduled_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="workshop_name" class="form-label required">Nama Bengkel</label>
                    <input class="form-control @error('workshop_name') is-invalid @enderror" type="text"
                        id="workshop_name" name="workshop_name" required value="{{ old('workshop_name') }}"
                        placeholder="cth: Auto2000 Cilandak">
                    @error('workshop_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label required">Status Awal</label>
                    <select class="form-select select2-default @error('status') is-invalid @enderror"
                        id="status" name="status" required>
                        <option value="Scheduled" @selected(old('status') == 'Scheduled')>Scheduled (Direncanakan)</option>
                        <option value="InProgress" @selected(old('status') == 'InProgress')>InProgress (Sedang Pengerjaan)</option>
                        <option value="Completed" @selected(old('status') == 'Completed')>Completed (Selesai)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 completed-fields d-none">
                    <label for="completed_date" class="form-label required">Tanggal Selesai</label>
                    <input class="form-control @error('completed_date') is-invalid @enderror" type="datetime-local"
                        id="completed_date" name="completed_date" value="{{ old('completed_date') }}">
                    @error('completed_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 completed-fields d-none">
                    <label for="cost" class="form-label required">Total Biaya (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input class="form-control @error('cost') is-invalid @enderror" type="number"
                            id="cost" name="cost" value="{{ old('cost', 0) }}" min="0">
                    </div>
                    @error('cost')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="description" class="form-label required">Deskripsi Pengerjaan</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                        name="description" rows="3" required placeholder="Ganti oli, ganti kampas rem, dll.">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="text-end mt-3">
                <a href="{{ route('maintenance-record.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>

        </form>

    </div>

    @push('scripts')
        <script>
            function toggleCompletedFields() {
                const status = document.getElementById('status').value;
                const fields = document.querySelectorAll('.completed-fields');
                const compDateInput = document.getElementById('completed_date');
                const costInput = document.getElementById('cost');

                if (status === 'Completed') {
                    fields.forEach(el => el.classList.remove('d-none'));
                    compDateInput.required = true;
                    costInput.required = true;
                } else {
                    fields.forEach(el => el.classList.add('d-none'));
                    compDateInput.required = false;
                    costInput.required = false;
                }
            }

            document.getElementById('status').addEventListener('change', toggleCompletedFields);
            // Run on load
            toggleCompletedFields();
        </script>
    @endpush

</x-app>
