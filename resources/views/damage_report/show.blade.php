<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    @php
        $severityColors = ['Low' => 'success', 'Medium' => 'warning text-dark', 'High' => 'danger'];
        $statusColors = ['Reported' => 'primary', 'Investigating' => 'warning text-dark', 'Repaired' => 'success', 'Ignored' => 'secondary'];
    @endphp

    <div class="row g-4">

        {{-- Detail Card --}}
        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Laporan Kerusakan #{{ $report->id }}</h5>
                    <div>
                        <span class="badge bg-{{ $severityColors[$report->severity] ?? 'secondary' }} me-1">Keparahan: {{ $report->severity }}</span>
                        <span class="badge bg-{{ $statusColors[$report->status] ?? 'secondary' }}">Status: {{ $report->status }}</span>
                    </div>
                </div>
                <div class="card-body">

                    {{-- Carousel Gallery --}}
                    @if (is_array($report->photos) && count($report->photos) > 0)
                        <div id="damagePhotosCarousel" class="carousel slide bg-dark rounded overflow-hidden mb-4" data-bs-ride="carousel" style="max-height: 350px;">
                            <div class="carousel-inner">
                                @foreach ($report->photos as $index => $photo)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/' . $photo) }}" class="d-block mx-auto" alt="Foto Kerusakan" style="height: 350px; object-fit: contain;">
                                    </div>
                                @endforeach
                            </div>
                            @if (count($report->photos) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#damagePhotosCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#damagePhotosCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-light text-center py-4 border mb-4">
                            <i class='bx bx-image-alt fs-2 text-muted d-block mb-1'></i>
                            Tidak ada dokumentasi foto kerusakan.
                        </div>
                    @endif

                    <div class="list-group list-group-flush">
                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Kendaraan</div>
                                <div class="col-8 fw-semibold">
                                    {{ $report->vehicle->brand }} {{ $report->vehicle->model }}
                                    <span class="badge bg-dark ms-1">{{ $report->vehicle->license_plate }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Pelapor</div>
                                <div class="col-8">
                                    {{ $report->reporter->name }}
                                    <span class="badge bg-secondary ms-1">{{ $report->reporter->role }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Tanggal Lapor</div>
                                <div class="col-8">{{ $report->report_date->format('d M Y, H:i') }}</div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Sewa Terkait</div>
                                <div class="col-8">
                                    @if ($report->rental)
                                        <a href="{{ route('rental.show', $report->rental) }}" class="fw-semibold">
                                            Detail Sewa #{{ $report->rental->id }}
                                        </a>
                                    @else
                                        <span class="text-muted">Luar Sewa / Umum</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0">
                            <div class="row">
                                <div class="col-4 text-muted">Deskripsi Kerusakan</div>
                                <div class="col-8 text-break" style="white-space: pre-line;">{{ $report->description }}</div>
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
                    <h5 class="card-title mb-0"><i class='bx bx-cog me-2'></i>Tindakan Admin</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('damage-report.status', $report) }}" method="post" class="d-grid gap-2">
                        @csrf @method('patch')
                        <label for="status" class="form-label fw-semibold">Ubah Status Penanganan</label>
                        <select class="form-select mb-3" name="status" id="status" required>
                            <option value="Reported" @selected($report->status === 'Reported')>Reported (Dilaporkan)</option>
                            <option value="Investigating" @selected($report->status === 'Investigating')>Investigating (Diperiksa)</option>
                            <option value="Repaired" @selected($report->status === 'Repaired')>Repaired (Diperbaiki)</option>
                            <option value="Ignored" @selected($report->status === 'Ignored')>Ignored (Dibiarkan)</option>
                        </select>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class='bx bx-save me-1'></i>Update Status
                        </button>
                    </form>

                    <hr>

                    <div class="d-grid gap-2">
                        <a href="{{ route('damage-report.index') }}" class="btn btn-outline-secondary">
                            <i class='bx bx-arrow-back me-1'></i>Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-app>
