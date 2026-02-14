<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $rooms = Room::active()->orderBy('sort_order')->get();
        return view('landing', compact('rooms'));
    }
}
