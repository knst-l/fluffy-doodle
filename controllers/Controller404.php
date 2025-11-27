<?php
require_once "TwigBaseController.php";

class Controller404 extends TwigBaseController {
    public $template = "404.twig";
    public $title = "Страница не найдена";
    
    public function get() {
        http_response_code(404);
        parent::get();
    }
    
    public function getContext(): array {
        $context = parent::getContext();
        
        $context['menu'] = [
            ['title' => 'Главная', 'url' => '/'],
            ['title' => 'Галактика Андромеда', 'url' => '/andromeda'],
            ['title' => 'Туманность Ориона', 'url' => '/orion']
        ];
        
        return $context;
    }
}