<?php
require_once "AndromedaController.php";

class AndromedaImageController extends AndromedaController {
    public $template = "object_image.twig";
    public $title = "Галактика Андромеда - Картинка";
    
    public function getContext(): array {
        $context = parent::getContext();
        $context['image'] = "/images/andromeda.jpg";
        return $context;
    }
}