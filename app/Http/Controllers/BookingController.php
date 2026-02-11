<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
class BookingController extends Controller
{
    public function index()
    {
        return view('booking');
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required',
            'email' => 'required|string',
            'people' => 'required|integer|min:1',
            'venue' => 'required|string'
        ]);

        Booking::create([
            'date' => $request->date,
            'time' => $request->time,
            'email' => $request->email,
            'people' => $request->people,
            'venue' => $request->venue,
        ]);

        return redirect('/venue')->with('success', 'Booking Sudah Didapatkan');

    }
}
