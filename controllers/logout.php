<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/musics');
    exit;
}

session_unset();
session_destroy();

header('Location: ' . BASE_URL . '/login');
exit;