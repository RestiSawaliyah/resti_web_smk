<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class beritacontroller extends Controller
{
    public function index() : View
    {
        $berita = berita::latest()->paginate(10);
        return View (('berita'), compact('berita'));
    }
}
