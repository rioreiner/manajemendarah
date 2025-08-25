<?php

namespace App\Http\Controllers;

use App\Models\Blood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BloodController extends Controller
{
    public function index(Request $request)
    {
        $query = Blood::query();

        // Filter berdasarkan golongan darah
        if ($request->filled('blood_type')) {
            $query->where('blood_type', $request->blood_type);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search berdasarkan nama donor
        if ($request->filled('search')) {
            $query->where('donor_name', 'like', '%' . $request->search . '%');
        }

        $bloods = $query->orderBy('created_at', 'desc')->paginate(10);

        // Update status expired otomatis
        Blood::where('expiry_date', '<', now())
             ->where('status', 'available')
             ->update(['status' => 'expired']);

        // Statistik untuk dashboard
        $statistics = [
            'total_stock' => Blood::where('status', 'available')->sum('quantity'),
            'total_units' => Blood::where('status', 'available')->count(),
            'expiring_soon' => Blood::expiringSoon()->count(),
            'blood_types' => Blood::where('status', 'available')
                                 ->selectRaw('blood_type, SUM(quantity) as total')
                                 ->groupBy('blood_type')
                                 ->pluck('total', 'blood_type')
        ];

        return view('blood.index', compact('bloods', 'statistics'));
    }

    public function create()
    {
        return view('blood.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'quantity' => 'required|integer|min:100|max:500',
            'donation_date' => 'required|date|before_or_equal:today',
            'expiry_date' => 'required|date|after:donation_date'
        ], [
            'donor_name.required' => 'Nama donor harus diisi',
            'blood_type.required' => 'Golongan darah harus dipilih',
            'blood_type.in' => 'Golongan darah tidak valid',
            'quantity.required' => 'Jumlah darah harus diisi',
            'quantity.min' => 'Jumlah minimal 100ml',
            'quantity.max' => 'Jumlah maksimal 500ml',
            'donation_date.required' => 'Tanggal donasi harus diisi',
            'donation_date.before_or_equal' => 'Tanggal donasi tidak boleh di masa depan',
            'expiry_date.required' => 'Tanggal kadaluarsa harus diisi',
            'expiry_date.after' => 'Tanggal kadaluarsa harus setelah tanggal donasi'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        Blood::create($request->all());

        return redirect()->route('blood.index')
                        ->with('success', 'Data darah berhasil ditambahkan');
    }

    public function show(Blood $blood)
    {
        return view('blood.show', compact('blood'));
    }

    public function edit(Blood $blood)
    {
        return view('blood.edit', compact('blood'));
    }

    public function update(Request $request, Blood $blood)
    {
        $validator = Validator::make($request->all(), [
            'donor_name' => 'required|string|max:255',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'quantity' => 'required|integer|min:100|max:500',
            'donation_date' => 'required|date|before_or_equal:today',
            'expiry_date' => 'required|date|after:donation_date',
            'status' => 'required|in:available,used,expired'
        ], [
            'donor_name.required' => 'Nama donor harus diisi',
            'blood_type.required' => 'Golongan darah harus dipilih',
            'blood_type.in' => 'Golongan darah tidak valid',
            'quantity.required' => 'Jumlah darah harus diisi',
            'quantity.min' => 'Jumlah minimal 100ml',
            'quantity.max' => 'Jumlah maksimal 500ml',
            'donation_date.required' => 'Tanggal donasi harus diisi',
            'donation_date.before_or_equal' => 'Tanggal donasi tidak boleh di masa depan',
            'expiry_date.required' => 'Tanggal kadaluarsa harus diisi',
            'expiry_date.after' => 'Tanggal kadaluarsa harus setelah tanggal donasi',
            'status.required' => 'Status harus dipilih'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $blood->update($request->all());

        return redirect()->route('blood.index')
                        ->with('success', 'Data darah berhasil diperbarui');
    }

    public function destroy(Blood $blood)
    {
        $blood->delete();

        return redirect()->route('blood.index')
                        ->with('success', 'Data darah berhasil dihapus');
    }

    public function dashboard()
    {
        // Update status expired otomatis
        Blood::where('expiry_date', '<', now())
             ->where('status', 'available')
             ->update(['status' => 'expired']);

        $statistics = [
            'total_stock' => Blood::where('status', 'available')->sum('quantity'),
            'total_units' => Blood::where('status', 'available')->count(),
            'used_units' => Blood::where('status', 'used')->count(),
            'expired_units' => Blood::where('status', 'expired')->count(),
            'expiring_soon' => Blood::expiringSoon()->count(),
            'blood_types' => Blood::where('status', 'available')
                                 ->selectRaw('blood_type, COUNT(*) as count, SUM(quantity) as total')
                                 ->groupBy('blood_type')
                                 ->get()
        ];

        $recent_donations = Blood::orderBy('created_at', 'desc')->take(5)->get();
        $expiring_bloods = Blood::expiringSoon()->orderBy('expiry_date')->take(5)->get();

        return view('dashboard', compact('statistics', 'recent_donations', 'expiring_bloods'));
    }
}