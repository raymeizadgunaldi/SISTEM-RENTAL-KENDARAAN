<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="mb-3">
            <a class="btn btn-primary" href="{{ route('damage-report.create') }}" role="button">
                <i class='bx bx-plus me-1'></i>Laporkan Kerusakan
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Kendaraan</th>
                        <th>Pelapor</th>
                        <th>Tingkat Keparahan</th>
                        <th>Status</th>
                        <th>Deskripsi</th>
                        <th>Sewa Terkait</th>
                        <th>Foto</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $report->report_date->format('d M Y, H:i') }}</td>
                            <td>
                                <strong>{{ $report->vehicle->brand }} {{ $report->vehicle->model }}</strong>
                                <small class="text-muted d-block">{{ $report->vehicle->license_plate }}</small>
                            </td>
                            <td>
                                {{ $report->reporter->name }}
                                <small class="text-muted d-block">({{ $report->reporter->role }})</small>
                            </td>
                            <td>
                                @php
                                    $severityColors = ['Low' => 'success', 'Medium' => 'warning text-dark', 'High' => 'danger'];
                                @endphp
                                <span class="badge bg-{{ $severityColors[$report->severity] ?? 'secondary' }}">
                                    {{ $report->severity }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $statusColors = ['Reported' => 'primary', 'Investigating' => 'warning text-dark', 'Repaired' => 'success', 'Ignored' => 'secondary'];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$report->status] ?? 'secondary' }}">
                                    {{ $report->status }}
                                </span>
                            </td>
                            <td>{{ Str::limit($report->description, 40) }}</td>
                            <td>
                                @if ($report->rental)
                                    <a href="{{ route('rental.show', $report->rental) }}" class="fw-semibold">
                                        Sewa #{{ $report->rental->id }}
                                    </a>
                                @else
                                    <span class="text-muted">Umum / Parkir</span>
                                @endif
                            </td>
                            <td>
                                @if (is_array($report->photos) && count($report->photos) > 0)
                                    <span class="badge bg-dark"><i class='bx bx-images me-1'></i>{{ count($report->photos) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('damage-report.show', $report) }}" class="btn btn-info btn-sm">
                                    <i class='bx bx-show'></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-route="{{ route('damage-report.destroy', $report) }}">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    @push('scripts')
        <script>
            $('#data-table').on('click', '.btn-delete', function() {
                $('#form-delete').attr('action', $(this).data('route'))
            })
        </script>
    @endpush

</x-app>
