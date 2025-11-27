<?php
require_once "OrionController.php";

class OrionImageController extends OrionController {
    public $template = "object_image.twig";
    public $title = "Туманность Ориона - Картинка";
    
    public function getContext(): array {
        $context = parent::getContext();
        $context['image'] = "/images/orion.jpg";
        return $context;
    }
}