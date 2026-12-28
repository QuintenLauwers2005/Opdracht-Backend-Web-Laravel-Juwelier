<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Verwerkt geüploade foto's voor ze opgeslagen worden:
 *  - verkleinen tot een redelijke maximale breedte/hoogte (snellere pagina's),
 *  - omzetten naar WebP (veel kleiner dan JPG/PNG bij dezelfde kwaliteit),
 *  - de foto opnieuw opbouwen, waardoor verborgen gegevens (EXIF, zoals de
 *    GPS-locatie en het toestel) en eventuele ingesmokkelde code verdwijnen.
 */
class ImageUploader
{
    public function store(UploadedFile $file, string $directory, int $maxSize = 1600): string
    {
        $image = (new ImageManager(new Driver))->read($file->getRealPath());

        // orient(): foto's van een telefoon rechtop zetten voor de EXIF verdwijnt
        $image->orient()->scaleDown(width: $maxSize, height: $maxSize);

        $path = trim($directory, '/').'/'.Str::random(40).'.webp';

        Storage::disk('public')->put($path, (string) $image->toWebp(quality: 82));

        return $path;
    }
}
