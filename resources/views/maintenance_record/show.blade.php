<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    @php
        $badgeMap = ['Scheduled' => 'info', 'InProgress' => 'warning text-dark', 'Completed' => 'success'];
        $badge = $badgeMap[$record->status] ?? 'secondary';
    @endphp

    <div class="row g-4">

        {{-- Detail Card --}}
        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Detail Pengerjaan Perawatan</h5>
                    <span class="badge bg-{{ $badge }} fs-6">{{ $record->status }}</span>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Kendaraan</div>
                                <div class="col-8">
                                    <strong>{{ $record->vehicle->brand }} {{ $record->vehicle->model }}</strong>
                                    <span class="badge bg-dark ms-1">{{ $record->vehicle->license_plate }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Jenis Perawatan</div>
                                <div class="col-8 fw-semibold">{{ $record->maintenance_type }}</div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Bengkel</div>
                                <div class="col-8">{{ $record->workshop_name }}</div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Tanggal Jadwal</div>
                                <div class="col-8">{{ $record->scheduled_date->format('d M Y, H:i') }}</div>
                            </div>
                        </div>

                        @if ($record->completed_date)
                            <div class="list-group-item px-0">
                                <div class="row">
                                    <div class="col-4 text-muted">Tanggal Selesai</div>
                                    <div class="col-8 text-success fw-semibold">
                                        {{ $record->completed_date->format('d M Y, H:i') }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Odometer Terakhir Servis</div>
                                <div class="col-8">{{ number_format($record->vehicle->last_service_mileage, 0, ',', '.') }} km</div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Deskripsi Pengerjaan</div>
                                <div class="col-8 text-break" style="white-space: pre-line;">{{ $record->description }}</div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Total Biaya</div>
                                <div class="col-8 fw-bold text-success fs-5">
                                    Rp {{ number_format($record->cost, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- Action Card --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class='bx bx-cog me-2'></i>Tindakan</h5>
                </div>
                <div class="card-body d-grid gap-2">

                    @if ($record->status == 'Scheduled')
                        <form action="{{ route('maintenance-record.start', $record) }}" method="post">
                            @csrf @method('patch')
                            <button type="submit" class="btn btn-warning text-dark w-100">
                                <i class='bx bx-play me-1'></i>Mulai Pengerjaan
                            </button>
                        </form>
                    @endif

                    @if ($record->status == 'InProgress')
                        <form action="{{ route('maintenance-record.complete', $record) }}" method="post" class="needs-validation" novalidate>
                            @csrf @method('patch')
                            <div class="mb-3">
                                <label for="cost" class="form-label fw-semibold">Biaya Akhir Perawatan (Rp)</label>
                                <input type="number" class="form-control" name="cost" id="cost" required min="0" placeholder="Masukkan total biaya">
                            </div>
                            <div class="mb-3">
                                <label for="completed_date" class="form-label fw-semibold">Tanggal Selesai</label>
                                <input type="datetime-local" class="form-control" name="completed_date" id="completed_date" required value="{{ now()->format('Y-m-d\TH:i') }}">
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class='bx bx-check-double me-1'></i>Selesaikan Perawatan
                            </button>
                        </form>
                    @endif

                    @if ($record->status == 'Completed')
                        <div class="alert alert-success mb-0">
                            <i class='bx bx-check-circle me-2'></i>
                            Perawatan telah selesai. Odometer terakhir servis pada unit mobil telah diperbarui.
                        </div>
                    @endif

                    <a href="{{ route('maintenance-record.edit', $record) }}" class="btn btn-outline-primary mt-2">
                        <i class='bx bx-edit-alt me-1'></i>Edit Data
                    </a>

                    <a href="{{ route('maintenance-record.index', ['status' => $record->status]) }}" class="btn btn-outline-secondary">
                        <i class='bx bx-arrow-back me-1'></i>Kembali
                    </a>

                </div>
            </div>
        </div>

    </div>

</x-app>
