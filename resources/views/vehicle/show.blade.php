<div class="row g-3">
    <div class="col-md-4 text-center">
        <img src="{{ $vehicle->photo ? asset('storage/' . $vehicle->photo) : asset('niceadmin/img/noprofil.png') }}"
            alt="Foto Kendaraan" class="img-fluid rounded border border-3 border-primary" style="max-height:200px; object-fit:cover;">
        <div class="mt-2">
            @if ($vehicle->status == 'Available')
                <span class="badge bg-success fs-6">Tersedia</span>
            @elseif ($vehicle->status == 'Rented')
                <span class="badge bg-primary fs-6">Disewa</span>
            @elseif ($vehicle->status == 'Maintenance')
                <span class="badge bg-warning text-dark fs-6">Perawatan</span>
            @else
                <span class="badge bg-danger fs-6">Tidak Beroperasi</span>
            @endif
        </div>
    </div>
    <div class="col-md-8">
        <h5 class="fw-bold">{{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->year }})</h5>
        <span class="badge bg-dark mb-3">{{ $vehicle->license_plate }}</span>
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-category me-2'></i>Kategori</div>
                    <div class="col-7 fw-semibold">{{ $vehicle->category->name ?? '-' }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-palette me-2'></i>Warna</div>
                    <div class="col-7">{{ $vehicle->color }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-gas-pump me-2'></i>Bahan Bakar</div>
                    <div class="col-7">{{ $vehicle->fuel_type }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-tachometer me-2'></i>Odometer Saat Ini</div>
                    <div class="col-7 fw-semibold">{{ number_format($vehicle->current_mileage, 0, ',', '.') }} km</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-wrench me-2'></i>Odometer Servis Terakhir</div>
                    <div class="col-7">{{ number_format($vehicle->last_service_mileage, 0, ',', '.') }} km</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-money me-2'></i>Tarif Dasar / Hari</div>
                    <div class="col-7 text-success fw-semibold">
                        Rp {{ number_format($vehicle->category->base_fare ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
