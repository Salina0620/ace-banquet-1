<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ExperienceSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExperienceSectionController extends Controller
{
    // Show all experience sections (if you want multiple)
    public function index()
    {
        $experiences = ExperienceSection::all();
        return view('admin.experience.index', compact('experiences'));
    }

    // Show form to create a new experience section
    public function create()
    {
        return view('admin.experience.create');
    }

    // Store new experience section
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
            'heading' => 'required|string|max:255',
            'paragraph1' => 'required|string',
            'paragraph2' => 'required|string',
            'experience_years' => 'required|string|max:50',
            'events_hosted' => 'required|string|max:50',
            'event_space' => 'required|string|max:50',
            'guest_capacity' => 'required|string|max:50',
        ]);

        // Upload image
        $imagePath = $request->file('image')->store('experience_images', 'public');

        ExperienceSection::create([
            'image' => $imagePath,
            'heading' => $request->heading,
            'paragraph1' => $request->paragraph1,
            'paragraph2' => $request->paragraph2,
            'experience_years' => $request->experience_years,
            'events_hosted' => $request->events_hosted,
            'event_space' => $request->event_space,
            'guest_capacity' => $request->guest_capacity,
        ]);

        return redirect()->route('admin.experience.index')->with('success', 'Experience section created successfully.');
    }

    // Show form to edit an experience section
    public function edit(ExperienceSection $experience)
    {
        return view('admin.experience.edit', compact('experience'));
    }

    // Update an experience section
    public function update(Request $request, ExperienceSection $experience)
    {
        $request->validate([
            'image' => 'nullable|image|max:2048',
            'heading' => 'required|string|max:255',
            'paragraph1' => 'required|string',
            'paragraph2' => 'required|string',
            'experience_years' => 'required|string|max:50',
            'events_hosted' => 'required|string|max:50',
            'event_space' => 'required|string|max:50',
            'guest_capacity' => 'required|string|max:50',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($experience->image) {
                Storage::disk('public')->delete($experience->image);
            }

            // Upload new image
            $imagePath = $request->file('image')->store('experience_images', 'public');
            $experience->image = $imagePath;
        }

        $experience->heading = $request->heading;
        $experience->paragraph1 = $request->paragraph1;
        $experience->paragraph2 = $request->paragraph2;
        $experience->experience_years = $request->experience_years;
        $experience->events_hosted = $request->events_hosted;
        $experience->event_space = $request->event_space;
        $experience->guest_capacity = $request->guest_capacity;

        $experience->save();

        return redirect()->route('admin.experience.index')->with('success', 'Experience section updated successfully.');
    }

    // Delete an experience section
    public function destroy(ExperienceSection $experience)
    {
        if ($experience->image) {
            Storage::disk('public')->delete($experience->image);
        }

        $experience->delete();

        return redirect()->route('admin.experience.index')->with('success', 'Experience section deleted successfully.');
    }
}
