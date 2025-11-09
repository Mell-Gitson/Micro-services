<?php

namespace App\Controller;

use App\Model\Users;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class UserController
{
    private $jwtConfig;

    public function __construct($jwtConfig)
    {
        $this->jwtConfig = $jwtConfig;
    }

    // ---- Inscription d'un nouvel utilisateur -- d-_-b-- //
    public function register($request, $response) {
        try {
            $data = json_decode($request->getBody()->getContents(), true);
    
            if (empty($data['email']) || empty($data['password'])) {
                return $response->withStatus(400)->write('Email et mot de passe requis.');
            }
    
            $existingUser = Users::where('email', $data['email'])->first();
            if ($existingUser) {
                return $response->withHeader('Content-Type', 'application/json')
                ->withStatus(400)
                ->write(json_encode(['error' => 'L\'utilisateur existe déjà.']));
}
    
            $user = new Users();
            $user->email = $data['email'];
            $user->password = password_hash($data['password'], PASSWORD_BCRYPT);
            $user->save();
    
            return $response->withHeader('Content-Type', 'application/json')
                            ->write(json_encode(['message' => 'Utilisateur enregistré avec succès.']));
        } catch (Exception $e) {
            // Ajoutez un log ou affichez l'erreur pour déboguer
            error_log($e->getMessage());
            return $response->withStatus(500)->write('Erreur lors de l\'inscription : ' . $e->getMessage());
        }
    }

    // ---- Connexion d'un utilisateur ----d-_-b--- //
    public function login($request, $response)
    { 
        $data = json_decode($request->getBody()->getContents(), true);

        // Validation basique
        if (empty($data['email']) || empty($data['password'])) {
            return $response->withStatus(400)->write('Email et mot de passe requis.');
        }

        try {
            // Recherche de l'utilisateur
            $user = Users::where('email', $data['email'])->first();
            if (!$user || !password_verify($data['password'], $user->password)) {
                return $response->withStatus(401)->write('Identifiants incorrects.');
            }

            // Générer un JWT ---d-_-b--- //
            $payload = [
                'sub' => $user->id,
                'email' => $user->email,
                'iat' => time(),
                'exp' => time() + 3600, // Expiration dans 1 heure
            ];

            $jwt = JWT::encode($payload, $this->jwtConfig['secret'], 'HS256');

            return $response->withHeader('Content-Type', 'application/json')
                            ->write(json_encode(['token' => $jwt]));
        } catch (Exception $e) {
            return $response->withStatus(500)->write('Erreur lors de la connexion : ' . $e->getMessage());
        }
    }

    // ---- Route protégée pour tester le JWT ---d-_-b--- //
    public function protected($request, $response)
    {
        $authHeader = $request->getHeaderLine('Authorization');
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return $response->withStatus(401)->write('Token manquant ou invalide.');
        }

        $token = substr($authHeader, 7); // Supprime 'Bearer '

        try {
            $decoded = JWT::decode($token, new Key($this->jwtConfig['secret'], 'HS256'));
            return $response->write("Bienvenue, utilisateur {$decoded->email}");
        } catch (Exception $e) {
            return $response->withStatus(401)->write('Token invalide.');
        }
    }
}
