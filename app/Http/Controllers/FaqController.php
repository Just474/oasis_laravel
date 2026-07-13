<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = Faq::all();

        return response()->json($faqs);
    }

    /**
     * Store a newly created resource in storage.
     */

    public function show(Faq $faq)
    {
        return response()->json($faq);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'question' => 'required|max:100|min:5|string',
            'answer' => 'required|min:1|string',
        ]);

        $faq = Faq::create($validatedData);

        return response()->json($faq);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faq $faq)
    {
        $validatedData = $request->validate([
            'question' => 'required|max:100|min:5|string',
            'answer' => 'required|min:1|string',
        ]);

        $faq->update($validatedData);
        return response()->json($faq);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();
        return response()->noContent();
    }
}
