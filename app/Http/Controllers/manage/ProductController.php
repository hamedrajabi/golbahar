<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use UploadsImages;

    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        $products = $query->orderBy('order_id')->orderByDesc('id')->paginate(15)->appends($request->query());

        return view('manage.products.index', compact('products'));
    }

    public function create()
    {
        return view('manage.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string|max:5000',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
            'state' => 'nullable|boolean',
            'order_id' => 'nullable|integer',
        ]);

        // Banner is uploaded via Ajax (name arrives in the request) or removed via remove_banner.
        $banner = $this->resolveBanner($request);

        // Images are uploaded beforehand via Ajax; first one is the main image.
        $images = $this->resolveImages((array) $request->input('images', []), 'product');

        if (empty($images)) {
            return back()->withInput()->withErrors(['images' => 'انتخاب حداقل یک تصویر الزامی است.']);
        }

        $data['image_name'] = $images[0];
        $data['image_other'] = $this->imagesToJson($images);
        $data['banner_image'] = $banner !== '' ? $banner : null;
        $data['state'] = $request->boolean('state');
        $data['order_id'] = $data['order_id'] ?? 1;

        unset($data['images']);

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'محصول با موفقیت ایجاد شد.');
    }

    public function edit(Product $product)
    {
        $imageOther = json_decode($product->image_other ?: '[]', true);

        $images = array_values(array_filter(
            array_column($imageOther, 'id')
        ));

        return view('manage.products.edit', compact('product', 'images'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string|max:5000',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
            'state' => 'nullable|boolean',
            'order_id' => 'nullable|integer',
        ]);

        // Banner: replace or remove based on what the Ajax uploader sent.
        $banner = $this->resolveBanner($request);

        if ($banner === '') {
            $this->deleteImage('product', $product->banner_image);
            $data['banner_image'] = null;
        } elseif ($banner !== null && $banner !== $product->banner_image) {
            $this->deleteImage('product', $product->banner_image);
            $data['banner_image'] = $banner;
        }

        $data['state'] = $request->boolean('state');
        $data['order_id'] = $data['order_id'] ?? 1;

        // Rebuild the image set from the ordered list: first image is the main one.
        $images = $this->resolveImages((array) $request->input('images', []), 'product');

        if (empty($images)) {
            return back()->withInput()->withErrors(['images' => 'انتخاب حداقل یک تصویر الزامی است.']);
        }

        // Old file set = image_name + everything stored in image_other.
        $oldImages = array_values(array_unique(array_filter(array_merge(
            [$product->image_name],
            array_column(json_decode($product->image_other ?: '[]', true) ?: [], 'id')
        ))));

        foreach (array_diff($oldImages, $images) as $removed) {
            $this->deleteImage('product', $removed);
        }

        $data['image_name'] = $images[0];
        // image_other holds the full ordered set (the first/main image included).
        $data['image_other'] = $this->imagesToJson($images);

        unset($data['images']);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'محصول با موفقیت ویرایش شد.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage('product', $product->image_name);
        $this->deleteImage('product', $product->banner_image);

        foreach (json_decode($product->image_other ?: '[]', true) as $item) {
            $this->deleteImage('product', $item['id'] ?? null);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'محصول حذف شد.');
    }

    /**
     * Resolve the banner field sent by the Ajax uploader.
     *
     * @return string|null New banner name, '' when the banner was removed,
     *                     or null when nothing changed.
     */
    protected function resolveBanner(Request $request)
    {
        $name = basename((string) $request->input('banner_image', ''));

        if ($name !== '' && is_file(public_path("images/product/{$name}"))) {
            return $name;
        }

        return $request->boolean('remove_banner') ? '' : null;
    }
}
