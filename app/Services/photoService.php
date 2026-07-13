<?php

namespace App\Services;

use App\Models\Apartment;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

class photoService
{
    public static function createPhotos
    (
        $photos,
        Apartment $apartment,
    )
    {
        Storage::disk('public')->makeDirectory('images/apartments/' . $apartment->id . '/thumb');

        foreach ($photos as $photo) {
            $originalPath = $photo->store('images/apartments/' . $apartment->id , 'public');
            $thumbPath = 'images/apartments/' . $apartment->id . '/thumb/' . basename($originalPath);

            $imageModel = Image::create([
                'path' => $originalPath,
                'thumb_path' => $thumbPath,
                'apartment_id' => $apartment->id
            ]);

            $manager = ImageManager::gd();

            $image = $manager->read(Storage::disk('public')->path($originalPath));
            $thumb = $manager->read(Storage::disk('public')->path($originalPath));

            $image->cover(450,300,'center')->resize(450, 245)->save(quality: 80);
            $thumb->cover(220,217,'center')->resize(220, 188)->save(Storage::disk('public')->path($thumbPath), quality: 80);
        }
    }
}
