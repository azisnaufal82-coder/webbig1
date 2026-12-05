<?php

namespace App\Support;

/**
 * Pembersih HTML sederhana untuk isi materi (ditulis admin, tampil ke semua pengunjung).
 * Hanya tag format teks yang diizinkan; atribut hanya class/href/src/alt/title; skema URL hanya http(s)/mailto/relatif.
 * Mencegah XSS kalau akun admin diretas atau isi disalin dari sumber yang tidak dipercaya.
 */
class HtmlAman
{
    private const TAG = ['p', 'br', 'hr', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'blockquote',
        'a', 'img', 'div', 'span', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'code', 'pre', 'figure', 'figcaption'];

    private const ATRIBUT = ['class', 'href', 'src', 'alt', 'title'];

    public static function bersihkan(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $dom = new \DOMDocument();
        $lama = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><div id="__akar">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($lama);

        $akar = $dom->getElementById('__akar');
        if (! $akar) {
            return e(strip_tags($html));
        }
        static::rapikan($akar);

        $hasil = '';
        foreach ($akar->childNodes as $anak) {
            $hasil .= $dom->saveHTML($anak);
        }

        return $hasil;
    }

    private static function rapikan(\DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $anak) {
            if ($anak instanceof \DOMComment) {
                $node->removeChild($anak);
                continue;
            }
            if (! $anak instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($anak->tagName);
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'svg', 'math'], true)) {
                $node->removeChild($anak); // dibuang beserta isinya
                continue;
            }

            static::rapikan($anak);

            if (! in_array($tag, self::TAG, true)) {
                // Tag tidak dikenal: isinya dipertahankan, tag-nya dilepas.
                while ($anak->firstChild) {
                    $node->insertBefore($anak->firstChild, $anak);
                }
                $node->removeChild($anak);
                continue;
            }

            foreach (iterator_to_array($anak->attributes) as $attr) {
                $nama = strtolower($attr->name);
                $nilai = trim(preg_replace('/[\x00-\x20]+/', '', html_entity_decode($attr->value)));
                $urlBuruk = in_array($nama, ['href', 'src'], true) && preg_match('/^(?!https?:|mailto:|\/|#)[a-z][a-z0-9+.-]*:/i', $nilai);
                if (! in_array($nama, self::ATRIBUT, true) || $urlBuruk) {
                    $anak->removeAttribute($attr->name);
                }
            }
            if ($tag === 'a' && $anak->hasAttribute('href') && preg_match('/^https?:/i', $anak->getAttribute('href'))) {
                $anak->setAttribute('rel', 'noopener noreferrer');
                $anak->setAttribute('target', '_blank');
            }
        }
    }
}
