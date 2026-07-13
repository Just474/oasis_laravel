<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApartmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'price' => $this->price,
            'address' => $this->address,
            'lat' => $this->lat,
            'lon' => $this->lon,
            'area' => $this->area,
            'floor' => $this->floor,
            'guest' => $this->guest,
            'room' => $this->room,
            'is_active' => $this->is_active,
            'description' => $this->description,
            'images' => $this->images->map(function ($image) {
                return [
                    'path' => $image->path,
                    'thumb_path' => $image->thumb_path
                ];
            }),
        ];
    }
}
