<?php

namespace App\Support;

/**
 * Small helper for images stored under /public: existence check and intrinsic
 * dimensions (used for width/height attributes to avoid layout shift), plus the
 * photo's own background colour, read from its top-left corner.
 */
final class PublicImage
{
    /** @var array<string, array{0: int, 1: int}|null> */
    private static array $sizes = [];

    public static function exists(?string $path): bool
    {
        return $path !== null && $path !== '' && is_file(public_path($path));
    }

    /** @return array{0: int, 1: int}|null */
    public static function size(string $path): ?array
    {
        if (! array_key_exists($path, self::$sizes)) {
            $info = self::exists($path) ? @getimagesize(public_path($path)) : false;
            self::$sizes[$path] = $info ? [$info[0], $info[1]] : null;
        }

        return self::$sizes[$path];
    }

    /**
     * The colour of the photo's top-left corner as #rrggbb (its studio background), so a
     * panel around a "contain" photo can match it exactly instead of adding a colour of its own.
     * Cached per file and modification time.
     */
    public static function edgeColor(string $path): ?string
    {
        if (! self::exists($path) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $file = public_path($path);

        return \Illuminate\Support\Facades\Cache::rememberForever(
            'edge-color:'.md5($file.filemtime($file)),
            function () use ($file): ?string {
                $image = @imagecreatefromstring((string) file_get_contents($file));
                if ($image === false) {
                    return null;
                }
                $rgb = imagecolorat($image, 4, 4);
                imagedestroy($image);

                return sprintf('#%02x%02x%02x', ($rgb >> 16) & 255, ($rgb >> 8) & 255, $rgb & 255);
            },
        );
    }
}
