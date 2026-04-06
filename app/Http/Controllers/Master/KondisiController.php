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

        return redirect()
            ->route('master.kondisi.index')
            ->with('success', 'Kondisi berhasil ditambahkan.');
    }

    public function edit(MasterKondisi $kondisi)
    {
        return view('master.kondisi.form', compact('kondisi'));
    }

    public function update(Request $request, MasterKondisi $kondisi)
    {
        $kondisi->update($this->validateKondisi($request, $kondisi->id));

        return redirect()
            ->route('master.kondisi.index')
            ->with('success', 'Kondisi berhasil diperbarui.');
    }

    public function destroy(MasterKondisi $kondisi)
    {
        if ($kondisi->aset()->exists()) {
            return back()->with('error', 'Kondisi tidak bisa dihapus karena masih digunakan oleh aset.');
        }

        $kondisi->delete();

        return redirect()
            ->route('master.kondisi.index')
            ->with('success', 'Kondisi berhasil dihapus.');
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
