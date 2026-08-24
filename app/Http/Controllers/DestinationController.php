<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $params = $request->only(['category']);
        $destinations = Destination::filter($params);
        $categories = Destination::categories();

        return view('destinations.index', compact('destinations', 'categories', 'params'));
    }

    public function show($id)
    {
        $destination = Destination::find($id);

        if (!$destination) {
            abort(404);
        }

        return view('destinations.show', compact('destination'));
    }
}
