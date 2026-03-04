<?php
namespace App\Core;

class Controller {
    public function view($viewName, $viewData = []) {
        extract($viewData); // Transforma array em variáveis ($nome, $valor)
        
        $viewPath = "../app/Views/" . $viewName . ".php";
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("A view {$viewName} não foi encontrada.");
        }
    }
}