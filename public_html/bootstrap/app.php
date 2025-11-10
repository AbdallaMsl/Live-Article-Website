<?php
// ======================================
// PrimeX App Bootstrap
// ======================================

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/firebaseRDB.php';
require_once __DIR__ . '/../core/Router.php';

// Initialize router
$router = new Router();

// Define routes
$router->get('/', 'home');
$router->get('/about', 'about');
$router->get('/article', 'article');

// Handle the request
$router->dispatch($_SERVER['REQUEST_URI']);
