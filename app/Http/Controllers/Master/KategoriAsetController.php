<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriAset;
use Illuminate\Http\Request;

class KategoriAsetController extends Controller
{
    public function index()
    {
        $kategori = KategoriAset::withCount('aset')
            ->orderBy('nama')
            ->paginate(20);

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

        return redirect()
            ->route('master.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriAset $kategori)
    {
        return view('master.kategori.form', compact('kategori'));
    }

    public function update(Request $request, KategoriAset $kategori)
    {
        $kategori->update($this->validateKategori($request, $kategori->id));

        return redirect()
            ->route('master.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriAset $kategori)
    {
        if ($kategori->aset()->exists()) {
            // Error JSON untuk AJAX
            return response()->json([
                'message' => 'Kategori tidak bisa dihapus karena masih digunakan oleh aset.'
            ], 400);
        }

        $kategori->delete();

        // Sukses JSON untuk AJAX
        return response()->json([
            'message' => 'Kategori berhasil dihapus.'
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
