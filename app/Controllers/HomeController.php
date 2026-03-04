<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller {
    public function index() {
        // Passamos dados para a view se necessário
        $data = [
            'title' => 'MeuParcelado - Seu controle financeiro moderno'
        ];
        
        $this->view('home', $data);
    }
}