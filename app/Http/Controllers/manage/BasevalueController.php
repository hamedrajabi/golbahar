<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use App\Models\Basevalue;
use Illuminate\Http\Request;

class BasevalueController extends Controller
{
    use UploadsImages;

    public function edit()
    {
        $basevalue = Basevalue::first();

        return view('manage.basevalue', [
            'basevalue' => $basevalue,
            'images' => $basevalue ? array_filter([$basevalue->image_name]) : [],
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:500',
            'address' => 'nullable|string|max:300',
            'tel' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:100',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $basevalue = Basevalue::first();
        $oldImg = $basevalue->image_name ?? null;

        $images = $this->resolveImages((array) $request->input('images', []), 'basevalue');

        if (! empty($images) && $oldImg && $oldImg !== $images[0]) {
            $this->deleteImage('basevalue', $oldImg);
        }

        $data['image_name'] = $images[0] ?? $oldImg;

        unset($data['images']);

        if ($basevalue) {
            $basevalue->update($data);
        } else {
            Basevalue::create($data);
        }

        return back()->with('success', 'تنظیمات سایت با موفقیت ذخیره شد.');
    }
}
