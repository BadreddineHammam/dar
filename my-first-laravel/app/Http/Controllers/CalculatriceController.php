<?php

namespace App\Http\Controllers;

use App\Services\CalculatriceService;

class CalculatriceController extends Controller
{
    public function index()
    {
        $calculatrice = new CalculatriceService();

        $somme = $calculatrice->additionner(10, 20);

        return view('calculatrice', compact('somme'));
    }
}
