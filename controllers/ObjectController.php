<?php
require_once "TwigBaseController.php";

class ObjectController extends TwigBaseController {
    public $template = "object.twig";
    
    public function getContext(): array {
        $context = parent::getContext();
        
        // Получаем ID из параметров URL
        $id = $this->params['id'] ?? null;
        
        if (!$id) {
            $context['title'] = "Ошибка";
            $context['error'] = "ID объекта не указан";
            return $context;
        }
        
        // Получаем объект из БД по ID
        $query = $this->pdo->prepare("SELECT * FROM space_objects WHERE id = ?");
        $query->execute([$id]);
        $object = $query->fetch();
        
        if (!$object) {
            $context['title'] = "Объект не найден";
            $context['error'] = "Объект с ID $id не найден";
            return $context;
        }
        
        // Определяем что показывать по GET параметру
        $show = $_GET['show'] ?? 'general'; // по умолчанию общая информация
        
        $context['object'] = $object;
        $context['show'] = $show;
        
        // Динамически меняем шаблон в зависимости от параметра
        switch ($show) {
            case 'image':
                $context['title'] = $object['title'] . " - Картинка";
                $this->template = "object_image.twig";
                break;
            case 'info':
                $context['title'] = $object['title'] . " - Описание";
                $this->template = "object_info.twig";
                break;
            default:
                $context['title'] = $object['title'];
                $this->template = "object_general.twig";
                break;
        }
        
        return $context;
    }
}
?>