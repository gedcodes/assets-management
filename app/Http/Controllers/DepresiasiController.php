<?php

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
            ->when($request->search,   fn ($q, $s) => $q->search($s))
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori_id', $k))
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

        return back()->with('success', "Depresiasi {$aset->nama} berhasil dihitung ulang.");
    }
}
