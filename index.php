<?php

session_start();

require_once 'config/autoload.php';

if(isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$router = new Router();
$router->handleRequest();
