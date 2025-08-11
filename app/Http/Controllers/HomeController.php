<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use function Termwind\render;

class HomeController extends Controller
{
    function home(){
        return view('home');
    }
}
