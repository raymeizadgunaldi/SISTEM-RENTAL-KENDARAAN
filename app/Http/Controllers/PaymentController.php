<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'Unpaid');
        $validStatuses = ['Unpaid', 'Paid', 'Refunded'];

        if (! in_array($status, $validStatuses)) {
            $status = 'Unpaid';
        }

        $payments = Payment::with(['rental.driver', 'rental.vehicle'])
            ->where('status', $status)
            ->latest()
            ->get();

        $counts = [];
        foreach ($validStatuses as $s) {
            $counts[$s] = Payment::where('status', $s)->count();
        }

        return view('payment.index', [
            'title' => 'Daftar Pembayaran',
            'payments' => $payments,
            'activeStatus' => $status,
            'counts' => $counts,
        ]);
    }

    /**
     * Show the form for creating a new payment.
     */
    public function create(Request $request)
    {
        // Allow pre-selecting a rental from query params
        $rentalId = $request->query('rental_id');

        $rentals = Rental::with(['driver', 'vehicle'])
            ->where('status', 'Pending')
            ->orderBy('id', 'desc')
            ->get();

        return view('payment.create', [
            'title' => 'Unggah Bukti Pembayaran',
            'rentals' => $rentals,
            'selectedRentalId' => $rentalId,
        ]);
    }

    /**
     * Store a newly created payment in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'rental_id' => 'required|exists:rentals,id',
            'payment_method' => 'required|in:Bank Transfer,Cash,E-Wallet',
            'amount' => 'required|numeric|min:1',
            'payment_proof' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'rental_id.required' => 'Transaksi sewa wajib dipilih',
            'payment_method.required' => 'Metode pembayaran wajib dipilih',
            'amount.required' => 'Jumlah bayar wajib diisi',
            'payment_proof.required' => 'Bukti bayar wajib diunggah',
            'payment_proof.image' => 'Bukti bayar harus berupa gambar',
            'payment_proof.mimes' => 'Format gambar harus png, jpg, atau jpeg',
            'payment_proof.max' => 'Ukuran file tidak boleh lebih dari 2 MB',
        ]);

        DB::beginTransaction();

        try {
            $proofPath = $request->file('payment_proof')->store('img/payments', 'public');

            Payment::create([
                'rental_id' => $validate['rental_id'],
                'payment_method' => $validate['payment_method'],
                'payment_date' => now(),
                'amount' => $validate['amount'],
                'status' => 'Unpaid',
                'payment_proof_path' => $proofPath,
            ]);

            DB::commit();
            return to_route('payment.index')->withSuccess('Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withError('Gagal mengunggah bukti: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified payment.
     */
    public function show(Payment $payment)
    {
        return view('payment.show', [
            'title' => 'Detail Pembayaran #' . $payment->id,
            'payment' => $payment->load(['rental.vehicle.category', 'rental.driver']),
        ]);
    }

    /**
     * Verify payment: sets status to Paid and rental status to Approved.
     */
    public function verify(Payment $payment)
    {
        if ($payment->status !== 'Unpaid') {
            return back()->withError('Hanya pembayaran Unpaid yang dapat diverifikasi');
        }

        DB::beginTransaction();

        try {
            $payment->update(['status' => 'Paid']);

            // Update rental status to Approved if it's currently Pending
            if ($payment->rental && $payment->rental->status === 'Pending') {
                $payment->rental->update(['status' => 'Approved']);
            }

            // Kirim notifikasi ke Driver (penyewa)
            $rental = $payment->rental->load('driver.user');
            if ($rental && $rental->driver && $rental->driver->user_id) {
                Notification::create([
                    'user_id'   => $rental->driver->user_id,
                    'type'      => 'payment_verified',
                    'title'     => 'Pembayaran Dikonfirmasi! 🎉',
                    'message'   => 'Pembayaran Anda untuk Sewa #' . $rental->id . ' telah dikonfirmasi lunas. Kendaraan ' . ($rental->vehicle->brand ?? '') . ' ' . ($rental->vehicle->model ?? '') . ' sudah siap diambil di tempat Admin.',
                    'rental_id' => $rental->id,
                    'is_read'   => false,
                ]);
            }

            DB::commit();
            return to_route('payment.show', $payment)->withSuccess('Pembayaran disetujui! Status sewa otomatis menjadi Approved.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal memverifikasi pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Refund payment: sets status to Refunded and rental status to Cancelled.
     */
    public function refund(Payment $payment)
    {
        if ($payment->status !== 'Paid' && $payment->status !== 'Unpaid') {
            return back()->withError('Status pembayaran saat ini tidak dapat di-refund');
        }

        DB::beginTransaction();

        try {
            $payment->update(['status' => 'Refunded']);

            // Update rental status to Cancelled
            if ($payment->rental) {
                $payment->rental->update(['status' => 'Cancelled']);
            }

            DB::commit();
            return to_route('payment.show', $payment)->withSuccess('Pembayaran di-refund. Transaksi sewa otomatis dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withError('Gagal me-refund pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        DB::beginTransaction();

        try {
            $path = $payment->payment_proof_path;
            $payment->delete();

            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            DB::commit();
            return to_route('payment.index')->withSuccess('Pembayaran berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('payment.index')->withError('Gagal menghapus pembayaran: ' . $e->getMessage());
        }
    }
}
