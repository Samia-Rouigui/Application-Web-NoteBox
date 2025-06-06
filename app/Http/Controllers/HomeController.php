<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil
     */
    public function index()
    {
        // Si l'utilisateur est connecté, on peut le rediriger vers ses tâches
        // Sinon, on affiche la page d'accueil
        return view('home');
    }
}
