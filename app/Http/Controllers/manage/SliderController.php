<?php

namespace App\Http\Controllers\manage;

use App\Http\Controllers\Controller;
use App\Http\Controllers\manage\Concerns\UploadsImages;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    use UploadsImages;

    public function index()
    {
        $sliders = Slider::latest('id')->paginate(15);

        return view('manage.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('manage.sliders.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'link' => 'nullable|string|max:300',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $images = $this->resolveImages((array) $request->input('images', []), 'slider');

        if (empty($images)) {
            return back()->withInput()->withErrors(['images' => 'انتخاب تصویر الزامی است.']);
        }

        $data['image_name'] = $images[0];
        $data['link'] = $data['link'] ?? '';

        unset($data['images']);

        Slider::create($data);

        return redirect()->route('sliders.index')->with('success', 'اسلایدر با موفقیت ایجاد شد.');
    }

    public function edit(Slider $slider)
    {
        $images = array_filter([$slider->image_name]);

        return view('manage.sliders.edit', compact('slider', 'images'));
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'link' => 'nullable|string|max:300',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
        ]);

        $images = $this->resolveImages((array) $request->input('images', []), 'slider');

        if (! empty($images)) {
            if ($slider->image_name && $slider->image_name !== $images[0]) {
                $this->deleteImage('slider', $slider->image_name);
            }
            $data['image_name'] = $images[0];
        }

        $data['link'] = $data['link'] ?? '';

        unset($data['images']);

        $slider->update($data);

        return redirect()->route('sliders.index')->with('success', 'اسلایدر با موفقیت ویرایش شد.');
    }

    public function destroy(Slider $slider)
    {
        $this->deleteImage('slider', $slider->image_name);

        $slider->delete();

        return redirect()->route('sliders.index')->with('success', 'اسلایدر حذف شد.');
    }
}
