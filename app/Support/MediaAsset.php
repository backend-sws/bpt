<?php

namespace App\Support;

class MediaAsset
{
    /**
     * Cached image optimization manifest.
     *
     * @var array<string, array<string, int|string>>|null
     */
    private static ?array $manifest = null;

    /**
     * Resolve metadata for a local public image or uploaded media asset.
     *
     * @return array{
     *     src: string,
     *     webp_srcset: ?string,
     *     width: int,
     *     height: int,
     *     preload_webp: ?string,
     * }
     */
    public static function resolve(string $src): array
    {
        $manifest = self::manifest();
        $path = parse_url($src, PHP_URL_PATH) ?: $src;
        $basename = basename($path);

        if (str_contains($path, '/images/') && isset($manifest[$basename])) {
            $entry = $manifest[$basename];
            $fullWebp = asset((string) $entry['webp']);
            $smallWebp = asset((string) $entry['webp_800']);
            $mobileWebp = isset($entry['webp_500']) ? asset((string) $entry['webp_500']) : null;

            $srcset = $mobileWebp
                ? "{$mobileWebp} 500w, {$smallWebp} 800w, {$fullWebp} {$entry['width']}w"
                : "{$smallWebp} 800w, {$fullWebp} {$entry['width']}w";

            return [
                'src' => $src,
                'webp_srcset' => $srcset,
                'width' => (int) $entry['width'],
                'height' => (int) $entry['height'],
                'preload_webp' => $mobileWebp ?: $smallWebp,
            ];
        }

        return [
            'src' => $src,
            'webp_srcset' => null,
            'width' => 1200,
            'height' => 675,
            'preload_webp' => null,
        ];
    }

    /**
     * Load optimized WebP metadata manifest once per request.
     *
     * @return array<string, array<string, int|string>>
     */
    private static function manifest(): array
    {
        if (self::$manifest !== null) {
            return self::$manifest;
        }

        $path = public_path('images/opt/manifest.json');
        if (! is_file($path)) {
            return self::$manifest = [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return self::$manifest = is_array($decoded) ? $decoded : [];
    }
}
