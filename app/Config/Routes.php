<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
// match() associe plusieurs méthodes HTTP à une même URL :
// GET affiche le formulaire et POST en reçoit les données après sa soumission.
$routes->match(['GET', 'POST'], 'inscription', 'Auth::inscription');
$routes->match(['GET', 'POST'], 'connexion', 'Auth::connexion');
$routes->get('tableau-de-bord', 'Dashboard::index');
$routes->get('deconnexion', 'Auth::deconnexion');
$routes->match(['GET', 'POST'], 'cours/ajouter', 'Cours::ajouter', ['filter' => 'csrf']);
$routes->get('cours', 'Cours::index');
$routes->get('cours/(:num)/video', 'Cours::video/$1');
$routes->match(['GET', 'POST'], 'quiz/ajouter', 'Quiz::ajouter');
// Cette route affiche le formulaire en GET et traite sa soumission en POST.
// Elle appelle la méthode ajouter() du contrôleur Quiz pour créer les données.
$routes->match(['GET', 'POST'], 'admin/connexion', 'Auth::connexionAdmin');
$routes->match(['GET', 'POST'], 'admin/comptes', 'Admin::comptes');

#--------------------------------------------------------------------
# WEBSERVICES - PHASE 1 SANS AUTHENTIFICATION
#--------------------------------------------------------------------
// Les routes ci-dessous répondent au format JSON sans demander de jeton.
// Elles utilisent l'identifiant passé dans l'URL ou dans le corps JSON.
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

#--------------------------------------------------------------------
# WEBSERVICES - AUTHENTIFICATION DISTANTE
#--------------------------------------------------------------------
// Un jeton est une preuve d'identification temporaire : après la connexion,
// le serveur le vérifie avant d'autoriser l'accès aux routes privées.
// Il est valable une heure.
// Exemple : POST /api/login avec {"email":"...","mot_de_passe":"..."}
$routes->post('api/login', 'Api::login');

// Les routes authentifiées utilisent l'en-tête HTTP :
// Authorization: Bearer <jeton>
$routes->group('api/auth', static function ($routes) {
    // Catalogue demandé par un utilisateur authentifié.
    $routes->get('catalogue/(:num)', 'Api::catalogueAuth/$1');

    // Quiz demandé par un utilisateur authentifié.
    $routes->get('quiz/(:num)', 'Api::quizAuth/$1');

    // Résumé demandé par un utilisateur authentifié.
    $routes->get('cours/(:num)/resume', 'Api::resumeCoursAuth/$1');

    // Enregistrement du résultat demandé par un utilisateur authentifié.
    $routes->post('quiz/reponses', 'Api::sauvegarderReponsesAuth');
});