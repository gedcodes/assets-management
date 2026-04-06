<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\MasterKondisi;
use App\Models\User;
use App\Services\DepresiasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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

        $aset = Aset::create($validated);
        $this->depresiasi->hitung($aset->load('kategori'));

        return response()->json([
            'message'  => "Aset {$aset->nama} berhasil didaftarkan.",
            'redirect' => route('aset.show', $aset),
        ]);
    }

    public function show(Aset $aset)
    {
        $aset->load([
            'kategori', 'lokasi', 'kondisi', 'pic',
            'mutasi.dariLokasi', 'mutasi.keLokasi',
            'maintenance', 'depresiasi',
        ]);
        return view('aset.show', compact('aset'));
    }

    public function edit(Aset $aset)
    {
        return view('aset.edit', array_merge(['aset' => $aset], $this->formData()));
    }

    public function update(Request $request, Aset $aset)
    {
        $validated = $this->validateAset($request, $aset->id);
        $aset->update($validated);

        if ($aset->wasChanged(['nilai_perolehan','nilai_sisa','umur_manfaat','tanggal_perolehan','kategori_id'])) {
            $this->depresiasi->hitung($aset->load('kategori'));
        }

        return response()->json([
            'message'  => 'Aset berhasil diperbarui.',
            'redirect' => route('aset.show', $aset),
        ]);
    }

    public function destroy(Aset $aset)
    {
        $nama = $aset->nama;
        $aset->update(['is_aktif' => false]);

        return response()->json([
            'message'  => "{$nama} berhasil dinonaktifkan.",
            'redirect' => route('aset.index'),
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
}
