<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController
{
    public function delete
    (
        $id
    )
    {
        $image = Image::findOrFail($id);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        return response()->noContent();
    }
}
