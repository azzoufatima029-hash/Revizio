<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Contrôleur de base commun à toutes les pages de l'application.
 * Il initialise CodeIgniter puis Eloquent avant chaque contrôleur.
 */
abstract class BaseController extends Controller
{
    // Initialise les outils communs à tous les contrôleurs.
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // 1. Initialise les objets HTTP fournis par CodeIgniter.
        parent::initController($request, $response, $logger);

        // 2. Configure une seule fois Eloquent avec les paramètres de la base.
        \App\Libraries\Eloquent::init();
    }
}
