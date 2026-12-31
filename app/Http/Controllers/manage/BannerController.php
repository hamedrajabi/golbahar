<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use App\Models\Banner;
use App\Models\Product;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    use UploadsImages;

    public function index()
    {
        $banners = Banner::with('product')->latest('id')->paginate(15);

        return view('manage.banners.index', compact('banners'));
    }

    public function create()
    {
        $products = Product::orderBy('title')->get();

        return view('manage.banners.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $images = $this->resolveImages((array) $request->input('images', []), 'banner');

        if (empty($images)) {
            return back()->withInput()->withErrors(['images' => 'انتخاب تصویر الزامی است.']);
        }

        $data['image'] = $images[0];
        $data['product_id'] = $data['product_id'] ?? 0;

        unset($data['images']);

        Banner::create($data);

        return redirect()->route('banners.index')->with('success', 'بنر با موفقیت ایجاد شد.');
    }

    public function edit(Banner $banner)
    {
        $products = Product::orderBy('title')->get();
        $images = array_filter([$banner->image]);

        return view('manage.banners.edit', compact('banner', 'products', 'images'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $images = $this->resolveImages((array) $request->input('images', []), 'banner');

        if (! empty($images)) {
            if ($banner->image && $banner->image !== $images[0]) {
                $this->deleteImage('banner', $banner->image);
            }
            $data['image'] = $images[0];
        }

        $data['product_id'] = $data['product_id'] ?? 0;

        unset($data['images']);

        $banner->update($data);

        return redirect()->route('banners.index')->with('success', 'بنر با موفقیت ویرایش شد.');
    }

    public function destroy(Banner $banner)
    {
        $this->deleteImage('banner', $banner->image);

        $banner->delete();

        return redirect()->route('banners.index')->with('success', 'بنر حذف شد.');
    }
}
