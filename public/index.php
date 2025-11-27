<?php
require_once '../vendor/autoload.php';


require_once '../controllers/BaseController.php';        
require_once '../controllers/TwigBaseController.php';    
require_once '../controllers/MainController.php';        
require_once '../controllers/ObjectController.php';
require_once '../controllers/AndromedaController.php';
require_once '../controllers/AndromedaImageController.php';
require_once '../controllers/AndromedaInfoController.php';
require_once '../controllers/OrionController.php';
require_once '../controllers/OrionImageController.php';
require_once '../controllers/OrionInfoController.php';
require_once '../controllers/Controller404.php';


$loader = new \Twig\Loader\FilesystemLoader('../views');
$twig = new \Twig\Environment($loader, [
    "debug" => true
]);

$twig->addExtension(new \Twig\Extension\DebugExtension());


$url = $_SERVER['REQUEST_URI'];
$path = parse_url($url, PHP_URL_PATH);

// Контроллер по умолчанию - 404
$controller = new Controller404($twig);

// Обработка маршрутов
if ($path == "/") {
    $controller = new MainController($twig);
} elseif (preg_match("#^/andromeda/image#", $path)) {
    $controller = new AndromedaImageController($twig);
} elseif (preg_match("#^/andromeda/info#", $path)) {
    $controller = new AndromedaInfoController($twig);
} elseif (preg_match("#^/andromeda#", $path)) {
    $controller = new AndromedaController($twig);
} elseif (preg_match("#^/orion/image#", $path)) {
    $controller = new OrionImageController($twig);
} elseif (preg_match("#^/orion/info#", $path)) {
    $controller = new OrionInfoController($twig);
} elseif (preg_match("#^/orion#", $path)) {
    $controller = new OrionController($twig);
}

// Подключение к БД
$pdo = new PDO("mysql:host=localhost;dbname=outer_space;charset=utf8", "root", "");

if ($controller) {
    $controller->setPDO($pdo);
    $controller->get();
}
?>