<?php
require_once "TwigBaseController.php";

class MainController extends TwigBaseController {
    public $template = "main.twig";
    public $title = "Главная страница";
    
    public function getContext(): array {
        $context = parent::getContext();
        
        $context['menu'] = [
            ['title' => 'Главная', 'url' => '/'],
            ['title' => 'Галактика Андромеда', 'url' => '/andromeda'],
            ['title' => 'Туманность Ориона', 'url' => '/orion']
        ];
        
       
        $query = $this->pdo->query("SELECT * FROM space_objects");
        $context['space_objects'] = $query->fetchAll();
       
        
        return $context;
    }
}
?>