<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Maintenance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $maintenance = Maintenance::with(['aset', 'teknisi'])
            ->when($request->status,  fn($q, $v) => $q->where('status', $v))
            ->when($request->aset_id, fn($q, $v) => $q->where('aset_id', $v))
            ->orderBy('jadwal', 'desc')
            ->paginate(15)
            ->withQueryString();

        $asetList = Aset::aktif()->orderBy('nama')->get();
        return view('maintenance.index', compact('maintenance', 'asetList'));
    }

    public function create(Request $request)
    {
        $aset     = Aset::aktif()->orderBy('nama')->get();
        $teknisi  = User::where('is_active', true)->orderBy('name')->get();
        $selected = $request->aset_id ? Aset::find($request->aset_id) : null;
        return view('maintenance.create', compact('aset', 'teknisi', 'selected'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'aset_id'        => 'required|exists:aset,id',
            'teknisi_id'     => 'nullable|exists:users,id',
            'jenis'          => 'required|string|max:150',
            'deskripsi'      => 'nullable|string',
            'jadwal'         => 'required|date',
            'estimasi_biaya' => 'required|numeric|min:0',
            'catatan'        => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $maint = Maintenance::create($validated);

        return response()->json([
            'message'  => 'Jadwal maintenance berhasil dibuat.',
            'redirect' => route('maintenance.show', $maint),
        ]);
    }

    public function show(Maintenance $maintenance)
    {
        $maintenance->load(['aset', 'teknisi']);
        return view('maintenance.show', compact('maintenance'));
    }

    public function edit(Maintenance $maintenance)
    {
        $aset    = Aset::aktif()->orderBy('nama')->get();
        $teknisi = User::where('is_active', true)->orderBy('name')->get();
        return view('maintenance.edit', compact('maintenance', 'aset', 'teknisi'));
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $validated = $request->validate([
            'aset_id'         => 'required|exists:aset,id',
            'teknisi_id'      => 'nullable|exists:users,id',
            'jenis'           => 'required|string|max:150',
            'deskripsi'       => 'nullable|string',
            'jadwal'          => 'required|date',
            'selesai_pada'    => 'nullable|date|after_or_equal:jadwal',
            'estimasi_biaya'  => 'required|numeric|min:0',
            'realisasi_biaya' => 'nullable|numeric|min:0',
            'status'          => 'required|in:Upcoming,Dalam Proses,Selesai,Dibatalkan',
            'catatan'         => 'nullable|string',
        ]);

        $maintenance->update($validated);

        return response()->json([
            'message'  => 'Maintenance berhasil diperbarui.',
            'redirect' => route('maintenance.show', $maintenance),
        ]);
    }

    public function updateStatus(Request $request, Maintenance $maintenance)
    {
        $request->validate(['status' => 'required|in:Upcoming,Dalam Proses,Selesai,Dibatalkan']);

        $maintenance->update([
            'status'       => $request->status,
            'selesai_pada' => $request->status === 'Selesai' ? now()->toDateString() : null,
        ]);

        return response()->json([
            'message' => "Status diperbarui menjadi: {$request->status}",
        ]);
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();
        return response()->json([
            'message'  => 'Jadwal maintenance berhasil dihapus.',
            'redirect' => route('maintenance.index'),
        ]);
    }
}
