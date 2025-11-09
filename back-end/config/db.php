<?php 

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;

// Configuration de la base de données
$capsule->addConnection([
    'driver' => 'mysql',
    'host' => '127.0.0.1',
    'database' => 'micro',
    'username' => 'mell',
    'password' => 'canac',
    'charset' => 'utf8',
    'collation' => 'utf8_unicode_ci',
]);

// Initialisation de Eloquent
$capsule->setAsGlobal();
$capsule->bootEloquent();