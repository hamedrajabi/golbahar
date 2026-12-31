<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use App\Models\SocialResponsibility;
use Illuminate\Http\Request;

class SocialResponsibilityController extends Controller
{
    use UploadsImages;

    public function edit()
    {
        $social = SocialResponsibility::first();

        return view('manage.social-responsibility', [
            'social' => $social,
            'images' => $social ? array_filter([$social->img]) : [],
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'h2' => 'required|string|max:200',
            'p' => 'required|string|max:3000',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $social = SocialResponsibility::first();
        $oldImg = $social->img ?? null;

        $images = $this->resolveImages((array) $request->input('images', []), 'social');

        if (! empty($images) && $oldImg && $oldImg !== $images[0]) {
            $this->deleteImage('social', $oldImg);
        }

        $data['img'] = $images[0] ?? $oldImg;

        unset($data['images']);

        if ($social) {
            $social->update($data);
        } else {
            SocialResponsibility::create($data);
        }

        return back()->with('success', 'مسئولیت اجتماعی با موفقیت ذخیره شد.');
    }
}
