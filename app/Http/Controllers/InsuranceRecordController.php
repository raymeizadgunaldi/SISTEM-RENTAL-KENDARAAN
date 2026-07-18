<?php

namespace App\Http\Controllers;

use App\Models\InsuranceRecord;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InsuranceRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Sync expired status before display
        InsuranceRecord::where('status', 'Active')
            ->where('end_date', '<', now()->toDateString())
            ->update(['status' => 'Expired']);

        $records = InsuranceRecord::with('vehicle')->latest()->get();
        $expiringSoon = InsuranceRecord::expiringSoon()->with('vehicle')->get();

        return view('insurance_record.index', [
            'title' => 'Asuransi Kendaraan',
            'records' => $records,
            'expiringSoon' => $expiringSoon,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('insurance_record.create', [
            'title' => 'Tambah Polis Asuransi',
            'vehicles' => Vehicle::orderBy('brand')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'provider_name' => 'required|string|max:150',
            'policy_number' => 'required|string|max:100|unique:insurance_records,policy_number',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'premium_cost' => 'required|numeric|min:0',
            'coverage_details' => 'required|string',
        ], [
            'vehicle_id.required' => 'Kendaraan wajib dipilih',
            'provider_name.required' => 'Provider asuransi wajib diisi',
            'policy_number.required' => 'Nomor polis wajib diisi',
            'policy_number.unique' => 'Nomor polis sudah terdaftar',
            'start_date.required' => 'Tanggal mulai berlaku wajib diisi',
            'end_date.required' => 'Tanggal berakhir wajib diisi',
            'end_date.after' => 'Tanggal berakhir harus setelah tanggal mulai',
            'premium_cost.required' => 'Premi asuransi wajib diisi',
            'coverage_details.required' => 'Detail cakupan wajib diisi',
        ]);

        DB::beginTransaction();

        try {
            // Determine status based on end_date
            $status = now()->toDateString() > $validate['end_date'] ? 'Expired' : 'Active';

            InsuranceRecord::create(array_merge($validate, ['status' => $status]));

            DB::commit();
            return to_route('insurance-record.index')->withSuccess('Polis asuransi berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withError('Gagal menambahkan polis: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(InsuranceRecord $insuranceRecord)
    {
        return view('insurance_record.show', [
            'title' => 'Detail Polis Asuransi #' . $insuranceRecord->id,
            'record' => $insuranceRecord->load('vehicle'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InsuranceRecord $insuranceRecord)
    {
        return view('insurance_record.edit', [
            'title' => 'Edit Polis Asuransi',
            'record' => $insuranceRecord,
            'vehicles' => Vehicle::orderBy('brand')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InsuranceRecord $insuranceRecord)
    {
        $validate = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'provider_name' => 'required|string|max:150',
            'policy_number' => 'required|string|max:100|unique:insurance_records,policy_number,' . $insuranceRecord->id,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'premium_cost' => 'required|numeric|min:0',
            'coverage_details' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $status = now()->toDateString() > $validate['end_date'] ? 'Expired' : 'Active';
            $insuranceRecord->update(array_merge($validate, ['status' => $status]));

            DB::commit();
            return to_route('insurance-record.show', $insuranceRecord)->withSuccess('Polis asuransi berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withError('Gagal memperbarui polis: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InsuranceRecord $insuranceRecord)
    {
        DB::beginTransaction();

        try {
            $insuranceRecord->delete();

            DB::commit();
            return to_route('insurance-record.index')->withSuccess('Polis asuransi berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return to_route('insurance-record.index')->withError('Gagal menghapus polis: ' . $e->getMessage());
        }
    }
}
