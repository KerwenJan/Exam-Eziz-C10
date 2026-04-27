<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home() {
        $home = " Restoranlary saylan";
        return view("home.index", compact('home'));
    }
}
