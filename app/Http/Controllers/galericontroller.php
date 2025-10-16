<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class galericontroller extends Controller
{
    public function index(): View
    {
        $galeri = galeri::latest()->paginate(5);

        return view('image.index', compact('galeris'));
    }
}
