<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;

class homeController extends Controller
{
    public function index ()
    {
        $data =User ::get();
        return view("index", compact('data'));
        
    }
}
