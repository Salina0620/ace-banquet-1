<?php

namespace App\Http\Controllers;

use App\Models\AceInfo;
use Illuminate\Http\Request;

class AceInfoController extends Controller
{
    public function index()
    {
        $aceinfos = AceInfo::latest()->get();
        return view('admin.aceinfo.index', compact('aceinfos'));
    }

    public function create()
    {
        return view('admin.aceinfo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'phone_1' => 'required|string',
            'phone_2' => 'nullable|string',
            'phone_3' => 'nullable|string',
            'email' => 'required|email',
        ]);

        AceInfo::create($request->all());

        return redirect()->route('admin.aceinfos.index')->with('success', 'Contact info created successfully.');
    }

    public function edit(AceInfo $aceinfo)
    {
        return view('admin.aceinfo.edit', compact('aceinfo'));
    }

    public function update(Request $request, AceInfo $aceinfo)
    {
        $request->validate([
            'address' => 'required|string',
            'phone_1' => 'required|string',
            'phone_2' => 'nullable|string',
            'phone_3' => 'nullable|string',
            'email' => 'required|email',
        ]);

        $aceinfo->update($request->all());

        return redirect()->route('admin.aceinfos.index')->with('success', 'Contact info updated successfully.');
    }

    public function destroy(AceInfo $aceinfo)
    {
        $aceinfo->delete();

        return redirect()->route('admin.aceinfos.index')->with('success', 'Contact info deleted successfully.');
    }
}
