<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::query();

        $validTypes = ['Ballroom', 'VIP Room', 'Terraces'];

        if ($request->has('type') && in_array($request->type, $validTypes)) {
            $query->where('type', $request->type);
        }

        $rooms = $query->paginate(5);

        return view('admin.room.index', compact('rooms'));
    }



    public function create()
    {
        return view('admin.room.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'title' => 'required|string',
            'image' => 'required|image',
            'description' => 'required|string',
            'dimension' => 'nullable|string',
            'total_area' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('uploads/rooms', 'public');
        }

        Room::create($validated);
        return redirect()->route('admin.rooms.index')->with('success', 'Room added successfully.');
    }

    public function edit(Room $room)
    {
        return view('admin.room.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'title' => 'required|string',
            'image' => 'nullable|image',
            'description' => 'required|string',
            'dimension' => 'nullable|string',
            'total_area' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('uploads/rooms', 'public');
        }

        $room->update($validated);
        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully.');
    }


    public function destroy(Room $room)
    {
        if ($room->image && Storage::exists('public/' . $room->image)) {
            Storage::delete('public/' . $room->image);
        }

        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully.');
    }



    public function frontRooms()
    {
        $ballrooms = Room::where('type', 'ballroom')->get();
        $vips = Room::where('type', 'vip')->get();
        $terraces = Room::where('type', 'terrace')->get();

        return view('welcome', compact('ballrooms', 'vips', 'terraces'));
    }
}
