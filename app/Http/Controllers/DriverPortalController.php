<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DriverPortalController extends Controller
{
    /**
     * Get the Driver record linked to the logged-in user.
     */
    private function getDriver(): Driver
    {
        $driver = Driver::where('user_id', Auth::id())->first();

        if (! $driver) {
            abort(403, 'Akun Anda belum terhubung ke profil driver. Hubungi Admin.');
        }

        return $driver;
    }

    /**
     * Show list of available vehicles for driver to pick.
     */
    public function vehicles()
    {
        $vehicles = Vehicle::with('category')
            ->where('status', 'Available')
            ->orderBy('brand')
            ->get();

        return view('driver_portal.vehicles', [
            'title'    => 'Pilih Kendaraan',
            'vehicles' => $vehicles,
        ]);
    }

    /**
     * Show the booking form, optionally pre-selecting a vehicle.
     */
    public function createOrder(Request $request)
    {
        $vehicles = Vehicle::with('category')
            ->where('status', 'Available')
            ->orderBy('brand')
            ->get();

        $selectedVehicle = null;
        if ($request->vehicle_id) {
            $selectedVehicle = Vehicle::with('category')->find($request->vehicle_id);
        }

        return view('driver_portal.create', [
            'title'           => 'Buat Pesanan Sewa',
            'vehicles'        => $vehicles,
            'selectedVehicle' => $selectedVehicle,
        ]);
    }

    /**
     * Store a new rental order — driver_id is auto-filled from the logged-in user.
     */
    public function storeOrder(Request $request)
    {
        $driver = $this->getDriver();

        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
        ], [
            'vehicle_id.required'       => 'Kendaraan wajib dipilih',
            'start_date.required'       => 'Tanggal mulai sewa wajib diisi',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu',
            'end_date.required'         => 'Tanggal selesai wajib diisi',
            'end_date.after'            => 'Tanggal selesai harus setelah tanggal mulai',
        ]);

        DB::beginTransaction();

        try {
            $vehicle = Vehicle::with('category')->findOrFail($validate['vehicle_id']);

            if ($vehicle->status !== 'Available') {
                return back()->withError('Kendaraan yang dipilih sudah tidak tersedia.')->withInput();
            }

            $startDate  = \Carbon\Carbon::parse($validate['start_date']);
            $endDate    = \Carbon\Carbon::parse($validate['end_date']);
            $days       = $startDate->diffInDays($endDate) ?: 1;
            $totalPrice = $days * $vehicle->category->base_fare;

            Rental::create([
                'vehicle_id'    => $validate['vehicle_id'],
                'driver_id'     => $driver->id,
                'booking_date'  => now(),
                'start_date'    => $validate['start_date'],
                'end_date'      => $validate['end_date'],
                'start_mileage' => $vehicle->current_mileage,
                'total_price'   => $totalPrice,
                'status'        => 'Pending',
            ]);

            DB::commit();
            return to_route('driver.my-orders')
                ->withSuccess('Pesanan berhasil dibuat! Menunggu persetujuan Admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal membuat pesanan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the logged-in driver's own order history.
     */
    public function myOrders(Request $request)
    {
        $driver        = $this->getDriver();
        $status        = $request->get('status', 'all');
        $validStatuses = ['Pending', 'Approved', 'Ongoing', 'Completed', 'Cancelled'];

        $query = Rental::with(['vehicle.category'])
            ->where('driver_id', $driver->id)
            ->latest();

        if ($status !== 'all' && in_array($status, $validStatuses)) {
            $query->where('status', $status);
        }

        $rentals = $query->get();

        $counts = ['all' => Rental::where('driver_id', $driver->id)->count()];
        foreach ($validStatuses as $s) {
            $counts[$s] = Rental::where('driver_id', $driver->id)->where('status', $s)->count();
        }

        return view('driver_portal.my_orders', [
            'title'        => 'Pesanan Saya',
            'rentals'      => $rentals,
            'activeStatus' => $status,
            'counts'       => $counts,
        ]);
    }

    /**
     * Show detail of a specific rental — must belong to the logged-in driver.
     */
    public function showOrder(Rental $rental)
    {
        $driver = $this->getDriver();

        if ($rental->driver_id !== $driver->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        return view('driver_portal.show', [
            'title'  => 'Detail Pesanan #' . $rental->id,
            'rental' => $rental->load(['vehicle.category', 'payments']),
        ]);
    }

    /**
     * Show payment upload form for the driver.
     */
    public function uploadPayment(Rental $rental)
    {
        $driver = $this->getDriver();

        if ($rental->driver_id !== $driver->id) {
            abort(403);
        }

        if ($rental->status !== 'Pending') {
            return back()->withError('Pembayaran hanya bisa diunggah untuk sewa berstatus Pending.');
        }

        return view('driver_portal.payment', [
            'title'  => 'Upload Bukti Pembayaran',
            'rental' => $rental->load(['vehicle.category']),
        ]);
    }

    /**
     * Store driver's payment proof and notify all Admin/Superadmin users.
     */
    public function storePayment(Request $request, Rental $rental)
    {
        $driver = $this->getDriver();

        if ($rental->driver_id !== $driver->id) {
            abort(403);
        }

        $validate = $request->validate([
            'payment_method' => 'required|in:Bank Transfer,Cash,E-Wallet',
            'amount'         => 'required|numeric|min:1',
            'payment_proof'  => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih',
            'amount.required'         => 'Jumlah bayar wajib diisi',
            'payment_proof.required'  => 'Bukti bayar wajib diunggah',
            'payment_proof.image'     => 'Bukti bayar harus berupa gambar',
            'payment_proof.mimes'     => 'Format harus png, jpg, atau jpeg',
            'payment_proof.max'       => 'Ukuran file tidak boleh lebih dari 2 MB',
        ]);

        DB::beginTransaction();

        try {
            $proofPath = $request->file('payment_proof')->store('img/payments', 'public');

            Payment::create([
                'rental_id'          => $rental->id,
                'payment_method'     => $validate['payment_method'],
                'payment_date'       => now(),
                'amount'             => $validate['amount'],
                'status'             => 'Unpaid',
                'payment_proof_path' => $proofPath,
            ]);

            // Kirim notifikasi ke semua Admin dan Superadmin
            $admins = User::whereIn('role', ['Admin', 'Superadmin'])->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id'   => $admin->id,
                    'type'      => 'payment_uploaded',
                    'title'     => 'Bukti Bayar Masuk',
                    'message'   => 'Driver ' . $driver->name . ' telah mengunggah bukti pembayaran untuk Sewa #' . $rental->id . '. Silakan verifikasi.',
                    'rental_id' => $rental->id,
                    'is_read'   => false,
                ]);
            }

            DB::commit();
            return to_route('driver.show-order', $rental)
                ->withSuccess('Bukti pembayaran berhasil dikirim! Menunggu verifikasi Admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal mengunggah bukti: ' . $e->getMessage())->withInput();
        }
    }
}
