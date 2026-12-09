<?php

namespace App\Http\Controllers\Capture;

use App\Http\Controllers\Controller;

class CapturaController extends Controller
{
    public function index()
    {
        return view('capture.index');
    }
}