<?php
error_reporting(E_ALL & ~E_DEPRECATED);

// use App\Controller\UserController;
use Slim\Factory\AppFactory;
use App\Controller\UserController;
use App\Model\Users;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/Controller/UserController.php';
require __DIR__ . '/../src/Model/Users.php';  
require __DIR__ . '/../config/db.php';        

$app = AppFactory::create();
// $app->addErrorMiddleware(true, true, true);
$jwtConfig = require __DIR__ . '/../config/jwt.php';


// Charger la configuration du JWT ---d-_-b---- //
$userController = new UserController($jwtConfig);

    
// Route de base pour tester l'API ---d-_-b---- //  
$app->get('/', function ($request, $response) {
    $response->getBody()->write('Bienvenue dans l\'API !');
    return $response;
});

// Liste des users ---d-_-b---- //
$app->get('/users', function ($request, $response) {
    $users = Users::all(); // Récupération des utilisateurs depuis la base de données
    $response->getBody()->write(json_encode($users));
    return $response->withHeader('Content-Type', 'application/json');
});

// Routes ---d-_-b---- //
$app->post('/register', [$userController, 'register']); 
$app->post('/login', [$userController, 'login']);       
$app->get('/protected', [$userController, 'protected']); // Route protégée par le JWT


$app->run();