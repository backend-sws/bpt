<?php

namespace App\Support;

class RichText
{
    /**
     * Render stored CKEditor HTML safely while preserving clean paragraphs for legacy plain text.
     */
    public static function render(?string $content): string
    {
        $text = trim((string) $content);
        if ($text === '') {
            return '';
        }

        // Convert plain text (no block HTML tags) into clean paragraphs
        if (! preg_match('/<\s*(p|h[1-6]|ul|ol|blockquote|table|div|br)\b/i', $text)) {
            $paragraphs = preg_split('/\R{2,}/', $text) ?: [$text];
            $html = '';
            foreach ($paragraphs as $paragraph) {
                $escaped = nl2br(e(trim($paragraph)));
                $html .= "<p>{$escaped}</p>\n";
            }

            return $html;
        }

        // Strip unsafe scripts/tags while allowing safe CKEditor semantic markup & images
        $clean = preg_replace('/<\s*(script|style|iframe|object|embed)[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $text) ?? $text;
        $clean = strip_tags($clean, '<p><br><h2><h3><h4><h5><strong><b><em><i><u><s><ul><ol><li><blockquote><a><table><thead><tbody><tr><th><td><figure><figcaption><img>');
        // Remove inline event handlers (on*) and javascript: URIs
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', '$1="#"', $clean) ?? $clean;

        return $clean;
    }
}
