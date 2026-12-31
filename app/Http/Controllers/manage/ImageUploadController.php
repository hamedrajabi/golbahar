<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use Illuminate\Http\Request;

class ImageUploadController extends Controller
{
    use UploadsImages;

    public function store(Request $request)
    {
        $data = $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,webp,gif|max:4096',
            'folder' => 'required|in:product,article,slider,banner,basevalue,aboutme,social,mainpage_header',
        ]);

        $name = $this->uploadImage($request->file('file'), $data['folder']);

        if (! $name) {
            return response()->json(['message' => 'ذخیره تصویر ناموفق بود.'], 422);
        }

        return response()->json([
            'name' => $name,
            'url' => asset('images/' . $data['folder'] . '/' . $name),
        ]);
    }

    public function destroy(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'folder' => 'required|in:product,article,slider,banner,basevalue,aboutme,social,mainpage_header',
        ]);

        $this->deleteImage($data['folder'], $data['name']);

        return response()->json(['ok' => true]);
    }
}
