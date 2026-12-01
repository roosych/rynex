<?php

namespace App\Support;

use App\Settings\LocalSettings;
use DOMDocument;
use DOMXPath;

/**
 * Renders admin-managed HTML (services, posts, towns):
 *
 *  - [fee_note]       → sentence with the diagnostic fee from Local SEO settings (nothing while empty)
 *  - [warranty_note]  → sentence with the warranty from Local SEO settings (nothing while empty)
 *  - [photo ...]      → legacy placeholder, always removed
 *
 * FAQ blocks are written in the content as
 *   <div class="faq-item"><h3>Question?</h3><p>Answer…</p></div>
 * They are shown in the theme's FAQ accordion and extracted for FAQPage JSON-LD,
 * so the schema always matches the visible Q&A.
 */
class ContentRenderer
{
    private static int $accordionCount = 0;

    public static function render(?string $html): string
    {
        $html  = (string) $html;
        $local = app(LocalSettings::class);

        $html = str_replace('[fee_note]', filled($local->diagnostic_fee)
            ? e('The diagnostic visit is ' . $local->diagnostic_fee . ' — you get the exact repair price before any work begins.')
            : '', $html);

        $html = str_replace('[warranty_note]', filled($local->warranty)
            ? e('Every repair is covered by our ' . $local->warranty . ' warranty.')
            : '', $html);

        $html = preg_replace('/\[photo\b[^\]]*\]/u', '', $html);

        // TinyMCE may wrap a shortcode in its own paragraph; drop paragraphs left empty.
        $html = preg_replace('#<p>(\s|&nbsp;)*</p>#', '', $html);

        return self::faqAccordion($html);
    }

    /** Turns each run of consecutive .faq-item blocks into the theme's Bootstrap accordion. */
    private static function faqAccordion(string $html): string
    {
        $item = '<div class="faq-item">\s*<h[34][^>]*>(.*?)</h[34]>(.*?)</div>';

        return preg_replace_callback('#(?:' . $item . '\s*)+#s', function ($run) use ($item) {
            $id = 'contentFaq' . (++self::$accordionCount);
            preg_match_all('#' . $item . '#s', $run[0], $items, PREG_SET_ORDER);

            $out = '<div class="faq-accordion page-faq-accordion seo-faq" id="' . $id . '">';
            foreach ($items as $i => [, $question, $answer]) {
                $open = $i === 0;
                $hid  = $id . 'H' . $i;
                $cid  = $id . 'C' . $i;
                $out .= '<div class="accordion-item">'
                    . '<h3 class="accordion-header" id="' . $hid . '">'
                    . '<button class="accordion-button' . ($open ? '' : ' collapsed') . '" type="button" data-bs-toggle="collapse"'
                    . ' data-bs-target="#' . $cid . '" aria-expanded="' . ($open ? 'true' : 'false') . '" aria-controls="' . $cid . '">'
                    . trim($question) . '</button></h3>'
                    . '<div id="' . $cid . '" class="accordion-collapse collapse' . ($open ? ' show' : '') . '"'
                    . ' aria-labelledby="' . $hid . '" data-bs-parent="#' . $id . '">'
                    . '<div class="accordion-body">' . trim($answer) . '</div></div></div>';
            }

            return $out . '</div>';
        }, $html);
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
