<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $nama = "Aditya";

        return view('home', compact('nama'));
    }
}