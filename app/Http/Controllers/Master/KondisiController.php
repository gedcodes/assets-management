<?php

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
            'message' => 'Kondisi berhasil ditambahkan.',
            'redirect' => route('master.kondisi.index')
        ]);
    }

    public function edit(MasterKondisi $kondisi)
    {
        return view('master.kondisi.form', compact('kondisi'));
    }

    public function update(Request $request, MasterKondisi $kondisi)
    {
        $kondisi->update($this->validateKondisi($request, $kondisi->id));

        // Kembalikan response JSON
        return response()->json([
            'message' => 'Kondisi berhasil diperbarui.',
            'redirect' => route('master.kondisi.index')
        ]);
    }

    public function destroy(MasterKondisi $kondisi)
    {
        // Cek apakah kondisi masih dipakai oleh aset
        if ($kondisi->aset()->exists()) {
            // Kembalikan response JSON dengan status 400 (Bad Request) agar masuk ke blok 'error' pada AJAX
            return response()->json([
                'message' => 'Kondisi tidak bisa dihapus karena masih digunakan oleh aset.'
            ], 400); 
        }

        $kondisi->delete();

        // Kembalikan response JSON sukses (Otomatis HTTP 200 OK)
        return response()->json([
            'message' => 'Kondisi berhasil dihapus.'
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
