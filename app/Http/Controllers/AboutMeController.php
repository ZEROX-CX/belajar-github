<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;

class AboutMeController extends Controller
{
    public function index()
    {
        $fotos = Foto::all();
        return view('about_me', compact('fotos'));
    }
}
