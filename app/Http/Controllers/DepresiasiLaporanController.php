<?php

// ============================================================
//  app/Http/Controllers/DepresiasiController.php
// ============================================================

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Services\DepresiasiService;
use Illuminate\Http\Request;

class DepresiasiController extends Controller
{
    public function __construct(private DepresiasiService $service) {}

    public function index(Request $request)
    {
        $aset = Aset::aktif()
            ->with(['kategori', 'depresiasi'])
            ->when($request->search,   fn($q, $s) => $q->search($s))
            ->when($request->kategori, fn($q, $k) => $q->where('kategori_id', $k))
            ->paginate(20)
            ->withQueryString();

        $kategoriList = KategoriAset::orderBy('nama')->get();
        return view('depresiasi.index', compact('aset', 'kategoriList'));
    }

    public function show(Aset $aset)
    {
        $aset->load(['kategori', 'depresiasi']);
        return view('depresiasi.show', compact('aset'));
    }

    public function hitung(Aset $aset)
    {
        $this->service->hitung($aset->load('kategori'));
        return response()->json([
            'message' => "Depresiasi {$aset->nama} berhasil dihitung ulang.",
        ]);
    }
}


// ============================================================
//  app/Http/Controllers/LaporanController.php
// ============================================================

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $riwayat = Laporan::with('pembuat')->latest('created_at')->paginate(15);
        return view('laporan.index', compact('riwayat'));
    }

    public function export(Request $request)
    {
        $request->validate([
            'tipe'   => 'required|in:Inventaris,Maintenance,Depresiasi,Mutasi',
            'format' => 'required|in:PDF,XLSX',
        ]);

        $laporan = Laporan::create([
            'judul'       => $request->tipe . ' — ' . now()->format('d M Y'),
            'tipe'        => $request->tipe,
            'format'      => $request->format,
            'parameter'   => $request->only(['dari', 'sampai', 'kategori_id']),
            'dibuat_oleh' => Auth::id(),
        ]);

        return response()->json([
            'message' => "Laporan {$request->tipe} ({$request->format}) berhasil dibuat.",
        ]);
    }

    public function download(Laporan $laporan)
    {
        if (! $laporan->file_path || ! Storage::exists($laporan->file_path)) {
            return back()->with('error', 'File laporan tidak ditemukan.');
        }
        return Storage::download($laporan->file_path, basename($laporan->file_path));
    }
}
