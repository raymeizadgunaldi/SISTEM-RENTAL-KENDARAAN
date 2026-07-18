<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="mb-3">
            <a class="btn btn-primary" href="{{ route('vehicle.create') }}" role="button">Tambah</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Kendaraan</th>
                        <th scope="col">No. Polisi</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Odometer</th>
                        <th scope="col">BBM</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vehicles as $vehicle)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ $vehicle->photo ? asset('storage/' . $vehicle->photo) : asset('niceadmin/img/noprofil.png') }}"
                                    alt="Foto" style="width:50px; height:50px; object-fit:cover;" class="rounded">
                            </td>
                            <td>
                                <strong>{{ $vehicle->brand }} {{ $vehicle->model }}</strong>
                                <small class="text-muted d-block">{{ $vehicle->year }} &bull; {{ $vehicle->color }}</small>
                            </td>
                            <td><span class="badge bg-dark">{{ $vehicle->license_plate }}</span></td>
                            <td>{{ $vehicle->category->name ?? '-' }}</td>
                            <td>{{ number_format($vehicle->current_mileage, 0, ',', '.') }} km</td>
                            <td>
                                @if ($vehicle->fuel_type == 'Gasoline')
                                    <span class="badge bg-warning text-dark">Bensin</span>
                                @elseif ($vehicle->fuel_type == 'Diesel')
                                    <span class="badge bg-secondary">Diesel</span>
                                @else
                                    <span class="badge bg-success">Elektrik</span>
                                @endif
                            </td>
                            <td>
                                @if ($vehicle->status == 'Available')
                                    <span class="badge bg-success">Tersedia</span>
                                @elseif ($vehicle->status == 'Rented')
                                    <span class="badge bg-primary">Disewa</span>
                                @elseif ($vehicle->status == 'Maintenance')
                                    <span class="badge bg-warning text-dark">Perawatan</span>
                                @else
                                    <span class="badge bg-danger">Tidak Beroperasi</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-info btn-sm btn-detail"
                                    data-route="{{ route('vehicle.show', $vehicle) }}">
                                    <i class='bx bx-show'></i>
                                </button>
                                <a href="{{ route('vehicle.edit', $vehicle) }}" class="btn btn-warning btn-sm">
                                    <i class='bx bx-edit-alt'></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal" data-route="{{ route('vehicle.destroy', $vehicle) }}">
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
        <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Kendaraan</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modal-detail">
                        ...
                    </div>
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
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $('#modal-detail').load($(this).data('route'), function(response, status, xhr) {
                    if (status == "success") {
                        setTimeout(() => {
                            Swal.close();
                            $('#detailModal').modal('show');
                        }, 500);
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: "Gagal memuat data",
                            icon: "error"
                        });
                    }
                });
            })
        </script>
    @endpush

</x-app>
