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

    public function store(QuoteRequest $request)
    {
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

    public function update(Request $request, Quote $quote)
    {
        //
    }

    public function destroy(Quote $quote)
    {
        //
    }
}
