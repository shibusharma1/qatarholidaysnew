<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        return view('activities.index');
    }

    public function zubaraFort()
    {
        return view('activities.al-zubara-fort');
    }

    public function camelRiding()
    {
        return view('activities.camel-riding');
    }

    public function falconHunting()
    {
        return view('activities.falcon-hunting');
    }

    public function museum()
    {
        return view('activities.museum');
    }
}