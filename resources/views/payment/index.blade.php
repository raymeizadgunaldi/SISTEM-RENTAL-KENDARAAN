<x-app>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="card shadow-lg p-3">

        <div class="mb-3 d-flex justify-content-between align-items-center">
            <a class="btn btn-primary" href="{{ route('payment.create') }}" role="button">
                <i class='bx bx-plus me-1'></i>Upload Bukti Bayar
            </a>
            {{-- Status Tabs --}}
            <div class="btn-group" role="group">
                @foreach (['Unpaid' => 'warning text-dark', 'Paid' => 'success', 'Refunded' => 'danger'] as $tab => $color)
                    <a href="{{ route('payment.index', ['status' => $tab]) }}"
                        class="btn btn-{{ $activeStatus == $tab ? $color : 'outline-' . $color }} btn-sm">
                        {{ $tab }}
                        <span class="badge bg-dark ms-1">{{ $counts[$tab] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal Bayar</th>
                        <th>Driver (Penyewa)</th>
                        <th>Kendaraan</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Bukti</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $payment->payment_date->format('d M Y, H:i') }}</td>
                            <td>{{ $payment->rental->driver->name ?? '-' }}</td>
                            <td>
                                <strong>{{ $payment->rental->vehicle->brand ?? '' }} {{ $payment->rental->vehicle->model ?? '-' }}</strong>
                                <small class="text-muted d-block">{{ $payment->rental->vehicle->license_plate ?? '' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $payment->payment_method }}</span>
                            </td>
                            <td class="fw-bold text-success">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $statusColors = ['Unpaid' => 'warning text-dark', 'Paid' => 'success', 'Refunded' => 'danger'];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$payment->status] ?? 'secondary' }}">{{ $payment->status }}</span>
                            </td>
                            <td>
                                @if ($payment->payment_proof_path)
                                    <a href="{{ asset('storage/' . $payment->payment_proof_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class='bx bx-image'></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('payment.show', $payment) }}" class="btn btn-info btn-sm">
                                    <i class='bx bx-show'></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-route="{{ route('payment.destroy', $payment) }}">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class='bx bx-money fs-3 d-block mb-2'></i>
                                Tidak ada pembayaran berstatus <strong>{{ $activeStatus }}</strong>
                            </td>
                        </tr>
                    @endforelse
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
