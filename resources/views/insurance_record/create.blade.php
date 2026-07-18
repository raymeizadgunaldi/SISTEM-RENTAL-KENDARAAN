<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <form action="{{ route('insurance-record.store') }}" method="post" class="form">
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
                    <label for="provider_name" class="form-label required">Provider Asuransi</label>
                    <input class="form-control @error('provider_name') is-invalid @enderror" type="text"
                        id="provider_name" name="provider_name" required value="{{ old('provider_name') }}"
                        placeholder="cth: Garda Oto, Allianz, AXA Mandiri">
                    @error('provider_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="policy_number" class="form-label required">Nomor Polis</label>
                    <input class="form-control @error('policy_number') is-invalid @enderror" type="text"
                        id="policy_number" name="policy_number" required value="{{ old('policy_number') }}"
                        placeholder="cth: GO-8891223-2025">
                    @error('policy_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="premium_cost" class="form-label required">Premi Tahunan (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input class="form-control @error('premium_cost') is-invalid @enderror" type="number"
                            id="premium_cost" name="premium_cost" required value="{{ old('premium_cost', 0) }}" min="0">
                        @error('premium_cost')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="start_date" class="form-label required">Tanggal Mulai Berlaku</label>
                    <input class="form-control @error('start_date') is-invalid @enderror" type="date"
                        id="start_date" name="start_date" required value="{{ old('start_date') }}">
                    @error('start_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="end_date" class="form-label required">Tanggal Berakhir (Kedaluwarsa)</label>
                    <input class="form-control @error('end_date') is-invalid @enderror" type="date"
                        id="end_date" name="end_date" required value="{{ old('end_date') }}">
                    @error('end_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label for="coverage_details" class="form-label required">Detail Cakupan Perlindungan</label>
                    <textarea class="form-control @error('coverage_details') is-invalid @enderror" id="coverage_details"
                        name="coverage_details" rows="3" required
                        placeholder="cth: All Risk - Kerusakan tabrakan, lecet, banjir, kehilangan.">{{ old('coverage_details') }}</textarea>
                    @error('coverage_details')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="text-end mt-3">
                <a href="{{ route('insurance-record.index') }}" class="btn btn-warning me-1">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Polis</button>
            </div>

        </form>

    </div>

</x-app>
