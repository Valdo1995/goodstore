<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;
class VenueFieldController extends Controller
{
    public function index(Request $request)
    {
        $query = Venue::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $venues = $query->latest()->get();
        return view('venue.index', compact('venues'));
    }
}
