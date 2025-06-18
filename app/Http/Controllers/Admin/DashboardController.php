<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'roomCount' => Room::count(),
            'eventCount' => Event::count(),
            'galleryCount' => Gallery::count(),
            'contactCount' => Contact::count(),
        ]);
    }
}
