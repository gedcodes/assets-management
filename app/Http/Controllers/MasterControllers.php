<?php

// ============================================================
//  app/Http/Controllers/Master/KategoriAsetController.php
// ============================================================

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriAset;
use Illuminate\Http\Request;

class KategoriAsetController extends Controller
{
    public function index()
    {
        $kategori = KategoriAset::withCount('aset')->orderBy('nama')->paginate(20);
        return view('master.kategori.index', compact('kategori'));
    }

    public function create()
    {
        $kategori = new KategoriAset;
        return view('master.kategori.form', compact('kategori'));
    }

    public function store(Request $request)
    {
        KategoriAset::create($this->validateKategori($request));
        return response()->json([
            'message'  => 'Kategori berhasil ditambahkan.',
            'redirect' => route('master.kategori.index'),
        ]);
    }

    public function edit(KategoriAset $kategori)
    {
        return view('master.kategori.form', compact('kategori'));
    }

    public function update(Request $request, KategoriAset $kategori)
    {
        $kategori->update($this->validateKategori($request, $kategori->id));
        return response()->json([
            'message'  => 'Kategori berhasil diperbarui.',
            'redirect' => route('master.kategori.index'),
        ]);
    }

    public function destroy(KategoriAset $kategori)
    {
        if ($kategori->aset()->exists()) {
            return response()->json(['message' => 'Kategori tidak bisa dihapus karena masih digunakan oleh aset.'], 422);
        }
        $kategori->delete();
        return response()->json([
            'message'  => 'Kategori berhasil dihapus.',
            'redirect' => route('master.kategori.index'),
        ]);
    }

    private function validateKategori(Request $request, ?string $ignoreId = null): array
    {
        return $request->validate([
            'kode'              => "required|string|max:10|unique:kategori_aset,kode,{$ignoreId}",
            'nama'              => 'required|string|max:100',
            'metode_depresiasi' => 'required|in:garis_lurus,saldo_menurun',
            'tarif_depresiasi'  => 'required|numeric|min:1|max:100',
            'keterangan'        => 'nullable|string',
        ]);
    }
}


// ============================================================
//  app/Http/Controllers/Master/LokasiController.php
// ============================================================

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::withCount('aset')->orderBy('nama')->paginate(20);
        return view('master.lokasi.index', compact('lokasi'));
    }

    public function create()
    {
        $lokasi = new Lokasi;
        return view('master.lokasi.form', compact('lokasi'));
    }

    public function store(Request $request)
    {
        Lokasi::create($this->validateLokasi($request));
        return response()->json([
            'message'  => 'Lokasi berhasil ditambahkan.',
            'redirect' => route('master.lokasi.index'),
        ]);
    }

    public function edit(Lokasi $lokasi)
    {
        return view('master.lokasi.form', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $lokasi->update($this->validateLokasi($request, $lokasi->id));
        return response()->json([
            'message'  => 'Lokasi berhasil diperbarui.',
            'redirect' => route('master.lokasi.index'),
        ]);
    }

    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->aset()->exists()) {
            return response()->json(['message' => 'Lokasi tidak bisa dihapus karena masih digunakan.'], 422);
        }
        $lokasi->delete();
        return response()->json([
            'message'  => 'Lokasi berhasil dihapus.',
            'redirect' => route('master.lokasi.index'),
        ]);
    }

    private function validateLokasi(Request $request, ?string $ignoreId = null): array
    {
        return $request->validate([
            'kode'    => "required|string|max:10|unique:lokasi,kode,{$ignoreId}",
            'nama'    => 'required|string|max:150',
            'gedung'  => 'nullable|string|max:100',
            'lantai'  => 'nullable|string|max:50',
            'ruangan' => 'nullable|string|max:100',
            'alamat'  => 'nullable|string',
        ]);
    }
}


// ============================================================
//  app/Http/Controllers/Master/KondisiController.php
// ============================================================

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\MasterKondisi;
use Illuminate\Http\Request;

class KondisiController extends Controller
{
    public function index()
    {
        $kondisi = MasterKondisi::orderBy('urutan')->get();
        return view('master.kondisi.index', compact('kondisi'));
    }

    public function create()
    {
        $kondisi = new MasterKondisi;
        return view('master.kondisi.form', compact('kondisi'));
    }

    public function store(Request $request)
    {
        MasterKondisi::create($this->validateKondisi($request));
        return response()->json([
            'message'  => 'Kondisi berhasil ditambahkan.',
            'redirect' => route('master.kondisi.index'),
        ]);
    }

    public function edit(MasterKondisi $kondisi)
    {
        return view('master.kondisi.form', compact('kondisi'));
    }

    public function update(Request $request, MasterKondisi $kondisi)
    {
        $kondisi->update($this->validateKondisi($request, $kondisi->id));
        return response()->json([
            'message'  => 'Kondisi berhasil diperbarui.',
            'redirect' => route('master.kondisi.index'),
        ]);
    }

    public function destroy(MasterKondisi $kondisi)
    {
        if ($kondisi->aset()->exists()) {
            return response()->json(['message' => 'Kondisi masih digunakan oleh aset.'], 422);
        }
        $kondisi->delete();
        return response()->json([
            'message'  => 'Kondisi berhasil dihapus.',
            'redirect' => route('master.kondisi.index'),
        ]);
    }

    private function validateKondisi(Request $request, ?string $ignoreId = null): array
    {
        return $request->validate([
            'kode'   => "required|string|max:10|unique:master_kondisi,kode,{$ignoreId}",
            'label'  => 'required|string|max:50',
            'warna'  => 'required|string|max:30',
            'urutan' => 'required|integer|min:0',
        ]);
    }
}
