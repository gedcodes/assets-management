<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\MasterKondisi;
use App\Models\Setting;
use App\Models\User;
use App\Support\Branding;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
        Storage::fake('local');

        $this->admin = User::factory()->superadmin()->create();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_replace_recursive([
            'brand' => [
                'name' => 'PT. Contoh Makmur',
                'short' => 'ASETKU',
                'tagline' => 'Aset tertata, kerja lancar',
            ],
            'contact' => [
                'address' => 'Jl. Contoh No. 1, Jakarta',
                'email' => 'aset@contoh.test',
                'phone' => '+62 21 000 000',
            ],
            'labels' => [
                'footer_copyright' => '',
            ],
        ], $overrides);
    }

    /* ------------------------------------------------------------ Akses */

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get(route('settings.edit'))->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('settings.edit'))->assertForbidden();
        $this->putJson(route('settings.update'), $this->payload())->assertForbidden();
        $this->postJson(route('settings.logo.update'), [])->assertForbidden();
    }

    public function test_menu_pengaturan_hanya_tampil_untuk_superadmin(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertDontSee(route('settings.edit'));

        $this->actingAs($this->admin)
            ->get(route('dashboard'))
            ->assertSee(route('settings.edit'));
    }

    /* ---------------------------------------------------------- Halaman */

    public function test_halaman_memakai_nilai_bawaan_sebelum_ada_yang_disimpan(): void
    {
        $this->actingAs($this->admin)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertViewHas('values', fn (array $values): bool => $values['brand']['short'] === 'SIMA'
                && $values['brand']['name'] === Settings::DEFAULTS['brand.name']
                && $values['contact']['phone'] === '')
            ->assertViewHas('logos', fn (array $logos): bool => $logos['onLight']['custom'] === false
                && $logos['onLight']['url'] === null
                && $logos['favicon']['url'] === '/favicon.ico');
    }

    public function test_halaman_memuat_nilai_tersimpan(): void
    {
        Setting::create(['key' => 'brand.name', 'value' => 'PT. Lama']);

        $this->actingAs($this->admin)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertSee('value="PT. Lama"', false);
    }

    /* --------------------------------------------------------- Simpan */

    public function test_pengaturan_tersimpan_dan_langsung_terlihat(): void
    {
        $this->actingAs($this->admin);

        // Mengisi cache lebih dulu, supaya terbukti penyimpanan membatalkannya.
        $this->get(route('dashboard'))->assertSee('SIMA');

        $this->putJson(route('settings.update'), $this->payload())
            ->assertOk()
            ->assertJson(['status' => true, 'message' => 'Pengaturan tersimpan.']);

        $this->assertSame('ASETKU', Setting::find('brand.short')->value);

        $this->get(route('dashboard'))
            ->assertSee('<title>Dashboard — ASETKU</title>', false)
            ->assertSee('PT. Contoh Makmur');
    }

    public function test_validasi_isian_wajib_dan_email(): void
    {
        $this->actingAs($this->admin)
            ->putJson(route('settings.update'), $this->payload([
                'brand' => ['name' => '', 'short' => ''],
                'contact' => ['email' => 'bukan-email'],
            ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['brand.name', 'brand.short', 'contact.email']);

        $this->assertSame(0, Setting::count());
    }

    public function test_alamat_berformat_disaring_saat_disimpan(): void
    {
        $this->actingAs($this->admin)
            ->putJson(route('settings.update'), $this->payload([
                'contact' => [
                    'address' => '<ul><li onclick="x()">Kantor Pusat: Jl. A</li><li>Gudang: Jl. B<script>alert(1)</script></li></ul>',
                ],
            ]))
            ->assertOk();

        $this->assertSame(
            '<ul><li>Kantor Pusat: Jl. A</li><li>Gudang: Jl. B</li></ul>',
            Setting::find('contact.address')->value,
        );
    }

    public function test_teks_hak_cipta_bawaan_dan_buatan_admin(): void
    {
        $year = (string) now()->year;

        $this->get(route('login'))->assertSee('© '.$year.' '.Settings::DEFAULTS['brand.name']);

        $this->actingAs($this->admin)
            ->putJson(route('settings.update'), $this->payload([
                'labels' => ['footer_copyright' => 'Hak cipta :year Grup Contoh'],
            ]))
            ->assertOk();

        auth()->logout();

        $this->get(route('login'))
            ->assertSee('Hak cipta '.$year.' Grup Contoh')
            ->assertSee('ASETKU')
            ->assertSee('Aset tertata, kerja lancar');
    }

    /* ----------------------------------------------------------- Logo */

    public function test_logo_dan_ikon_bisa_diunggah_lalu_dikembalikan(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('settings.logo.update'), [
            'logo_on_light' => UploadedFile::fake()->image('logo.png', 600, 150),
            'favicon' => UploadedFile::fake()->image('ikon.png', 64, 64),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJson(['changed' => true]);

        $path = Setting::find(Branding::ON_LIGHT)->value;
        Storage::disk('uploads')->assertExists($path);

        $this->assertSame('/uploads/'.$path, Branding::url(Branding::ON_LIGHT));
        $this->assertStringStartsWith('/uploads/branding/', Branding::faviconUrl());

        // Logo menggantikan lambang bawaan di sidebar dan halaman masuk.
        $this->get(route('dashboard'))->assertSee('src="/uploads/'.$path.'"', false);

        $this->post(route('settings.logo.update'), ['reset_logo_on_light' => '1'], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJson(['changed' => true]);

        Storage::disk('uploads')->assertMissing($path);
        $this->assertNull(Setting::find(Branding::ON_LIGHT));
        $this->assertNull(Branding::url(Branding::ON_LIGHT));
    }

    public function test_svg_dan_logo_terlalu_kecil_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->post(route('settings.logo.update'), [
                'logo_on_dark' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml'),
                'logo_on_light' => UploadedFile::fake()->image('kecil.png', 80, 40),
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['logo_on_dark', 'logo_on_light']);

        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_tanpa_berkas_tidak_ada_yang_berubah(): void
    {
        $this->actingAs($this->admin)
            ->postJson(route('settings.logo.update'), [])
            ->assertOk()
            ->assertJson(['changed' => false]);
    }

    /* ------------------------------------------ Latar halaman masuk */

    public function test_halaman_masuk_memakai_gradient_bawaan(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('background: linear-gradient(135deg, #eef1fc, #c7cff5)', false)
            ->assertDontSee('class="login-dark"', false);
    }

    public function test_gradient_gelap_tersimpan_dan_teks_menjadi_terang(): void
    {
        $this->actingAs($this->admin)
            ->postJson(route('settings.login-background.update'), [
                'mode' => 'gradient', 'from' => '#0F172A', 'to' => '#334155', 'angle' => '180', 'overlay' => 60,
            ])
            ->assertOk()
            ->assertJsonPath('background.dark', true);

        $this->assertSame('#0f172a', Setting::find('login.bg_from')->value);

        auth()->logout();

        $this->get(route('login'))
            ->assertSee('background: linear-gradient(180deg, #0f172a, #334155)', false)
            ->assertSee('class="login-dark"', false);
    }

    public function test_halaman_masuk_berlatar_gelap_memakai_logo_latar_gelap(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('settings.logo.update'), [
            'logo_on_light' => UploadedFile::fake()->image('terang.png', 600, 150),
            'logo_on_dark' => UploadedFile::fake()->image('gelap.png', 600, 150),
        ], ['Accept' => 'application/json'])->assertOk();

        $this->postJson(route('settings.login-background.update'), [
            'mode' => 'gradient', 'from' => '#0f172a', 'to' => '#1e293b', 'angle' => '135', 'overlay' => 60,
        ])->assertOk();

        auth()->logout();

        $this->get(route('login'))
            ->assertSee('src="'.Branding::url(Branding::ON_DARK).'"', false)
            ->assertDontSee('src="'.Branding::url(Branding::ON_LIGHT).'"', false);
    }

    public function test_warna_dan_arah_tidak_sah_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->postJson(route('settings.login-background.update'), [
                'mode' => 'pelangi', 'from' => 'red', 'to' => '#12345', 'angle' => '33', 'overlay' => 120,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['mode', 'from', 'to', 'angle', 'overlay']);

        $this->assertNull(Setting::find('login.bg_from'));
    }

    public function test_mode_gambar_butuh_gambar(): void
    {
        $this->actingAs($this->admin)
            ->postJson(route('settings.login-background.update'), [
                'mode' => 'image', 'from' => '#000000', 'to' => '#111111', 'angle' => '135', 'overlay' => 50,
            ])
            ->assertStatus(422)
            ->assertJson(['status' => false]);

        $this->assertNull(Setting::find('login.bg_mode'));
    }

    public function test_gambar_latar_dilapisi_gradient_lalu_bisa_dihapus(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('settings.login-background.update'), [
            'mode' => 'image', 'from' => '#5a67d8', 'to' => '#805ad5', 'angle' => '135', 'overlay' => 40,
            'image' => UploadedFile::fake()->image('latar.jpg', 1920, 1080),
        ], ['Accept' => 'application/json'])->assertOk();

        $url = Branding::url(Branding::LOGIN_BG);
        $this->assertNotNull($url);

        auth()->logout();

        $this->get(route('login'))->assertSee(
            e('background: linear-gradient(135deg, rgba(90, 103, 216, 0.4), rgba(128, 90, 213, 0.4)), url("'.$url.'") center / cover no-repeat'),
            false,
        );

        $this->actingAs($this->admin)
            ->postJson(route('settings.login-background.update'), [
                'mode' => 'gradient', 'from' => '#5a67d8', 'to' => '#805ad5', 'angle' => '135', 'overlay' => 40, 'reset_image' => true,
            ])
            ->assertOk();

        $this->assertNull(Branding::url(Branding::LOGIN_BG));
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_gambar_latar_terlalu_kecil_ditolak(): void
    {
        $this->actingAs($this->admin)
            ->post(route('settings.login-background.update'), [
                'mode' => 'image', 'from' => '#000000', 'to' => '#111111', 'angle' => '135', 'overlay' => 50,
                'image' => UploadedFile::fake()->image('kecil.jpg', 800, 600),
            ], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['image']);
    }

    public function test_nilai_rusak_di_database_tidak_bocor_ke_atribut_style(): void
    {
        Setting::create(['key' => 'login.bg_from', 'value' => 'red;} body{display:none']);
        Setting::create(['key' => 'login.bg_angle', 'value' => '1; color:red']);

        $this->get(route('login'))
            ->assertSee('background: linear-gradient(135deg, #eef1fc, #c7cff5)', false)
            ->assertDontSee('display:none', false);
    }

    /* ------------------------------------------- Tempat pemakaian lain */

    public function test_halaman_publik_aset_memakai_identitas_dan_kontak(): void
    {
        $this->actingAs($this->admin)->putJson(route('settings.update'), $this->payload())->assertOk();
        auth()->logout();

        $aset = $this->makeAset();

        $this->get(route('aset.public', $aset->kode))
            ->assertOk()
            ->assertSee('PT. Contoh Makmur')
            ->assertSee('Aset tertata, kerja lancar')
            ->assertSee('aset@contoh.test')
            ->assertSee('+62 21 000 000')
            ->assertDontSee('Aset Tracker System');
    }

    public function test_kop_berita_acara_mutasi_memakai_data_perusahaan(): void
    {
        $this->actingAs($this->admin)->putJson(route('settings.update'), $this->payload())->assertOk();

        $aset = $this->makeAset();
        $tujuan = Lokasi::create(['kode' => 'L2', 'nama' => 'Gudang']);

        $this->postJson(route('mutasi.store'), [
            'aset_id' => $aset->id,
            'dari_lokasi_id' => $aset->lokasi_id,
            'ke_lokasi_id' => $tujuan->id,
            'jenis_mutasi' => 'relokasi',
            'tanggal' => now()->toDateString(),
        ])->assertOk();

        $mutasi = \App\Models\MutasiAset::sole();

        $this->get(route('mutasi.print', $mutasi))
            ->assertOk()
            ->assertSee('PT. Contoh Makmur')
            ->assertSee('Jl. Contoh No. 1, Jakarta')
            ->assertSee('Telp: +62 21 000 000')
            ->assertDontSee('NAMA PERUSAHAAN / INSTANSI ANDA');
    }

    public function test_laporan_pdf_tetap_terbentuk_dengan_logo_unggahan(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('settings.logo.update'), [
            'logo_on_light' => UploadedFile::fake()->image('logo.png', 600, 150),
        ], ['Accept' => 'application/json'])->assertOk();

        $this->makeAset();

        $this->postJson(route('laporan.export'), ['tipe' => 'Inventaris', 'format' => 'PDF'])->assertOk();

        $laporan = \App\Models\Laporan::sole();
        Storage::disk('local')->assertExists($laporan->file_path);
        $pdf = Storage::disk('local')->get($laporan->file_path);
        $this->assertStringStartsWith('%PDF', $pdf);
        // Logo ikut tertanam sebagai gambar, bukan hilang diam-diam karena
        // dompdf tidak bisa membaca berkasnya.
        $this->assertStringContainsString('/Subtype /Image', $pdf);
    }

    private function makeAset(): Aset
    {
        $kategori = KategoriAset::create(['kode' => 'ELK', 'nama' => 'Elektronik', 'metode_depresiasi' => 'garis_lurus', 'tarif_depresiasi' => 25]);
        $lokasi = Lokasi::create(['kode' => 'L1', 'nama' => 'Kantor']);
        $kondisi = MasterKondisi::create(['kode' => 'BAIK', 'label' => 'Baik', 'warna' => 'bg-success', 'urutan' => 1]);

        return Aset::create([
            'kode' => 'AST-TEST01',
            'nama' => 'Laptop Uji',
            'kategori_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'kondisi_id' => $kondisi->id,
            'nilai_perolehan' => 10000000,
            'nilai_sisa' => 0,
            'tanggal_perolehan' => now()->subYear()->toDateString(),
            'umur_manfaat' => 4,
        ]);
    }
}
