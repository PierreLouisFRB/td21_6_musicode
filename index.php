<?php

require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

define('BASE_URL', rtrim($_ENV['BASE_URL'] ?? '', '/'));

session_start();

require 'models/bdd.php';
require 'models/utilisateur.php';
require 'models/musique.php';
require 'models/collection.php';

$page = $_GET['page'] ?? '';
$parties = explode('/', trim($page, '/'));

switch ($parties[0]) {
    case '':
        header('Location: ' . BASE_URL . '/musics');
        exit;

    case 'musics':
        require 'controllers/musics.php';
        break;

    case 'library':
        require 'controllers/library.php';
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