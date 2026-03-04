<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\AuthHelper;
use App\Models\Transaction;

class DashboardController extends Controller {
    
    public function __construct() {
        AuthHelper::checkLogin();
    }

    public function index() {
        $transactionModel = new Transaction();
        $stats = $transactionModel->getMonthlyStats($_SESSION['user_id']);

        $data = [
            'title' => 'Dashboard - MeuParcelado',
            'user_name' => AuthHelper::userName(),
            'stats' => $stats
        ];

        $this->view('dashboard/index', $data);
    }
}