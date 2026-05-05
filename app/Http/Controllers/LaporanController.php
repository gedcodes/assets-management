<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Laporan;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // Tambahkan library PDF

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

        // 1. Simpan kerangka record laporan ke database
        $laporan = Laporan::create([
            'judul'       => $request->tipe . ' — ' . now()->format('d M Y'),
            'tipe'        => $request->tipe,
            'format'      => $request->format,
            'parameter'   => $request->only(['dari', 'sampai', 'kategori_id']),
            'dibuat_oleh' => Auth::id(),
        ]);

        // 2. Eksekusi pembuatan file PDF khusus untuk tipe "Inventaris"
        try {
            if ($request->tipe === 'Inventaris' && $request->format === 'PDF') {
                // ... (KODE INVENTARIS SEBELUMNYA BIARKAN SAJA) ...
                $aset = Aset::aktif()->with(['kategori', 'lokasi', 'kondisi', 'pic'])->get();
                $pdf = Pdf::loadView('laporan.pdf.inventaris', [
                    'aset'    => $aset,
                    'tanggal' => now()->format('d F Y'),
                    'pembuat' => Auth::user()->name
                ])->setPaper('a4', 'landscape');

                $fileName = 'Inventaris_Aset_' . time() . '.pdf';
                $path = 'laporan/' . $fileName;
                Storage::put($path, $pdf->output());
                $laporan->update(['file_path' => $path]);

            } 
            // ----- TAMBAHKAN BLOK INI UNTUK MAINTENANCE -----
            elseif ($request->tipe === 'Maintenance' && $request->format === 'PDF') {
                
                // Ambil data maintenance urut dari yang paling baru/mendatang
                $maintenance = Maintenance::with(['aset', 'teknisi'])
                                ->orderBy('jadwal', 'desc')
                                ->get();
                
                // Gunakan template laporan.pdf.maintenance
                $pdf = Pdf::loadView('laporan.pdf.maintenance', [
                    'maintenance' => $maintenance,
                    'tanggal'     => now()->format('d F Y'),
                    'pembuat'     => Auth::user()->name
                ])->setPaper('a4', 'landscape');

                $fileName = 'Laporan_Maintenance_' . time() . '.pdf';
                $path = 'laporan/' . $fileName;
                
                Storage::put($path, $pdf->output());
                $laporan->update(['file_path' => $path]);
            }
            // ------------------------------------------------

        } catch (\Exception $e) {
            // Jika ada error saat membuat PDF, hapus record laporan agar tidak ada data palsu
            $laporan->delete();
            return response()->json(['message' => 'Gagal membuat file PDF: ' . $e->getMessage()], 500);
        }

        // Karena kita memanggil via AJAX di view, kembalikan JSON
        return response()->json([
            'message' => "Laporan {$request->tipe} ({$request->format}) berhasil dibuat."
        ]);
    }

    public function download(Laporan $laporan)
    {
        if (! $laporan->file_path || ! Storage::exists($laporan->file_path)) {
            return back()->with('error', 'File laporan belum selesai digenerate atau hilang dari server.');
        }

        // Paksa browser untuk mendownload file
        return Storage::download($laporan->file_path, basename($laporan->file_path));
    }
}