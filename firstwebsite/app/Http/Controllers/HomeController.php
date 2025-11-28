<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\AwardCategory;

class HomeController extends Controller
{
    public function index()
    {
        // Traer todas las categorías con sus juegos asociados
        $categories = AwardCategory::with('games')->get();

        // Pasar datos a la vista home.blade.php
        return view('home', compact('categories'));
    }
}
