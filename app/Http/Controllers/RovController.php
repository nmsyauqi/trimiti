<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RovController extends Controller
{
    public function index()
    {
        return view('rov.index');
    }
}
