<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Driver;
use App\Models\FuelLog;
use App\Models\MaintenanceRecord;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        // --- Widget Stats ---
        $totalVehicles   = Vehicle::count();
        $activeRentals   = Rental::whereIn('status', ['Approved', 'Ongoing'])->count();
        $totalRevenue    = Payment::where('status', 'Paid')->sum('amount');
        $totalDrivers    = Driver::count();

        // --- Fleet status breakdown for Donut Chart ---
        $fleetStatus = Vehicle::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // --- Monthly revenue vs expense (last 6 months) ---
        $months = collect(range(5, 0))->map(fn($i) => now()->subMonths($i)->format('Y-m'));
        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();

        // Query all paid payments in the last 6 months and group in PHP
        $payments = Payment::where('status', 'Paid')
            ->where('payment_date', '>=', $sixMonthsAgo)
            ->get();
        $monthlyRevenue = $payments->groupBy(fn($p) => $p->payment_date->format('Y-m'))
            ->map(fn($group) => $group->sum('amount'));

        // Query all fuel logs in the last 6 months and group in PHP
        $fuelLogs = FuelLog::where('log_date', '>=', $sixMonthsAgo)
            ->get();
        $monthlyFuel = $fuelLogs->groupBy(fn($f) => $f->log_date->format('Y-m'))
            ->map(fn($group) => $group->sum('cost'));

        // Query all completed maintenance records in the last 6 months and group in PHP
        $maintenance = MaintenanceRecord::where('status', 'Completed')
            ->where('completed_date', '>=', $sixMonthsAgo)
            ->get();
        $monthlyMaintenance = $maintenance->groupBy(fn($m) => $m->completed_date->format('Y-m'))
            ->map(fn($group) => $group->sum('cost'));

        $chartLabels  = $months->map(fn($m) => \Carbon\Carbon::parse($m . '-01')->isoFormat('MMM YY'))->values();
        $chartRevenue = $months->map(fn($m) => (int)($monthlyRevenue[$m] ?? 0))->values();
        $chartExpense = $months->map(fn($m) => (int)(($monthlyFuel[$m] ?? 0) + ($monthlyMaintenance[$m] ?? 0)))->values();

        // --- Latest 5 rentals ---
        $latestRentals = Rental::with(['driver', 'vehicle'])->latest()->limit(5)->get();

        return view('dashboard.index', [
            'title'          => 'Dashboard',
            'totalVehicles'  => $totalVehicles,
            'activeRentals'  => $activeRentals,
            'totalRevenue'   => $totalRevenue,
            'totalDrivers'   => $totalDrivers,
            'fleetStatus'    => $fleetStatus,
            'chartLabels'    => $chartLabels,
            'chartRevenue'   => $chartRevenue,
            'chartExpense'   => $chartExpense,
            'latestRentals'  => $latestRentals,
        ]);
    }

    /**
     * Report page with date range filter.
     */
    public function report(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->format('Y-m-d'));

        $user = Auth::user();

        if ($user->role === 'Driver') {
            $driverId = $user->driver->id ?? null;
            $revenue = 0;
            $fuelCost = 0;
            $maintenanceCost = 0;
            $totalExpense = 0;
            $netProfit = 0;

            $rentals = Rental::with(['driver', 'vehicle'])
                ->where('driver_id', $driverId)
                ->whereIn('status', ['Completed', 'Ongoing', 'Approved', 'Pending', 'Cancelled'])
                ->whereBetween('start_date', [$startDate, $endDate])
                ->get();

            $fuelLogs = collect();
            $maintenanceLogs = collect();
        } else {
            $revenue = Payment::where('status', 'Paid')
                ->whereBetween('payment_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->sum('amount');

            $fuelCost = FuelLog::whereBetween('log_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->sum('cost');

            $maintenanceCost = MaintenanceRecord::where('status', 'Completed')
                ->whereBetween('completed_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->sum('cost');

            $totalExpense = $fuelCost + $maintenanceCost;
            $netProfit    = $revenue - $totalExpense;

            $rentals = Rental::with(['driver', 'vehicle'])
                ->whereIn('status', ['Completed', 'Ongoing'])
                ->whereBetween('start_date', [$startDate, $endDate])
                ->get();

            $fuelLogs = FuelLog::with('vehicle')
                ->whereBetween('log_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->get();

            $maintenanceLogs = MaintenanceRecord::with('vehicle')
                ->where('status', 'Completed')
                ->whereBetween('completed_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->get();
        }


        return view('report.index', [
            'title'           => 'Laporan Operasional',
            'startDate'       => $startDate,
            'endDate'         => $endDate,
            'revenue'         => $revenue,
            'fuelCost'        => $fuelCost,
            'maintenanceCost' => $maintenanceCost,
            'totalExpense'    => $totalExpense,
            'netProfit'       => $netProfit,
            'rentals'         => $rentals,
            'fuelLogs'        => $fuelLogs,
            'maintenanceLogs' => $maintenanceLogs,
        ]);
    }


    public function show()
    {
        return view('dashboard.show', [
            'title' => 'My Profile',
            'user' => Auth::user()
        ]);
    }

    public function edit()
    {
        return view('dashboard.edit', [
            'title' => 'Edit Profile',
            'user' => Auth::user()
        ]);
    }

    public function update(Request $request)
    {
        try {
            DB::beginTransaction();

            $user = Auth::user();
            $validate = $request->validate([
                'name' => 'required',
                'password' => 'nullable|min:8',
                'passwordconfirm' => 'nullable|same:password',
                'email' => 'required|email|lowercase|unique:users,email,' . $user->id,
                'avatar' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:512'
            ], [
                'name.required' => 'Nama wajib diisi',
                'password.min' => 'Password minimal 8 karakter',
                'passwordconfirm.same' => 'Konfirmasi password tidak cocok',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'avatar.image' => 'File avatar harus berupa gambar',
                'avatar.mimes' => 'Format avatar harus png, jpg, jpeg, atau svg',
                'avatar.max' => 'Ukuran avatar tidak boleh lebih dari 512 KB',
            ]);

            if ($request->file('avatar')) {
                $validate['avatar'] = $request->file('avatar')->store('img', 'public');
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
            }

            if ($request->password) {
                $validate['password'] = bcrypt($request->password);
            } else {
                unset($validate['password']);
            }
            $user->update($validate);

            DB::commit();
            return to_route('dashboard.show')->withSuccess('Data berhasil diubah');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('dashboard.edit')->withError('Gagal mengubah data: ' . $e->getMessage());
        }
    }
}
