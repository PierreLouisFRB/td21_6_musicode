<?php

require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

var_dump($_ENV);

var_dump($_GET);

if(isset($_GET['page']) && !empty($_GET['page'])){
    require 'controllers/single.php';
}else{
    require 'controllers/list.php';
}


