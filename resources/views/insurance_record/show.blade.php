<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    @php
        $daysLeft = now()->diffInDays($record->end_date, false);
        $nearExpiry = $record->status === 'Active' && $daysLeft <= 30 && $daysLeft >= 0;
        $expired = $record->status === 'Expired' || $daysLeft < 0;
    @endphp

    @if ($nearExpiry)
        <div class="alert alert-warning">
            <i class='bx bx-error me-2'></i>
            Polis ini akan berakhir dalam <strong>{{ $daysLeft }} hari</strong> ({{ $record->end_date->format('d M Y') }}).
            Segera perpanjang atau tambahkan polis baru!
        </div>
    @endif

    @if ($expired)
        <div class="alert alert-danger">
            <i class='bx bx-x-circle me-2'></i>
            Polis ini telah <strong>kedaluwarsa</strong> sejak {{ $record->end_date->format('d M Y') }}. Kendaraan tidak memiliki perlindungan aktif.
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Detail Polis Asuransi</h5>
            <span class="badge bg-{{ $record->status === 'Active' ? 'success' : 'danger' }} fs-6">{{ $record->status }}</span>
        </div>
        <div class="card-body">

            <div class="list-group list-group-flush">
                <div class="list-group-item px-0">
                    <div class="row">
                        <div class="col-4 text-muted">Kendaraan</div>
                        <div class="col-8 fw-semibold">
                            {{ $record->vehicle->brand }} {{ $record->vehicle->model }}
                            <span class="badge bg-dark ms-1">{{ $record->vehicle->license_plate }}</span>
                        </div>
                    </div>
                </div>
                <div class="list-group-item px-0">
                    <div class="row">
                        <div class="col-4 text-muted">Provider</div>
                        <div class="col-8">{{ $record->provider_name }}</div>
                    </div>
                </div>
                <div class="list-group-item px-0">
                    <div class="row">
                        <div class="col-4 text-muted">Nomor Polis</div>
                        <div class="col-8"><code class="fs-6">{{ $record->policy_number }}</code></div>
                    </div>
                </div>
                <div class="list-group-item px-0">
                    <div class="row">
                        <div class="col-4 text-muted">Masa Berlaku</div>
                        <div class="col-8">
                            {{ $record->start_date->format('d M Y') }}
                            <i class='bx bx-right-arrow-alt mx-1'></i>
                            <span class="{{ $expired ? 'text-danger fw-bold' : ($nearExpiry ? 'text-warning fw-bold' : '') }}">
                                {{ $record->end_date->format('d M Y') }}
                            </span>
                            @if ($nearExpiry)
                                <span class="badge bg-warning text-dark ms-2">{{ $daysLeft }} hari lagi</span>
                            @elseif ($expired)
                                <span class="badge bg-danger ms-2">Kedaluwarsa</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="list-group-item px-0">
                    <div class="row">
                        <div class="col-4 text-muted">Premi Tahunan</div>
                        <div class="col-8 fw-bold text-success fs-5">Rp {{ number_format($record->premium_cost, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="list-group-item px-0">
                    <div class="row">
                        <div class="col-4 text-muted">Detail Cakupan</div>
                        <div class="col-8" style="white-space: pre-line;">{{ $record->coverage_details }}</div>
                    </div>
                </div>
            </div>

        </div>
        <div class="card-footer d-flex gap-2 justify-content-end">
            <a href="{{ route('insurance-record.index') }}" class="btn btn-outline-secondary">
                <i class='bx bx-arrow-back me-1'></i>Kembali
            </a>
            <a href="{{ route('insurance-record.edit', $record) }}" class="btn btn-warning">
                <i class='bx bx-edit-alt me-1'></i>Edit Polis
            </a>
        </div>
    </div>

</x-app>
