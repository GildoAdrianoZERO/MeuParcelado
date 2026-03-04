<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaction;
use App\Helpers\AuthHelper;

class TransactionController extends Controller {
    
    public function __construct() {
        AuthHelper::checkLogin();
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $transactionModel = new Transaction();
            
            $data = [
                'user_id'     => $_SESSION['user_id'],
                'description' => $_POST['description'],
                'amount'      => $_POST['amount'],
                'date'        => $_POST['date'],
                'type'        => $_POST['type'],
                'installments'=> (int)$_POST['installments'],
                // Por enquanto fixamos categoria e conta para teste, 
                // depois faremos o select dinâmico
                'category_id' => 1, 
                'account_id'  => 1  
            ];

            if ($data['installments'] > 1) {
                // Lógica de Parcelamento (que criamos no Model Transaction)
                $success = $transactionModel->createInstallments($data);
            } else {
                // Lógica de Transação Simples
                $success = $transactionModel->createSimple($data);
            }

            if ($success) {
                header('Location: ' . URL_BASE . '/dashboard?success=entry');
            } else {
                header('Location: ' . URL_BASE . '/dashboard?error=entry');
            }
        }
    }
}