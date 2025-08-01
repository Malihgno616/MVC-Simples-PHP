<?php 

// Requisição - Get
$page = $_GET['page'] ?? 'home';

require_once __DIR__ . '/controllers/BaseController.php';
require_once __DIR__ . '/controllers/HomeController.php';

use Controller\HomeController;

switch ($page) {
    case 'home':
        require_once __DIR__.'/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    default:
        header("Location: home");
        exit();
}