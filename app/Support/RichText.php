<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

/**
 * Teks berformat sederhana dari halaman Pengaturan Situs (alamat perusahaan).
 *
 * Editor hanya menyediakan tebal, miring, daftar berbutir, dan daftar bernomor.
 * Hasilnya HTML yang dicetak apa adanya di kop dokumen dan halaman publik aset,
 * jadi di sini disaring ketat: hanya tag pada ALLOWED yang lolos, tanpa atribut
 * apa pun. Tag lain dibuang tetapi teksnya dipertahankan; isi <script> dan
 * <style> dibuang seluruhnya.
 *
 * Teks polos tetap diterima: baris barunya menjadi <br> dan karakter khususnya
 * di-escape.
 */
final class RichText
{
    private const ALLOWED = ['p', 'br', 'ul', 'ol', 'li', 'strong', 'em'];

    private const ALIAS = ['b' => 'strong', 'i' => 'em', 'div' => 'p'];

    private const DROPPED = ['script', 'style', 'iframe', 'object', 'embed', 'template', 'noscript'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        // Teks polos: pertahankan pergantian barisnya.
        if (! str_contains($html, '<')) {
            $html = (string) preg_replace('~\R~u', '<br>', $html);
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="utf-8"?><div id="rich-text-root">'.$html.'</div>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING,
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('rich-text-root');

        if ($root === null) {
            return '';
        }

        $clean = self::children($root);

        // Paragraf dan butir kosong yang ditinggalkan editor.
        $clean = (string) preg_replace('~<(p|li)>(\s|<br>)*</\1>~u', '', $clean);
        $clean = (string) preg_replace('~<(ul|ol)>\s*</\1>~u', '', $clean);
        $clean = trim($clean);

        return trim(strip_tags($clean)) === '' ? '' : $clean;
    }

    /**
     * Versi teks polos satu baris, mis. untuk atribut atau meta tag.
     */
    public static function plain(?string $html): string
    {
        $text = (string) preg_replace('~<br\s*/?>|</(p|li|ul|ol)>~i', "\n", self::clean($html));
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $lines = array_filter(
            array_map(fn (string $line): string => trim((string) preg_replace('~\s+~u', ' ', $line)), explode("\n", $text)),
            fn (string $line): bool => $line !== '',
        );

        return implode('; ', $lines);
    }

    private static function children(DOMNode $node): string
    {
        $html = '';

        foreach ($node->childNodes as $child) {
            $html .= self::render($child);
        }

        return $html;
    }

    private static function render(DOMNode $node): string
    {
        if ($node instanceof DOMText) {
            return htmlspecialchars($node->nodeValue ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        if (! $node instanceof DOMElement) {
            return '';
        }

        $tag = strtolower($node->tagName);
        $tag = self::ALIAS[$tag] ?? $tag;

        if (in_array($tag, self::DROPPED, true)) {
            return '';
        }

        if (! in_array($tag, self::ALLOWED, true)) {
            return self::children($node);
        }

        if ($tag === 'br') {
            return '<br>';
        }

        return "<{$tag}>".self::children($node)."</{$tag}>";
    }
}
