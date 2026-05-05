<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Lokasi;
use App\Models\MutasiAset;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MutasiAsetController extends Controller
{
    public function index(Request $request)
    {
        $mutasi = MutasiAset::with(['aset', 'dariLokasi', 'keLokasi', 'pic'])
            ->when($request->aset_id, fn($q, $v) => $q->where('aset_id', $v))
            ->latest('tanggal')
            ->paginate(15)
            ->withQueryString();

        $asetList = Aset::aktif()->orderBy('nama')->get();
        return view('mutasi.index', compact('mutasi', 'asetList'));
    }

    public function create(Request $request)
    {
        $aset         = Aset::aktif()->with('lokasi')->orderBy('nama')->get();
        $lokasi       = Lokasi::orderBy('nama')->get();
        $pics         = User::where('is_active', true)->orderBy('name')->get();
        $selectedAset = $request->aset_id ? Aset::find($request->aset_id) : null;
        return view('mutasi.create', compact('aset', 'lokasi', 'pics', 'selectedAset'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'aset_id'              => 'required|exists:aset,id',
            'dari_lokasi_id'       => 'required|exists:lokasi,id',
            'ke_lokasi_id'         => 'required|exists:lokasi,id|different:dari_lokasi_id',
            'pic_id'               => 'nullable|exists:users,id',
            'jenis_mutasi'         => 'required|in:relokasi,serah_terima,peminjaman,pengembalian',
            'tanggal'              => 'required|date',
            'keterangan'           => 'nullable|string',
            'dokumen_berita_acara' => 'nullable|string|max:255',
        ]);

        $validated['created_by'] = Auth::id();
        $mutasi = MutasiAset::create($validated);

        // Update lokasi aset otomatis
        Aset::find($validated['aset_id'])->update(['lokasi_id' => $validated['ke_lokasi_id']]);

        return response()->json([
            'message'  => 'Mutasi aset berhasil dicatat.',
            'redirect' => route('mutasi.show', $mutasi),
        ]);
    }

    public function show(MutasiAset $mutasi)
    {
        $mutasi->load(['aset', 'dariLokasi', 'keLokasi', 'pic', 'creator']);
        return view('mutasi.show', compact('mutasi'));
    }

    public function destroy(MutasiAset $mutasi)
    {
        $mutasi->delete();
        return response()->json([
            'message'  => 'Catatan mutasi berhasil dihapus.',
            'redirect' => route('mutasi.index'),
        ]);
    }
    public function print(MutasiAset $mutasi)
    {
        // Pastikan relasi data dimuat
        $mutasi->load(['aset', 'dariLokasi', 'keLokasi', 'pic', 'creator']);
        
        // Return ke view khusus print
        return view('mutasi.print', compact('mutasi'));
    }
}
