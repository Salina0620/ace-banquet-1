<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Aboutus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class AboutusController extends Controller
{
    public function index()
    {
        $abouts = Aboutus::paginate(10);
        return view('admin.about-us.index', compact('abouts'));
    }

    public function create()
    {
        return view('admin.about-us.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // max 2MB
        ]);

        // Store the uploaded file
        $path = $request->file('image')->store('abouts', 'public');

        // Save the record
        Aboutus::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $path,
        ]);

        return redirect()->route('admin.abouts.index')->with('success', 'About Us content created successfully.');
    }

    public function edit(Aboutus $about)
    {
        return view('admin.about-us.edit', compact('about'));
    }

    public function update(Request $request, Aboutus $about)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'description' => 'required|string',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($about->image && Storage::disk('public')->exists($about->image)) {
                Storage::disk('public')->delete($about->image);
            }

            $imagePath = $request->file('image')->store('about', 'public');
            $about->image = $imagePath;
        }

        $about->title = $request->title;
        $about->description = $request->description;
        $about->save();

        return redirect()->route('admin.abouts.index')->with('success', 'About Us content updated successfully.');
    }



    public function destroy($id)
    {
        $about = Aboutus::findOrFail($id);

        // Delete the image file if it exists
        if ($about->image && Storage::disk('public')->exists($about->image)) {
            Storage::disk('public')->delete($about->image);
        }

        // Delete the record
        $about->delete();

        return redirect()->route('admin.abouts.index')->with('success', 'About Us content deleted successfully.');
    }

    public function show()
    {
        $abouts = \App\Models\Aboutus::all()->keyBy('title'); // 'About Us' and 'Our Story'
        return view('aboutus', compact('abouts'));
    }
}
