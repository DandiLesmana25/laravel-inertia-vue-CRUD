<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HaloController extends Controller
{
    //
    function index() 
    {
        $name = "ucup surucup";
        return view('halo.halo',compact('name'));
    }
}
