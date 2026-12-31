<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use App\Models\MainpageHeader;
use Illuminate\Http\Request;

class MainpageHeaderController extends Controller
{
    use UploadsImages;

    public function edit()
    {
        $header = MainpageHeader::first();

        return view('manage.mainpage-header', [
            'header' => $header,
            'images' => $header ? array_filter([$header->main_page_image]) : [],
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'header_1' => 'nullable|string|max:200',
            'p_1' => 'nullable|string|max:200',
            'btn_1' => 'nullable|string|max:200',
            'btn_2' => 'nullable|string|max:200',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $header = MainpageHeader::first();
        $oldImg = $header->main_page_image ?? null;

        $images = $this->resolveImages((array) $request->input('images', []), 'mainpage_header');

        if (! empty($images) && $oldImg && $oldImg !== $images[0]) {
            $this->deleteImage('mainpage_header', $oldImg);
        }

        $data['main_page_image'] = $images[0] ?? $oldImg;

        unset($data['images']);

        if ($header) {
            $header->update($data);
        } else {
            MainpageHeader::create($data);
        }

        return back()->with('success', 'هدر صفحه اصلی با موفقیت ذخیره شد.');
    }
}
