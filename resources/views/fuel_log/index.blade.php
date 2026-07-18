<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="mb-3">
            <a class="btn btn-primary" href="{{ route('fuel-log.create') }}" role="button">
                <i class='bx bx-plus me-1'></i>Catat Pengisian BBM
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Kendaraan</th>
                        <th>Pengemudi</th>
                        <th>Liter</th>
                        <th>Total Biaya</th>
                        <th>Harga/Liter</th>
                        <th>Odometer</th>
                        <th>Struk</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($fuelLogs as $log)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $log->log_date->format('d M Y, H:i') }}</td>
                            <td>
                                <strong>{{ $log->vehicle->brand }} {{ $log->vehicle->model }}</strong>
                                <small class="text-muted d-block">{{ $log->vehicle->license_plate }}</small>
                            </td>
                            <td>{{ $log->driver->name ?? '<span class="text-muted">-</span>' }}</td>
                            <td><span class="badge bg-info text-dark">{{ number_format($log->liters, 1) }} L</span></td>
                            <td class="fw-semibold text-success">Rp {{ number_format($log->cost, 0, ',', '.') }}</td>
                            <td class="text-muted small">Rp {{ number_format($log->cost_per_liter, 0, ',', '.') }}/L</td>
                            <td>{{ number_format($log->odometer, 0, ',', '.') }} km</td>
                            <td>
                                @if ($log->receipt_image_path)
                                    <a href="{{ asset('storage/' . $log->receipt_image_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class='bx bx-image'></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-info btn-sm btn-detail"
                                    data-route="{{ route('fuel-log.show', $log) }}">
                                    <i class='bx bx-show'></i>
                                </button>
                                <a href="{{ route('fuel-log.edit', $log) }}" class="btn btn-warning btn-sm">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-route="{{ route('fuel-log.destroy', $log) }}">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    @push('modals')
        <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Detail Log BBM</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modal-detail">...</div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            $('#data-table').on('click', '.btn-delete', function() {
                $('#form-delete').attr('action', $(this).data('route'))
            })

            $('#data-table').on('click', '.btn-detail', function() {
                Swal.fire({ title: 'Memuat...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                $('#modal-detail').load($(this).data('route'), function(r, status) {
                    if (status == 'success') {
                        setTimeout(() => { Swal.close(); $('#detailModal').modal('show'); }, 400);
                    } else {
                        Swal.fire({ title: 'Error', text: 'Gagal memuat data', icon: 'error' });
                    }
                });
            })
        </script>
    @endpush

</x-app>
