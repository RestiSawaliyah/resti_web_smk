<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ekstrakulikulercontroller extends Controller
{
    public function index() : View
     {
        $ekstrakulikuler = ekstrakulikuler::latest()->paginate(10);
        return View (('ekskul.index'), compact('ekskuls'));
     }
}
