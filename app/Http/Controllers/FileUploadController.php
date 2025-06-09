<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileUploadController extends Controller
{
    public function fileUpload(Request $request)
    {
        // Validate the request
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', // Adjust validation rules as needed
        ]);

        // Store the file
        $path = $request->file('file')->store('uploads', 'public');

        // Return the file path or any other response you need
        return response()->json(['path' => Storage::url($path)], 200);
    }
}
