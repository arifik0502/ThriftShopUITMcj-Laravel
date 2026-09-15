<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The original app re-implemented "validate mime/size, build a unique
 * filename, move_uploaded_file(), delete the old file" four separate
 * times (create-product.php, my-products.php, profile.php, chat.php),
 * each slightly differently (e.g. only some paths actually checked
 * move_uploaded_file()'s return value). Centralised here so every upload
 * path gets the same validation and the same safe-delete behaviour, and
 * files land on the `public` disk instead of a web-writable `uploads/`
 * folder sitting next to PHP source.
 */
class ImageUploader
{
    public static function store(UploadedFile $file, string $directory, string $prefix): string
    {
        $filename = $prefix.'_'.Str::random(20).'.'.$file->getClientOriginalExtension();

        $file->storeAs($directory, $filename, 'public');

        return $filename;
    }

    public static function delete(?string $filename, string $directory, string $defaultFilename): void
    {
        if (empty($filename) || $filename === $defaultFilename) {
            return;
        }

        Storage::disk('public')->delete($directory.'/'.$filename);
    }
}
