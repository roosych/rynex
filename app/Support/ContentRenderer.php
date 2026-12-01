<?php

namespace App\Support;

use App\Settings\LocalSettings;
use DOMDocument;
use DOMXPath;

/**
 * Renders admin-managed HTML (services, posts, towns):
 *
 *  - [fee_note]                → sentence with the diagnostic fee from Local SEO settings
 *  - [warranty_note]           → sentence with the warranty from Local SEO settings
 *  - [photo alt="..."]         → placeholder for a real job photo (until replaced in admin)
 *
 * While a value is missing, admins / local dev see a yellow "TODO:" box and public
 * visitors see nothing, so placeholders never reach Google.
 *
 * FAQ blocks are written in the content as
 *   <div class="faq-item"><h3>Question?</h3><p>Answer…</p></div>
 * and extracted for FAQPage JSON-LD — so the schema always matches the visible Q&A.
 */
class ContentRenderer
{
    public static function render(?string $html): string
    {
        $html  = (string) $html;
        $local = app(LocalSettings::class);

        $html = str_replace('[fee_note]', filled($local->diagnostic_fee)
            ? e('The diagnostic visit is ' . $local->diagnostic_fee . ' — you get the exact repair price before any work begins.')
            : self::todo('TODO: diagnostic fee — set it in Admin → Settings → Local SEO.'), $html);

        $html = str_replace('[warranty_note]', filled($local->warranty)
            ? e('Every repair is covered by our ' . $local->warranty . ' warranty.')
            : self::todo('TODO: warranty terms — set them in Admin → Settings → Local SEO.'), $html);

        $html = preg_replace_callback('/\[photo\s+alt="([^"]*)"\s*\]/u', function ($m) {
            return self::todo('TODO: add real photo/video — suggested alt text: “' . html_entity_decode($m[1]) . '”');
        }, $html);

        // TinyMCE may wrap a shortcode in its own paragraph; drop paragraphs left empty.
        $html = preg_replace('#<p>\s*</p>#', '', $html);

        return $html;
    }

    public static function todo(string $text): string
    {
        if (! LocalSettings::showTodos()) {
            return '';
        }

        return '<div class="seo-todo" role="note">' . e($text) . '</div>';
    }

    /** @return list<array{question:string, answer:string}> */
    public static function faqs(?string $html): array
    {
        if (! $html || ! str_contains($html, 'faq-item')) {
            return [];
        }

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $xpath = new DOMXPath($dom);
        $faqs  = [];

        foreach ($xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " faq-item ")]') as $item) {
            $q = $xpath->query('.//h3|.//h4', $item)->item(0);
            if (! $q) {
                continue;
            }
            $question = trim(preg_replace('/\s+/u', ' ', $q->textContent));

            $answerParts = [];
            foreach ($item->childNodes as $child) {
                if ($child->isSameNode($q)) {
                    continue;
                }
                $answerParts[] = $child->textContent;
            }
            $answer = trim(preg_replace('/\s+/u', ' ', implode(' ', $answerParts)));

            if ($question !== '' && $answer !== '') {
                $faqs[] = ['question' => $question, 'answer' => $answer];
            }
        }

        return $faqs;
    }

    public static function wordCount(?string $html): int
    {
        $text = html_entity_decode(strip_tags(preg_replace('/\[[a-z_]+[^\]]*\]/', ' ', (string) $html)));

        return str_word_count($text);
    }
}
