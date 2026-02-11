<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PadelProduct;

class PadelController extends Controller
{
    public function index(Request $request)
    {
        $query = PadelProduct::query();

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $padelProducts = $query->latest()->get();

        return view('padel.index', compact('padelProducts'));
    }
}
