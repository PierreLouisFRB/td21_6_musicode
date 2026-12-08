<?php

function get_bdd()
{
    static $bdd = null;

    if ($bdd === null) {
        $dsn = 'mysql:host=' . $_ENV['BDD_HOST'] . ';dbname=' . $_ENV['BDD_NAME'] . ';charset=utf8mb4';
        try {
            $bdd = new PDO($dsn, $_ENV['BDD_USER'], $_ENV['BDD_PASSWORD']);
            $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données.');
        }
    }

    return $bdd;
}