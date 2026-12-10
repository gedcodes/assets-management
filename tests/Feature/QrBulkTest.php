<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\MasterKondisi;
use App\Models\User;
use App\Support\QrMatrix;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrBulkTest extends TestCase
{
    use RefreshDatabase;

    private function aset(string $kode, string $nama, Lokasi $lokasi): Aset
    {
        $kategori = KategoriAset::firstOrCreate(['kode' => 'ELK'], ['nama' => 'Elektronik', 'metode_depresiasi' => 'garis_lurus', 'tarif_depresiasi' => 25]);
        $kondisi = MasterKondisi::firstOrCreate(['kode' => 'BAIK'], ['label' => 'Baik', 'warna' => 'bg-success', 'urutan' => 1]);

        return Aset::create([
            'kode' => $kode,
            'nama' => $nama,
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'kondisi_id' => $kondisi->id,
            'nilai_perolehan' => 1000000,
            'nilai_sisa' => 0,
            'tanggal_perolehan' => now()->subYear()->toDateString(),
            'umur_manfaat' => 4,
        ]);
    }

    public function test_halaman_memuat_data_stiker_untuk_printer_bluetooth_sesuai_urutan_pilihan(): void
    {
        $lokasi = Lokasi::create(['kode' => 'L1', 'nama' => 'Gudang Utama']);
        $a = $this->aset('AST-AAA111', 'Forklift', $lokasi);
        $b = $this->aset('AST-BBB222', 'Laptop "Kantor"', $lokasi);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('aset.qr-bulk', ['ids' => $b->id.','.$a->id]))
            ->assertOk()
            ->assertSee('js/sima-escpos.js', false)
            ->assertSee('js/sima-printer.js', false)
            ->assertSee('Cetak ke Printer Bluetooth');

        $stiker = $response->viewData('stiker')->all();

        $this->assertSame(['AST-BBB222', 'AST-AAA111'], array_column($stiker, 'kode'));
        $this->assertSame('Gudang Utama', $stiker[0]['lokasi']);
        $this->assertSame(route('aset.public', 'AST-BBB222'), $stiker[0]['url']);
        $this->assertSame(QrMatrix::rows($stiker[0]['url']), $stiker[0]['qr']);
    }

    public function test_tanpa_aset_terpilih_kembali_dengan_pesan(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('aset.index'))
            ->get(route('aset.qr-bulk', ['ids' => '']))
            ->assertRedirect(route('aset.index'))
            ->assertSessionHas('error');
    }

    public function test_matriks_qr_persegi_berpola_penentu_posisi(): void
    {
        $rows = QrMatrix::rows('http://localhost/aset-info/AST-AAA111');
        $n = count($rows);

        // Versi QR: 21 + 4(v-1) modul per sisi.
        $this->assertSame(0, ($n - 21) % 4);
        foreach ($rows as $row) {
            $this->assertMatchesRegularExpression('/^[01]+$/', $row);
            $this->assertSame($n, strlen($row));
        }

        // Pola penentu posisi 7x7 di tiga sudut.
        $finder = ['1111111', '1000001', '1011101', '1011101', '1011101', '1000001', '1111111'];
        for ($i = 0; $i < 7; $i++) {
            $this->assertSame($finder[$i], substr($rows[$i], 0, 7));
            $this->assertSame($finder[$i], substr($rows[$i], $n - 7));
            $this->assertSame($finder[$i], substr($rows[$n - 7 + $i], 0, 7));
        }
    }
}
