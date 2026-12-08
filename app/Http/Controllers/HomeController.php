<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $nama_lengkap = "Rizkia Zanuarin Negitama";

        return view('home', compact('nama_lengkap'));
    }
}
