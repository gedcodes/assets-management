<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::withCount('aset')
            ->orderBy('nama')
            ->paginate(20);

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

        // Ubah menjadi response JSON untuk ditangkap AJAX success
        return response()->json([
            'message' => 'Lokasi berhasil ditambahkan.',
            'redirect' => route('master.lokasi.index')
        ]);
    }

    public function edit(Lokasi $lokasi)
    {
        return view('master.lokasi.form', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $lokasi->update($this->validateLokasi($request, $lokasi->id));

        // Ubah menjadi response JSON untuk ditangkap AJAX success
        return response()->json([
            'message' => 'Lokasi berhasil diperbarui.',
            'redirect' => route('master.lokasi.index')
        ]);
    }

    public function destroy(Lokasi $lokasi)
    {
        // Berikan HTTP Status 400 jika gagal agar ditangkap AJAX error
        if ($lokasi->aset()->exists()) {
            return response()->json([
                'message' => 'Lokasi tidak bisa dihapus karena masih digunakan oleh aset.'
            ], 400);
        }

        $lokasi->delete();

        // Berikan HTTP Status 200 (otomatis) jika berhasil
        return response()->json([
            'message' => 'Lokasi berhasil dihapus.'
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
