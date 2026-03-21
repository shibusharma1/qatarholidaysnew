<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index()
    {
        return view('tours.index');
    }

    public function northWest()
    {
        return view('tours.north-west-discovery');
    }

    public function desertSafari()
    {
        return view('tours.desert-safari');
    }

    public function citySightseeing()
    {
        return view('tours.city-sightseeing');
    }

    public function dohaGuide()
    {
        return view('tours.doha-city-guide');
    }
}