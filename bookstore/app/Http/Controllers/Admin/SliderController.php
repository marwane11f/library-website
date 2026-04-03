<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\SliderBook;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index()
    {
        $sliderBooks = SliderBook::with('book')
            ->orderBy('order')
            ->get();
        $availableBooks = Book::where('is_active', true)
            ->whereNotIn('id', $sliderBooks->where('book_id', '!=', null)->pluck('book_id'))
            ->orderBy('title')
            ->get();

        return view('admin.slider.index', compact('sliderBooks', 'availableBooks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:book,custom',
        ]);

        $maxOrder = SliderBook::max('order') ?? 0;

        $data = [
            'order' => $maxOrder + 1,
            'is_active' => true,
        ];

        if ($request->type === 'book') {
            $request->validate([
                'book_id' => 'required|exists:books,id',
            ]);
            $data['book_id'] = $request->book_id;
        } else {
            $request->validate([
                'custom_title' => 'required|string|max:255',
                'custom_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'custom_description' => 'nullable|string',
                'custom_link' => 'nullable|url',
            ]);
            
            if ($request->hasFile('custom_image')) {
                $image = $request->file('custom_image');
                $filename = time() . '_slider.' . $image->getClientOriginalExtension();
                $image->move(public_path('storage/slider'), $filename);
                $data['custom_image'] = 'slider/' . $filename;
            }
            
            $data['custom_title'] = $request->custom_title;
            $data['custom_description'] = $request->custom_description;
            $data['custom_link'] = $request->custom_link;
        }

        SliderBook::create($data);

        return redirect()->route('admin.slider.index')
            ->with('success', $request->type === 'book' ? 'Book added to slider!' : 'Custom slide added!');
    }

    public function updateOrder(Request $request)
    {
        $order = $request->order;
        foreach ($order as $index => $id) {
            SliderBook::where('id', $id)->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    public function update(Request $request, SliderBook $slider)
    {
        $data = [];

        if ($request->has('custom_title')) {
            $data['custom_title'] = $request->custom_title;
        }
        if ($request->has('custom_description')) {
            $data['custom_description'] = $request->custom_description;
        }
        if ($request->has('custom_link')) {
            $data['custom_link'] = $request->custom_link;
        }
        if ($request->hasFile('custom_image')) {
            if ($slider->custom_image && file_exists(public_path('storage/' . $slider->custom_image))) {
                unlink(public_path('storage/' . $slider->custom_image));
            }
            $image = $request->file('custom_image');
            $filename = time() . '_slider.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/slider'), $filename);
            $data['custom_image'] = 'slider/' . $filename;
        }

        $slider->update($data);

        return redirect()->route('admin.slider.index')
            ->with('success', 'Slide updated!');
    }

    public function toggleActive(SliderBook $slider)
    {
        $slider->update(['is_active' => !$slider->is_active]);

        return redirect()->route('admin.slider.index')
            ->with('success', $slider->is_active ? 'Slide activated!' : 'Slide deactivated!');
    }

    public function destroy(SliderBook $slider)
    {
        if ($slider->custom_image && file_exists(public_path('storage/' . $slider->custom_image))) {
            unlink(public_path('storage/' . $slider->custom_image));
        }
        $slider->delete();

        return redirect()->route('admin.slider.index')
            ->with('success', 'Slide removed from slider!');
    }
}
