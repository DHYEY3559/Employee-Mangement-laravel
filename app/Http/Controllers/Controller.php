<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function create()
    {
        return view('index');
    }

    public function index()
    {
        return view('auth.login');
    }
}
