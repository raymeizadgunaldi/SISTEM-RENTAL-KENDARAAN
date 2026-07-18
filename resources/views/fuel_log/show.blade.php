<div class="row g-4">

    @if ($fuelLog->receipt_image_path)
        <div class="col-md-4 text-center">
            <p class="text-muted mb-2"><i class='bx bx-receipt me-1'></i>Foto Struk</p>
            <a href="{{ asset('storage/' . $fuelLog->receipt_image_path) }}" target="_blank">
                <img src="{{ asset('storage/' . $fuelLog->receipt_image_path) }}" alt="Struk BBM"
                    class="img-fluid rounded border" style="max-height:200px; object-fit:cover;">
            </a>
        </div>
        <div class="col-md-8">
    @else
        <div class="col-md-12">
    @endif

        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-car me-2'></i>Kendaraan</div>
                    <div class="col-7 fw-semibold">
                        {{ $fuelLog->vehicle->brand }} {{ $fuelLog->vehicle->model }}
                        <span class="badge bg-dark ms-1">{{ $fuelLog->vehicle->license_plate }}</span>
                    </div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-id-card me-2'></i>Pengemudi</div>
                    <div class="col-7">{{ $fuelLog->driver->name ?? '-' }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-calendar me-2'></i>Tanggal Pengisian</div>
                    <div class="col-7">{{ $fuelLog->log_date->format('d M Y, H:i') }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-gas-pump me-2'></i>Jumlah</div>
                    <div class="col-7 fw-semibold">{{ number_format($fuelLog->liters, 1) }} Liter</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-money me-2'></i>Total Biaya</div>
                    <div class="col-7 fw-bold text-success">Rp {{ number_format($fuelLog->cost, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-tag me-2'></i>Harga / Liter</div>
                    <div class="col-7">Rp {{ number_format($fuelLog->cost_per_liter, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="list-group-item px-0 border-0">
                <div class="row">
                    <div class="col-5 text-muted"><i class='bx bx-tachometer me-2'></i>Odometer</div>
                    <div class="col-7">{{ number_format($fuelLog->odometer, 0, ',', '.') }} km</div>
                </div>
            </div>

            {{-- Fuel Efficiency Analysis --}}
            @if ($kmTraveled !== null)
                <div class="list-group-item px-0 border-0">
                    <div class="row">
                        <div class="col-5 text-muted"><i class='bx bx-trending-up me-2'></i>Jarak Tempuh</div>
                        <div class="col-7"><span class="badge bg-secondary">{{ number_format($kmTraveled, 0, ',', '.') }} km</span></div>
                    </div>
                </div>
                <div class="list-group-item px-0 border-0">
                    <div class="row">
                        <div class="col-5 text-muted"><i class='bx bx-bar-chart me-2'></i>Efisiensi BBM</div>
                        <div class="col-7">
                            @if ($efficiency)
                                <span class="badge {{ $efficiency >= 10 ? 'bg-success' : ($efficiency >= 7 ? 'bg-warning text-dark' : 'bg-danger') }} fs-6">
                                    {{ $efficiency }} km/L
                                </span>
                                <small class="text-muted d-block">{{ $efficiency >= 10 ? 'Efisien' : ($efficiency >= 7 ? 'Normal' : 'Boros') }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
