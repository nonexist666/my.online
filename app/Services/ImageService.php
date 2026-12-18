<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

class ImageService
{
    /**
     * @var list<int>
     */
    public const array WIDTHS = [400, 800, 1600];

    public const int BLUR_WIDTH = 24;

    public const int QUALITY = 82;

    public const int BLUR_QUALITY = 40;

    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = ImageManager::usingDriver(new Driver);
    }

    /**
     * Store an upload as 400/800/1600 webp variants plus a tiny blur placeholder.
     *
     * @return string base path without width suffix or extension (e.g. "templates/abc123")
     */
    public function store(UploadedFile $file, string $directory): string
    {
        $base = trim($directory, '/').'/'.Str::random(24);
        $source = $file->getRealPath();

        foreach (self::WIDTHS as $width) {
            $image = $this->manager->decodePath($source)->scaleDown(width: $width);
            $encoded = $image->encodeUsingFormat(Format::WEBP, quality: self::QUALITY);
            Storage::disk('public')->put($this->variantPath($base, $width), (string) $encoded);
        }

        $blur = $this->manager->decodePath($source)->scaleDown(width: self::BLUR_WIDTH);
        $encoded = $blur->encodeUsingFormat(Format::WEBP, quality: self::BLUR_QUALITY);
        Storage::disk('public')->put($this->blurPath($base), (string) $encoded);

        return $base;
    }

    /**
     * Generate a 1200x630 JPEG from an already stored image variant (for OG/WhatsApp previews).
     *
     * @return string|null the stored destination path on the public disk
     */
    public function generateOg(string $sourceBase, string $destination): ?string
    {
        $sourcePath = $this->variantPath($sourceBase, 1600);

        if (! Storage::disk('public')->exists($sourcePath)) {
            return null;
        }

        $image = $this->manager->decodePath(Storage::disk('public')->path($sourcePath));
        $image->cover(1200, 630);
        $encoded = $image->encodeUsingFormat(Format::JPEG, quality: 80);

        Storage::disk('public')->put($destination, (string) $encoded);

        return $destination;
    }

    public function delete(string $base): void
    {
        foreach (self::WIDTHS as $width) {
            Storage::disk('public')->delete($this->variantPath($base, $width));
        }

        Storage::disk('public')->delete($this->blurPath($base));
    }

    public function variantPath(string $base, int $width): string
    {
        return "{$base}-{$width}.webp";
    }

    public function blurPath(string $base): string
    {
        return "{$base}-blur.webp";
    }
}
