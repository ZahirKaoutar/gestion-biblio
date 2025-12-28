<?php
spl_autoload_register(function ($class) { require_once __DIR__ . "/../app/model/" . $class . ".php"; });
session_start();

include_once __DIR__ . '/../app/function.php';
require_once __DIR__ . '/../app/controller/HomeController.php';
require_once __DIR__ . '/../app/controller/AuthController.php';
require_once __DIR__ . '/../app/controller/AdminController.php';
require_once __DIR__ . '/../app/router.php';


$router = new Router();
$router->handleRequest();









?>