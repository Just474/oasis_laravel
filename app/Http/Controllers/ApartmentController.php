<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use Illuminate\Http\Request;
use App\Services\photoService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Apartment::with('images');

        // Фильтрация по статусу
        $status = $request->query('status'); // "all", "active", "inactive"

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $apartments = $query->get();

        return response()->json($apartments);
    }

    public function apartmentsMap
    (
        Request $request,
    )
    {
        $apartments = Apartment::with('images')->where('is_active',1)->get();

        return response()->json($apartments);
    }

    public function show($id)
    {
        $apartment = Apartment::with('images')->findOrFail($id);

        return response()->json($apartment, 200);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255|unique:apartments',
            'price' => 'required|integer|min:0|max:100000000',
            'address' => 'required|string|max:255',
            'lat' => 'required|numeric|between:-90,90',
            'lon' => 'required|numeric|between:-180,180',
            'area' => 'required|integer|min:1|max:10000',
            'room' => 'required|integer|min:1|max:100',
            'floor' => 'required|integer|min:1|max:15',
            'guest' => 'required|integer|min:1|max:16',
            'description' => 'required|string|min:10|max:5000',



            'photos' => 'required|array|min:3',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,svg,webp|max:4096',
        ]);

        $apartment = Apartment::create([
            'title' => $validatedData['title'],
            'price' => $validatedData['price'],
            'address' => $validatedData['address'],
            'lat' => $validatedData['lat'],
            'lon' => $validatedData['lon'],
            'area' => $validatedData['area'],
            'room' => $validatedData['room'],
            'floor' => $validatedData['floor'],
            'guest' => $validatedData['guest'],
            'description' => $validatedData['description'],

            'slug' => Str::slug($validatedData['title'], '-', 'ru')
        ]);

        try {
            photoService::createPhotos($request->file('photos'), $apartment);
        } catch (\Throwable $e) {
            dd($e->getMessage(), $e->getTraceAsString());
        }

        return response()->json([
            'apartment' => $apartment->load('images')
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:100000000',
            'address' => 'required|string|max:255',
            'lat' => 'required|numeric|between:-90,90',
            'lon' => 'required|numeric|between:-180,180',
            'area' => 'required|integer|min:1|max:10000',
            'room' => 'required|integer|min:1|max:100',
            'floor' => 'required|integer|min:1|max:15',
            'guest' => 'required|integer|min:1|max:16',
            'description' => 'required|string|min:10|max:5000',
        ]);

        $apartment = Apartment::findOrFail($id);

        $apartment->update([
            'title' => $validatedData['title'],
            'price' => $validatedData['price'],
            'address' => $validatedData['address'],
            'lat' => $validatedData['lat'],
            'lon' => $validatedData['lon'],
            'area' => $validatedData['area'],
            'room' => $validatedData['room'],
            'floor' => $validatedData['floor'],
            'guest' => $validatedData['guest'],
            'description' => $validatedData['description'],


            'slug' => Str::slug($validatedData['title'], '-', 'ru')
        ]);

        if ($request->hasFile('photos')) {
            photoService::createPhotos($request->file('photos'), $apartment);
        }

        $apartment->refresh();
        $apartment->load('images');

        return response()->json([
            'apartment' => $apartment->load('images')
        ], 200);
    }

    public function delete($id)
    {
        $apartment = Apartment::findOrFail($id);

        // foreach ($apartment->images as $image) {
        //     Storage::disk('public')->delete($image->path);
        //     Storage::disk('public')->delete($image->thumb_path);
        // }

        $apartment->update([
            'is_active' => !($apartment->is_active),
        ]);

        return response()->noContent();
    }
}