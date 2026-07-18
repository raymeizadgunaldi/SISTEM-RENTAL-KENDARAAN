<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="mb-3">
            <a class="btn btn-primary" href="{{ route('driver.create') }}" role="button">Tambah</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>No. Telepon</th>
                        <th>No. SIM</th>
                        <th>Jenis SIM</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($drivers as $driver)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $driver->name }}</strong>
                                <small class="text-muted d-block">{{ $driver->user->email ?? '-' }}</small>
                            </td>
                            <td>{{ $driver->phone }}</td>
                            <td><code>{{ $driver->sim_number }}</code></td>
                            <td>
                                <span class="badge bg-secondary">SIM {{ $driver->sim_type }}</span>
                            </td>
                            <td>
                                @if ($driver->status == 'Available')
                                    <span class="badge bg-success">Tersedia</span>
                                @elseif ($driver->status == 'OnTrip')
                                    <span class="badge bg-primary">Sedang Bertugas</span>
                                @else
                                    <span class="badge bg-danger">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-info btn-sm btn-detail"
                                    data-route="{{ route('driver.show', $driver) }}">
                                    <i class='bx bx-show'></i>
                                </button>
                                <a href="{{ route('driver.edit', $driver) }}" class="btn btn-warning btn-sm">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal" data-route="{{ route('driver.destroy', $driver) }}">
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
                        <h1 class="modal-title fs-5">Detail Pengemudi</h1>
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
                Swal.fire({
                    title: 'Memuat...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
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
