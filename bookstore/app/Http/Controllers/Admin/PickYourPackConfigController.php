<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PickYourPackConfig;
use Illuminate\Http\Request;

class PickYourPackConfigController extends Controller
{
    public function index()
    {
        $configs = PickYourPackConfig::latest()->get();
        return view('admin.pick-your-pack-configs.index', compact('configs'));
    }

    public function create()
    {
        return view('admin.pick-your-pack-configs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'book_count' => 'required|integer|min:1|max:50',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = $request->except(['image', 'banner_image']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/packs'), $imageName);
            $data['image'] = 'uploads/packs/' . $imageName;
        }

        if ($request->hasFile('banner_image')) {
            $banner = $request->file('banner_image');
            $bannerName = time() . '_banner_' . uniqid() . '.' . $banner->getClientOriginalExtension();
            $banner->move(public_path('uploads/packs'), $bannerName);
            $data['banner_image'] = 'uploads/packs/' . $bannerName;
        }

        PickYourPackConfig::create($data);

        return redirect()->route('admin.pick-your-pack-configs.index')
            ->with('success', 'Pack configuration created successfully!');
    }

    public function edit(PickYourPackConfig $pickYourPackConfig)
    {
        return view('admin.pick-your-pack-configs.edit', compact('pickYourPackConfig'));
    }

    public function update(Request $request, PickYourPackConfig $pickYourPackConfig)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'book_count' => 'required|integer|min:1|max:50',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = $request->except(['image', 'banner_image']);

        if ($request->hasFile('image')) {
            if ($pickYourPackConfig->image && file_exists(public_path($pickYourPackConfig->image))) {
                unlink(public_path($pickYourPackConfig->image));
            }
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/packs'), $imageName);
            $data['image'] = 'uploads/packs/' . $imageName;
        }

        if ($request->hasFile('banner_image')) {
            if ($pickYourPackConfig->banner_image && file_exists(public_path($pickYourPackConfig->banner_image))) {
                unlink(public_path($pickYourPackConfig->banner_image));
            }
            $banner = $request->file('banner_image');
            $bannerName = time() . '_banner_' . uniqid() . '.' . $banner->getClientOriginalExtension();
            $banner->move(public_path('uploads/packs'), $bannerName);
            $data['banner_image'] = 'uploads/packs/' . $bannerName;
        }

        $pickYourPackConfig->update($data);

        return redirect()->route('admin.pick-your-pack-configs.index')
            ->with('success', 'Pack configuration updated successfully!');
    }

    public function destroy(PickYourPackConfig $pickYourPackConfig)
    {
        $pickYourPackConfig->delete();

        return redirect()->route('admin.pick-your-pack-configs.index')
            ->with('success', 'Pack configuration deleted successfully!');
    }

    public function deleteImage(Request $request, $id)
    {
        $config = PickYourPackConfig::findOrFail($id);
        
        $imageType = $request->get('type', 'banner_image');
        
        if ($imageType === 'banner_image' && $config->banner_image) {
            if (file_exists(public_path($config->banner_image))) {
                unlink(public_path($config->banner_image));
            }
            $config->banner_image = null;
            $config->save();
        } elseif ($imageType === 'image' && $config->image) {
            if (file_exists(public_path($config->image))) {
                unlink(public_path($config->image));
            }
            $config->image = null;
            $config->save();
        }

        return response()->json(['success' => true]);
    }
}
