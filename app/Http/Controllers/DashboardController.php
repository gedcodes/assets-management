<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Maintenance;
use App\Models\MasterKondisi;
use App\Models\MutasiAset;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'       => Aset::aktif()->count(),
            'baik'        => Aset::aktif()->whereHas('kondisi', fn ($q) => $q->where('kode', 'BAIK'))->count(),
            'rusak'       => Aset::aktif()->whereHas('kondisi', fn ($q) => $q->where('kode', 'RUSAK'))->count(),
            'hilang'      => Aset::aktif()->whereHas('kondisi', fn ($q) => $q->where('kode', 'HILANG'))->count(),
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
}
