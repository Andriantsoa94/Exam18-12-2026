<?php
namespace app\controllers;

use app\models\HomeModel;
use Flight;

class HomeController
{
    public function index()
    {
        try {
            $lignes = (new HomeModel(Flight::db()))->getAll();
            $dbOk = true;
        } catch (\Throwable $e) {
            $lignes = [];
            $dbOk = false;
        }
        Flight::render('accueil', ['titre' => 'Accueil', 'lignes' => $lignes, 'db_ok' => $dbOk]);
    }
}
