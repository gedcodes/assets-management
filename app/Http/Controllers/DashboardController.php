<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Maintenance;
use App\Models\MasterKondisi;
use App\Models\MutasiAset;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hanya menghitung Total Aset & Maintenance Upcoming
        $stats = [
            'total'       => Aset::aktif()->count(),
            'maintenance' => Maintenance::upcoming()->count(),
        ];

        $recentAset = Aset::aktif()
            ->with(['kategori', 'lokasi', 'kondisi'])
            ->latest()
            ->limit(5)
            ->get();

        $maintenanceUpcoming = Maintenance::upcoming()
            ->with('aset')
            ->limit(5)
            ->get();

        $mutasiTerkini = MutasiAset::with(['aset', 'dariLokasi', 'keLokasi'])
            ->latest('tanggal')
            ->limit(5)
            ->get();

        $perKategori = KategoriAset::withCount([
            'aset' => fn ($q) => $q->aktif(),
        ])->get();

        // Data dinamis ini yang akan kita jadikan Card!
        $perKondisi = MasterKondisi::withCount([
            'aset' => fn ($q) => $q->aktif(),
        ])->orderBy('urutan')->get();

        return view('dashboard.index', compact(
            'stats',
            'recentAset',
            'maintenanceUpcoming',
            'mutasiTerkini',
            'perKategori',
            'perKondisi'
        ));
    }
    // METHOD BARU UNTUK MENANGANI MODAL AJAX
    public function getModalData(Request $request)
    {
        $type = $request->type; // 'total', 'kondisi', atau 'maintenance'
        $id = $request->id;     // ID kondisi (jika ada)

        if ($type === 'maintenance') {
            $data = Maintenance::upcoming()->with('aset')->latest('jadwal')->paginate(10);
            $data->getCollection()->transform(function($m) {
                return [
                    'tipe' => 'maintenance',
                    'aset_nama' => $m->aset->nama ?? '-',
                    'aset_kode' => $m->aset->kode ?? '-',
                    'jenis' => $m->jenis,
                    'jadwal' => $m->jadwal ? $m->jadwal->format('d M Y') : '-',
                    'estimasi' => 'Rp ' . number_format($m->estimasi_biaya, 0, ',', '.')
                ];
            });
            return response()->json($data);
        }

        // Default query untuk Aset (Total & Kondisi)
        $query = Aset::aktif()->with(['kategori', 'lokasi', 'kondisi'])->latest();

        if ($type === 'kondisi' && $id) {
            $query->where('kondisi_id', $id);
        }

        $data = $query->paginate(10);

        // Format data agar mudah dibaca oleh Javascript di Frontend
        $data->getCollection()->transform(function($a) {
            return [
                'tipe'         => 'aset',
                'id'           => $a->id,
                'foto'         => $a->foto ? asset('images/' . $a->foto) : null,
                'kode'         => $a->kode,
                'nama'         => $a->nama,
                'kategori'     => $a->kategori->nama ?? '-',
                'lokasi'       => $a->lokasi->nama ?? '-',
                'kondisi'      => $a->kondisi->label ?? '-',
                'kondisi_kode' => $a->kondisi->kode ?? '-',
            ];
        });

        return response()->json($data);
    }
}

