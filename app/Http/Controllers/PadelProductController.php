<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PadelProduct;

class PadelProductController extends Controller
{
    public function show($slug)
    {
        $padelProduct = PadelProduct::where('slug', $slug)->firstOrFail();
        return view('padel.product', compact('padelProduct'));
    }
}
