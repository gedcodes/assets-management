<?php

namespace Tests\Unit;

use App\Support\RichText;
use PHPUnit\Framework\TestCase;

class RichTextTest extends TestCase
{
    public function test_daftar_dan_format_sederhana_dipertahankan_tanpa_atribut(): void
    {
        $html = '<ul class="x" onclick="alert(1)"><li><b>Kantor Pusat</b>: Jl. A No. 1</li><li style="color:red">Gudang: Jl. B &amp; C</li></ul>';

        $this->assertSame(
            '<ul><li><strong>Kantor Pusat</strong>: Jl. A No. 1</li><li>Gudang: Jl. B &amp; C</li></ul>',
            RichText::clean($html),
        );
    }

    public function test_tag_berbahaya_dibuang_teksnya_saja_yang_tersisa(): void
    {
        $html = '<p>Alamat <a href="javascript:alert(1)">kami</a><script>alert(1)</script><img src=x onerror=alert(1)></p><iframe src="//x"></iframe>';

        $this->assertSame('<p>Alamat kami</p>', RichText::clean($html));
    }

    public function test_teks_polos_tetap_aman_dan_baris_barunya_dipertahankan(): void
    {
        $this->assertSame('Jl. A &amp; B No. 1<br>Jakarta', RichText::clean("Jl. A & B No. 1\nJakarta"));
        $this->assertSame('', RichText::clean('   '));
        $this->assertSame('', RichText::clean('<p><br></p><ul><li></li></ul>'));
    }

    public function test_baris_div_dari_editor_menjadi_paragraf(): void
    {
        $this->assertSame('<p>Baris satu</p><p>Baris dua</p>', RichText::clean('<div>Baris satu</div><div>Baris dua</div>'));
    }

    public function test_versi_teks_polos_menggabungkan_butir(): void
    {
        $this->assertSame('Jl. A & B; Gudang Jl. C', RichText::plain('<ul><li>Jl. A &amp; B</li><li><strong>Gudang</strong> Jl. C</li></ul>'));
    }
}
