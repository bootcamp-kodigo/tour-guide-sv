<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Destination;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'date' => 'nullable|date',
            'people' => 'nullable|integer|min:1|max:50',
            'message' => 'nullable|string|max:1000',
        ]);

        $destination = Destination::find($validated['destination_id']);
        $validated['destination_title'] = $destination ? $destination['title'] : null;

        ContactMessage::save($validated);

        return redirect()->back()->with('success', true);
    }
}
