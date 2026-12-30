<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Place;

class HomeController extends Controller
{
    public function index()
    {
        $places = Place::orderBy('name')->get();
        return view('public.home', compact('places'));
    }
}