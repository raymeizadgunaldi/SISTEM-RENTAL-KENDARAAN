<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalController extends Controller
{
    /**
     * Display a listing of rentals, filterable by status tab.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'Pending');
        $validStatuses = ['Pending', 'Approved', 'Ongoing', 'Completed', 'Cancelled'];

        if (! in_array($status, $validStatuses)) {
            $status = 'Pending';
        }

        $rentals = Rental::with(['vehicle.category', 'driver', 'payments'])
            ->where('status', $status)
            ->latest()
            ->get();

        $counts = [];
        foreach ($validStatuses as $s) {
            $counts[$s] = Rental::where('status', $s)->count();
        }

        return view('rental.index', [
            'title' => 'Transaksi Sewa',
            'rentals' => $rentals,
            'activeStatus' => $status,
            'counts' => $counts,
        ]);
    }

    /**
     * Show the form for creating a new rental.
     */
    public function create()
    {
        return view('rental.create', [
            'title' => 'Tambah Pemesanan Sewa',
            'vehicles' => Vehicle::with('category')->where('status', 'Available')->get(),
            'drivers' => Driver::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new rental and auto-calculate total_price.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ], [
            'vehicle_id.required' => 'Kendaraan wajib dipilih',
            'driver_id.required' => 'Driver penyewa wajib dipilih',
            'start_date.required' => 'Tanggal mulai sewa wajib diisi',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu',
            'end_date.required' => 'Tanggal selesai sewa wajib diisi',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai',
        ]);

        DB::beginTransaction();

        try {
            $vehicle = Vehicle::with('category')->findOrFail($validate['vehicle_id']);

            $startDate = \Carbon\Carbon::parse($validate['start_date']);
            $endDate = \Carbon\Carbon::parse($validate['end_date']);
            $days = $startDate->diffInDays($endDate) ?: 1;
            $totalPrice = $days * $vehicle->category->base_fare;

            Rental::create([
                'vehicle_id' => $validate['vehicle_id'],
                'driver_id' => $validate['driver_id'],
                'booking_date' => now(),
                'start_date' => $validate['start_date'],
                'end_date' => $validate['end_date'],
                'start_mileage' => $vehicle->current_mileage,
                'total_price' => $totalPrice,
                'status' => 'Pending',
            ]);

            DB::commit();
            return to_route('rental.index')->withSuccess('Pemesanan sewa berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('rental.create')->withError('Gagal membuat pemesanan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Rental $rental)
    {
        return view('rental.show', [
            'title'  => 'Detail Sewa #' . $rental->id,
            'rental' => $rental->load(['vehicle.category', 'driver', 'payments']),
        ]);
    }

    /**
     * Approve a Pending rental.
     */
    public function approve(Rental $rental)
    {
        if ($rental->status !== 'Pending') {
            return back()->withError('Hanya pemesanan berstatus Pending yang dapat di-Approve');
        }

        DB::beginTransaction();

        try {
            $rental->update(['status' => 'Approved']);

            DB::commit();
            return to_route('rental.show', $rental)->withSuccess('Pemesanan berhasil di-Approve');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal approve: ' . $e->getMessage());
        }
    }

    /**
     * Check-out: set rental to Ongoing, record start_mileage, update vehicle & driver status.
     */
    public function checkout(Request $request, Rental $rental)
    {
        if ($rental->status !== 'Approved') {
            return back()->withError('Hanya pemesanan berstatus Approved yang dapat diserahkan');
        }

        $request->validate([
            'start_mileage' => 'required|integer|min:0',
        ], [
            'start_mileage.required' => 'Odometer awal wajib diisi',
        ]);

        DB::beginTransaction();

        try {
            $rental->update([
                'status' => 'Ongoing',
                'start_mileage' => $request->start_mileage,
            ]);

            $rental->vehicle->update(['status' => 'Rented']);

            if ($rental->driver) {
                $rental->driver->update(['status' => 'OnTrip']);
            }

            DB::commit();
            return to_route('rental.show', $rental)->withSuccess('Kendaraan berhasil diserahkan. Sewa sedang berjalan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal check-out: ' . $e->getMessage());
        }
    }

    /**
     * Check-in: complete rental, record end_mileage, restore vehicle & driver status.
     */
    public function checkin(Request $request, Rental $rental)
    {
        if ($rental->status !== 'Ongoing') {
            return back()->withError('Hanya sewa berstatus Ongoing yang dapat diselesaikan');
        }

        $request->validate([
            'end_mileage' => 'required|integer|min:' . $rental->start_mileage,
        ], [
            'end_mileage.required' => 'Odometer akhir wajib diisi',
            'end_mileage.min' => 'Odometer akhir tidak boleh lebih kecil dari odometer awal',
        ]);

        DB::beginTransaction();

        try {
            $rental->update([
                'status' => 'Completed',
                'end_mileage' => $request->end_mileage,
                'actual_return_date' => now(),
            ]);

            $rental->vehicle->update([
                'status' => 'Available',
                'current_mileage' => $request->end_mileage,
            ]);

            if ($rental->driver) {
                $rental->driver->update(['status' => 'Available']);
            }

            DB::commit();
            return to_route('rental.show', $rental)->withSuccess('Sewa selesai! Kendaraan dan pengemudi kini tersedia kembali.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal check-in: ' . $e->getMessage());
        }
    }

    /**
     * Cancel a Pending or Approved rental.
     */
    public function cancel(Rental $rental)
    {
        if (! in_array($rental->status, ['Pending', 'Approved'])) {
            return back()->withError('Hanya sewa berstatus Pending atau Approved yang dapat dibatalkan');
        }

        DB::beginTransaction();

        try {
            $rental->update(['status' => 'Cancelled']);

            DB::commit();
            return to_route('rental.index', ['status' => 'Cancelled'])->withSuccess('Pemesanan berhasil dibatalkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal membatalkan: ' . $e->getMessage());
        }
    }
}
