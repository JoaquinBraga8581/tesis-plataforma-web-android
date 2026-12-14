<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('index');
    }
    public function servicios()
    {
        return view('servicios');
    }
    public function campus()
    {
        return view('campus');
    }
    
}
