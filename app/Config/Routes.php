<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->match(['GET', 'POST'], 'inscription', 'Auth::inscription');
$routes->match(['GET', 'POST'], 'connexion', 'Auth::connexion');
$routes->get('tableau-de-bord', 'Dashboard::index');
$routes->get('deconnexion', 'Auth::deconnexion');
$routes->match(['GET', 'POST'], 'cours/ajouter', 'Cours::ajouter');
$routes->get('cours', 'Cours::index');
$routes->match(['GET', 'POST'], 'quiz/ajouter', 'Quiz::ajouter');
$routes->match(['GET', 'POST'], 'admin/connexion', 'Auth::connexionAdmin');
$routes->match(['GET', 'POST'], 'admin/comptes', 'Admin::comptes');

#web services 


// Groupe de routes dédié au Webservice (Phase 1 : sans authentification)
$routes->group('api', static function ($routes) {
    // Récupère le catalogue disponible pour un utilisateur donné (ex. : /api/catalogue/1)
    $routes->get('catalogue/(:num)', 'Api::catalogue/$1');

    // Récupère un quiz, ses questions et les choix de réponses (ex. : /api/quiz/1)
    $routes->get('quiz/(:num)', 'Api::quiz/$1');

    // Récupère le résumé d'un cours (ex. : /api/cours/7/resume)
    $routes->get('cours/(:num)/resume', 'Api::resumeCours/$1');

    // Reçoit les réponses d'un utilisateur en JSON et calcule son score (POST /api/quiz/reponses)
    $routes->post('quiz/reponses', 'Api::sauvegarderReponses');
});