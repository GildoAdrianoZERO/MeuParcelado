<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    
    public function login() {
        $this->view('auth/login', ['title' => 'Entrar - MeuParcelado']);
    }

    public function register() {
        $this->view('auth/register', ['title' => 'Criar Conta - MeuParcelado']);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = new User();
            
            // Validação simples (em um app real, faríamos mais checks)
            $data = [
                'name'     => $_POST['name'],
                'email'    => $_POST['email'],
                'password' => $_POST['password']
            ];

            if ($userModel->create($data)) {
                header('Location: ' . URL_BASE . '/auth/login?success=1');
            }
        }
    }

    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                // Iniciar Sessão
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                
                header('Location: ' . URL_BASE . '/dashboard');
            } else {
                header('Location: ' . URL_BASE . '/auth/login?error=invalid');
            }
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: ' . URL_BASE);
    }
}