<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $riwayat = Laporan::with('pembuat')
            ->latest('created_at')
            ->paginate(15);

        return view('laporan.index', compact('riwayat'));
    }

    public function export(Request $request)
    {
        $request->validate([
            'tipe'   => 'required|in:Inventaris,Maintenance,Depresiasi,Mutasi',
            'format' => 'required|in:PDF,XLSX',
        ]);

        // Simpan record laporan
        $laporan = Laporan::create([
            'judul'       => $request->tipe . ' — ' . now()->format('d M Y'),
            'tipe'        => $request->tipe,
            'format'      => $request->format,
            'parameter'   => $request->only(['dari', 'sampai', 'kategori_id']),
            'dibuat_oleh' => Auth::id(),
        ]);

        // TODO: generate file PDF/XLSX menggunakan DomPDF / Maatwebsite Excel
        // Contoh dengan DomPDF:
        // $pdf = PDF::loadView('laporan.pdf.'.$request->tipe, $data);
        // Storage::put($path, $pdf->output());
        // $laporan->update(['file_path' => $path]);

        return redirect()
            ->route('laporan.index')
            ->with('success', "Laporan {$request->tipe} ({$request->format}) berhasil dibuat.");
    }

    public function download(Laporan $laporan)
    {
        if (! $laporan->file_path || ! Storage::exists($laporan->file_path)) {
            return back()->with('error', 'File laporan tidak ditemukan.');
        }

        return Storage::download($laporan->file_path, basename($laporan->file_path));
    }
}
