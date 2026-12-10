<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\MasterKondisi;
use App\Models\User;
use App\Services\DepresiasiService;
use App\Support\QrMatrix;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AsetController extends Controller
{
    public function __construct(private DepresiasiService $depresiasi) {}

    public function index(Request $request)
    {
        $query = Aset::aktif()->with(['kategori', 'lokasi', 'kondisi', 'pic']);

        if ($s = $request->search)   $query->search($s);
        if ($k = $request->kategori) $query->where('kategori_id', $k);
        if ($c = $request->kondisi)  $query->where('kondisi_id', $c);

        $aset     = $query->latest()->paginate(15)->withQueryString();
        $kategori = KategoriAset::orderBy('nama')->get();
        $kondisi  = MasterKondisi::orderBy('urutan')->get();

        return view('aset.index', compact('aset', 'kategori', 'kondisi'));
    }

    public function create()
    {
        return view('aset.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateAset($request);
        $validated['created_by'] = Auth::id();
        
        if (empty($validated['kode'])) {
            $validated['kode'] = 'AST-' . strtoupper(Str::random(6));
        }

        // Handle upload gambar
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Simpan ke public/images
            $file->move(public_path('images'), $filename);
            $validated['foto'] = $filename;
        }

        $aset = Aset::create($validated);
        $this->depresiasi->hitung($aset->load('kategori'));

        return response()->json([
            'message'  => "Aset {$aset->nama} berhasil didaftarkan.",
            'redirect' => route('aset.index'),
        ]);
    }

    public function show(Aset $aset)
    {
        $aset->load([
            'kategori', 'lokasi', 'kondisi', 'pic',
            'mutasi.dariLokasi', 'mutasi.keLokasi',
            'maintenance', 'depresiasi',
        ]);
        
        // Pastikan return-nya ke 'aset.show', bukan 'aset.index'
        return view('aset.show', compact('aset'));
    }

    public function edit(Aset $aset)
    {
        return view('aset.edit', array_merge(['aset' => $aset], $this->formData()));
    }

    public function update(Request $request, Aset $aset)
    {
        $validated = $this->validateAset($request, $aset->id);

        // Handle upload gambar
        if ($request->hasFile('foto')) {
            // Hapus gambar lama jika ada
            if ($aset->foto && File::exists(public_path('images/' . $aset->foto))) {
                File::delete(public_path('images/' . $aset->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $validated['foto'] = $filename;
        }

        $aset->update($validated);

        if ($aset->wasChanged(['nilai_perolehan','nilai_sisa','umur_manfaat','tanggal_perolehan','kategori_id'])) {
            $this->depresiasi->hitung($aset->load('kategori'));
        }

        return response()->json([
            'message'  => "Aset {$aset->nama} berhasil diperbarui.", // Ubah teks agar sesuai konteks update
            'redirect' => route('aset.index'),
        ]);
    }

    public function destroy(Aset $aset)
    {
        if ($aset->mutasi()->exists() || $aset->maintenance()->exists()) {
            return response()->json([
                'message' => 'Aset tidak bisa dihapus karena sudah memiliki riwayat mutasi atau maintenance.'
            ], 400); 
        }

        if ($aset->depresiasi()->exists()) {
            $aset->depresiasi()->delete();
        }

        // Hapus gambar dari folder public/images
        if ($aset->foto && File::exists(public_path('images/' . $aset->foto))) {
            File::delete(public_path('images/' . $aset->foto));
        }

        $nama = $aset->nama;
        $aset->delete();

        return response()->json([
            'message'  => "Aset {$nama} berhasil dihapus permanen.",
        ]);
    }

    public function qr(Aset $aset)
    {
        return view('aset.qr', compact('aset'));
    }

    /**
     * QR Lookup endpoint — dipanggil dari scanner mobile via Ajax
     */
    public function qrLookup(Request $request)
    {
        $kode = $request->get('kode');
        $aset = Aset::aktif()->with(['lokasi', 'kondisi'])
                    ->where('kode', $kode)
                    ->orWhere('qr_code', $kode)
                    ->first();

        if (! $aset) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'  => true,
            'nama'   => $aset->nama,
            'kode'   => $aset->kode,
            'lokasi' => $aset->lokasi?->nama ?? '—',
            'kondisi'=> $aset->kondisi?->label ?? '—',
            'url'    => route('aset.show', $aset),
        ]);
    }
    public function qrBulk(Request $request)
    {
        $ids = array_values(array_filter(explode(',', (string) $request->get('ids'))));
        $aset = Aset::with('lokasi')->whereIn('id', $ids)->get()
            // Urutan stiker mengikuti urutan pilihan di daftar aset.
            ->sortBy(fn (Aset $a) => array_search($a->id, $ids, true))
            ->values();

        if ($aset->isEmpty()) {
            return back()->with('error', 'Tidak ada aset yang dipilih.');
        }

        // Data stiker untuk printer thermal Bluetooth (dicetak di browser).
        $stiker = $aset->map(function (Aset $a): array {
            $url = route('aset.public', $a->kode);

            return [
                'kode'   => $a->kode,
                'nama'   => $a->nama,
                'lokasi' => $a->lokasi?->nama,
                'url'    => $url,
                'qr'     => QrMatrix::rows($url),
            ];
        });

        return view('aset.qr-bulk', compact('aset', 'stiker'));
    }

    // ── Helpers ─────────────────────────────────────────────

    private function formData(): array
    {
        return [
            'kategori' => KategoriAset::orderBy('nama')->get(),
            'lokasi'   => Lokasi::orderBy('nama')->get(),
            'kondisi'  => MasterKondisi::orderBy('urutan')->get(),
            'pics'     => User::where('is_active', true)->orderBy('name')->get(),
        ];
    }

    private function validateAset(Request $request, ?string $ignoreId = null): array
    {
        return $request->validate([
            'kode'              => "nullable|string|max:20|unique:aset,kode,{$ignoreId}",
            'nama'              => 'required|string|max:200',
            'deskripsi'         => 'nullable|string',
            'kategori_id'       => 'required|exists:kategori_aset,id',
            'lokasi_id'         => 'required|exists:lokasi,id',
            'kondisi_id'        => 'required|exists:master_kondisi,id',
            'pic_id'            => 'nullable|exists:users,id',
            'nilai_perolehan'   => 'required|numeric|min:0',
            'nilai_sisa'        => 'nullable|numeric|min:0',
            'tanggal_perolehan' => 'required|date',
            'umur_manfaat'      => 'required|integer|min:1|max:50',
            'nomor_seri'        => 'nullable|string|max:100',
            'merek'             => 'nullable|string|max:100',
            'spesifikasi'       => 'nullable|string',
            'foto'              => 'nullable|image|max:2048',
        ]);
    }
    public function publicShow($kode)
    {
        $aset = Aset::aktif()->where('kode', $kode)->with([
            'kategori', 'lokasi', 'kondisi', 'pic',
            // Ambil mutasi dan urutkan dari yang terbaru
            'mutasi' => function($q) { $q->latest('tanggal'); },
            'mutasi.dariLokasi', 'mutasi.keLokasi',
            // Ambil maintenance dan urutkan dari yang terbaru
            'maintenance' => function($q) { $q->latest('jadwal'); },
            'maintenance.teknisi'
        ])->firstOrFail();

        return view('aset.public', compact('aset'));
    }
}
