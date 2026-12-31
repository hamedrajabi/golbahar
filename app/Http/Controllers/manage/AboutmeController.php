<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use App\Models\Aboutme;
use Illuminate\Http\Request;

class AboutmeController extends Controller
{
    use UploadsImages;

    public function edit()
    {
        $aboutme = Aboutme::first();

        return view('manage.aboutme', [
            'aboutme' => $aboutme,
            'images' => $aboutme ? array_filter([$aboutme->img]) : [],
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'rights' => 'required|string',
            'lefts' => 'required|string',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $aboutme = Aboutme::first();
        $oldImg = $aboutme->img ?? null;

        $images = $this->resolveImages((array) $request->input('images', []), 'aboutme');

        if (! empty($images) && $oldImg && $oldImg !== $images[0]) {
            $this->deleteImage('aboutme', $oldImg);
        }

        $data['img'] = $images[0] ?? $oldImg;

        unset($data['images']);

        if ($aboutme) {
            $aboutme->update($data);
        } else {
            Aboutme::create($data);
        }

        return back()->with('success', 'درباره ما با موفقیت ذخیره شد.');
    }
}
