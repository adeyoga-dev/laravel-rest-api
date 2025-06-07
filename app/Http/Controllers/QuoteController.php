<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteRequest;
use App\Http\Resources\QuoteResource;
use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index()
    {
        // return QuoteResource::collection(Quote::all()); // Menggunakan QuoteResource untuk mengubah format output
        return QuoteResource::collection(Quote::paginate(5)); // Menggunakan QuoteResource untuk mengubah format output dengan pagination
    }

    // public function store(Request $request) //versi 1
    public function store(QuoteRequest $request) //vers 2 best practice
    {
        //versi 1
        // $data = $request->validate([
        //     'text' => 'required|string|max:100',
        //     'author' => 'required|string|max:100',
        // ]);

        // Quote::create($data);

        // return response()->json([
        //     'message' => 'Quote created successfully',
        //     'data' => $request->all(),
        // ], 201);

        //versi 2 best practice
        return QuoteResource::make(Quote::create($request->validated())); // Menggunakan QuoteResource untuk mengubah format output
    }

    public function show(Quote $quote) // route model binding versi 1
    // public function show($id) // tanpa route model binding versi 2
    {

        // versi 1
        // return response()->json($quote);

        //versi 2
        // $data = Quote::find($id);
        // $data = Quote::find($id);
        // return response()->json($data);

        //versi 2 dioleh dengan resource
        return new QuoteResource($quote); // menggunakan QuoteResource untuk mengubah format output
    }

    // public function update(Request $request, $id) //versi 1
    public function update(QuoteRequest $request, Quote $quote) //versi 2
    {
        //versi 1
        // $data = Quote::find($id);
        // if (!$data) {
        //     return response()->json(['message' => 'Quote not found'], 404);
        // }

        // $data->update($request->validate([
        //     'text' => 'required|string|max:100',
        //     'author' => 'required|string|max:100',
        // ]));

        // return response()->json([
        //     'message' => 'Quote updated successfully',
        //     'data' => $data,
        // ]);

        //versi 2 best practice
        // $quote->update($request->validated()); // Menggunakan QuoteResource untuk mengubah format output
        // return new QuoteResource($quote); // Menggunakan QuoteResource untuk mengubah format output

        //versi 3
        //jika tanpa memakai tap() akan ngembaliin nilau bolean dan bukan objek dari $quote
        //jika pake tap() bisa melakukan update sembari mendapatkan objek $quote
        return new QuoteResource(tap($quote)->update($request->validated()));
    }

    public function destroy(Quote $quote)
    {
        //
    }
}
