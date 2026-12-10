<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RepliesWithJson;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Branding;
use App\Support\LoginBackground;
use App\Support\RichText;
use App\Support\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Pengaturan situs: identitas aplikasi, data perusahaan, logo, dan latar
 * halaman masuk.
 *
 * Kuncinya tetap, hanya nilainya yang bisa diubah: setiap kunci dirujuk
 * langsung oleh tampilan (sidebar, halaman masuk, halaman publik aset, kop
 * berita acara, dan laporan PDF), jadi kunci baru tidak akan muncul di mana pun
 * dan kunci yang hilang akan mengosongkan sesuatu. Karena itu daftar kuncinya
 * ada di sini, bukan dibaca dari isi tabel.
 */
class SettingController extends Controller
{
    use RepliesWithJson;

    /**
     * Kunci teks yang disunting lewat form.
     */
    private const KEYS = [
        'brand.name',
        'brand.short',
        'brand.tagline',
        'contact.address',
        'contact.email',
        'contact.phone',
        'labels.footer_copyright',
    ];

    public function edit(): View
    {
        $stored = Setting::query()->whereIn('key', self::KEYS)->pluck('value', 'key');

        $values = [];

        foreach (self::KEYS as $key) {
            $value = $stored[$key] ?? Settings::DEFAULTS[$key] ?? '';
            data_set($values, $key, is_string($value) ? $value : '');
        }

        return view('admin.settings.edit', [
            // Bersarang (brand.name → values.brand.name), sama dengan nama
            // isian pada form: brand[name].
            'values' => $values,
            'logos' => $this->logos(),
            'loginBackground' => LoginBackground::current(),
            // Mode tersimpan apa adanya, termasuk "image" yang gambarnya belum
            // ada, supaya pilihan di form tidak berubah sendiri.
            'loginMode' => (string) Settings::get('login.bg_mode', 'gradient'),
        ]);
    }

    /**
     * Latar halaman masuk: gradient dua warna, atau gambar yang dilapisi
     * gradient itu. Satu form untuk warna, arah, kepekatan, dan gambarnya.
     */
    public function updateLoginBackground(Request $request): JsonResponse
    {
        $hex = ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'];

        $validated = $request->validate([
            'mode' => ['required', Rule::in(LoginBackground::MODES)],
            'from' => $hex,
            'to' => $hex,
            'angle' => ['required', Rule::in(array_map('strval', array_keys(LoginBackground::ANGLES)))],
            'overlay' => ['required', 'integer', 'min:0', 'max:90'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=1280'],
            'reset_image' => ['boolean'],
        ], [
            'from.regex' => 'Warna harus berformat heksadesimal, mis. #5a67d8.',
            'to.regex' => 'Warna harus berformat heksadesimal, mis. #5a67d8.',
            'image.max' => 'Ukuran gambar latar maksimal 4 MB.',
            'image.mimes' => 'Format gambar latar harus jpg, png, atau webp.',
            'image.dimensions' => 'Lebar gambar latar minimal 1280 piksel agar tidak kabur di layar lebar.',
        ], [
            'mode' => 'jenis latar',
            'from' => 'warna awal',
            'to' => 'warna akhir',
            'angle' => 'arah gradient',
            'overlay' => 'kepekatan lapisan',
            'image' => 'gambar latar',
        ]);

        if ($request->boolean('reset_image')) {
            Branding::reset(Branding::LOGIN_BG);
        } elseif ($request->hasFile('image')) {
            Branding::store(Branding::LOGIN_BG, $request->file('image'));
        }

        if ($validated['mode'] === 'image' && ! Branding::isCustom(Branding::LOGIN_BG)) {
            return $this->fail('Unggah gambar latar lebih dulu, atau pilih jenis latar Gradient.');
        }

        $this->store('login.bg_mode', $validated['mode']);
        $this->store('login.bg_from', strtolower($validated['from']));
        $this->store('login.bg_to', strtolower($validated['to']));
        $this->store('login.bg_angle', (string) $validated['angle']);
        $this->store('login.bg_overlay', (string) $validated['overlay']);

        return $this->ok('Latar halaman masuk tersimpan.', ['background' => LoginBackground::current()]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'brand.name' => ['required', 'string', 'max:120'],
            'brand.short' => ['required', 'string', 'max:20'],
            'brand.tagline' => ['nullable', 'string', 'max:160'],

            // HTML sederhana dari editor (tebal, miring, daftar); disaring
            // App\Support\RichText sebelum disimpan.
            'contact.address' => ['nullable', 'string', 'max:3000'],
            'contact.email' => ['nullable', 'string', 'email:rfc', 'max:190'],
            'contact.phone' => ['nullable', 'string', 'max:40'],

            'labels.footer_copyright' => ['nullable', 'string', 'max:160'],
        ], [], [
            'brand.name' => 'nama perusahaan',
            'brand.short' => 'nama aplikasi',
            'brand.tagline' => 'slogan',
            'contact.address' => 'alamat',
            'contact.email' => 'email',
            'contact.phone' => 'telepon',
            'labels.footer_copyright' => 'teks hak cipta',
        ]);

        foreach (self::KEYS as $key) {
            $value = trim((string) (data_get($validated, $key) ?? ''));

            $this->store($key, $key === 'contact.address' ? RichText::clean($value) : $value);
        }

        return $this->ok('Pengaturan tersimpan.');
    }

    /**
     * Ganti atau kembalikan logo dan ikon. Berkasnya masuk ke
     * public/uploads/branding.
     *
     * SVG sengaja tidak diterima: berkas di folder public dilayani langsung dari
     * origin yang sama, dan SVG bisa memuat skrip.
     */
    public function updateLogo(Request $request): JsonResponse
    {
        $rules = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048', 'dimensions:min_width=120'];

        $request->validate([
            'logo_on_dark' => $rules,
            'logo_on_light' => $rules,
            'favicon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
            'reset_logo_on_dark' => ['boolean'],
            'reset_logo_on_light' => ['boolean'],
            'reset_favicon' => ['boolean'],
        ], [
            'favicon.max' => 'Ukuran ikon maksimal 1 MB.',
            'favicon.mimes' => 'Format ikon harus png, jpg, atau webp.',
            'logo_on_dark.max' => 'Ukuran logo maksimal 2 MB.',
            'logo_on_light.max' => 'Ukuran logo maksimal 2 MB.',
            'logo_on_dark.dimensions' => 'Lebar logo minimal 120 piksel.',
            'logo_on_light.dimensions' => 'Lebar logo minimal 120 piksel.',
            'logo_on_dark.mimes' => 'Format logo harus png, jpg, atau webp.',
            'logo_on_light.mimes' => 'Format logo harus png, jpg, atau webp.',
        ]);

        $changed = false;

        $fields = [
            'logo_on_dark' => Branding::ON_DARK,
            'logo_on_light' => Branding::ON_LIGHT,
            'favicon' => Branding::FAVICON,
        ];

        foreach ($fields as $field => $key) {
            if ($request->boolean("reset_{$field}")) {
                Branding::reset($key);
                $changed = true;
            } elseif ($request->hasFile($field)) {
                Branding::store($key, $request->file($field));
                $changed = true;
            }
        }

        return $this->ok(
            $changed ? 'Logo dan ikon diperbarui.' : 'Tidak ada logo atau ikon yang diubah.',
            ['changed' => $changed, 'logos' => $this->logos()],
        );
    }

    /**
     * @return array<string, array{url: string|null, custom: bool}>
     */
    private function logos(): array
    {
        return [
            'onDark' => ['url' => Branding::url(Branding::ON_DARK), 'custom' => Branding::isCustom(Branding::ON_DARK)],
            'onLight' => ['url' => Branding::url(Branding::ON_LIGHT), 'custom' => Branding::isCustom(Branding::ON_LIGHT)],
            'favicon' => ['url' => Branding::faviconUrl(), 'custom' => Branding::isCustom(Branding::FAVICON)],
        ];
    }

    /**
     * Lewat model, bukan query builder, supaya observer cache ikut berjalan dan
     * perubahan langsung terlihat.
     */
    private function store(string $key, mixed $value): void
    {
        Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
