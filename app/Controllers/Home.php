<?php

namespace App\Controllers;

class Home extends BaseController
{
    // Affiche la page d'accueil du site.
    public function index(): string
    {
        return view('welcome_message');
    }
}
