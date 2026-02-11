<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;
class VenueController extends Controller
{
    public function show($slug)
    {
    $venue = Venue::where('slug', $slug)->firstOrFail();
    return view('venue.show', compact('venue'));
    }

}
