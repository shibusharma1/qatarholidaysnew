<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index()
    {
        return view('transfers.index');
    }

    public function airport()
    {
        return view('transfers.airport');
    }

    public function portCruise()
    {
        return view('transfers.port-cruise');
    }

    public function event()
    {
        return view('transfers.event-transfers');
    }

    public function group()
    {
        return view('transfers.group-transfers');
    }
}