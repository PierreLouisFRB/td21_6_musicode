<?php

require 'vendor/autoload.php';


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

define('BASE_URL', rtrim($_ENV['BASE_URL'] ?? '', '/'));

session_start();

require 'models/bdd.php';
require 'models/utilisateur.php';

$page = $_GET['page'] ?? '';
$parties = explode('/', trim($page, '/'));

switch ($parties[0]) {
    case '':
        $nb = get_bdd()->query('SELECT COUNT(*) FROM musique')->fetchColumn();
        echo 'Musicode : connexion à la base OK (' . $nb . ' musiques).';
        break;
        
    case 'register':
        require 'controllers/register.php';
        break;

    case 'login':
        require 'controllers/login.php';
        break;

    case 'logout':
        require 'controllers/logout.php';
        break;

    case 'account':
        require 'controllers/account.php';
        break;

    default:
        http_response_code(404);
        require 'views/404.php';        
        
}