<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\AuthHelper;
use App\Core\Database;

class KanbanController extends Controller {
    
    public function __construct() {
        AuthHelper::checkLogin();
    }

    public function index() {
        $db = Database::getConnection();
        $userId = $_SESSION['user_id'];

        // Vamos buscar todas as transações parceladas (que têm installment_group_id)
        // do mês atual para os próximos 5 meses
        $stmt = $db->prepare("
            SELECT t.*, g.description as group_name 
            FROM transactions t
            JOIN installment_groups g ON t.installment_group_id = g.id
            WHERE t.user_id = ? AND t.date >= LAST_DAY(NOW() - INTERVAL 1 MONTH) + INTERVAL 1 DAY
            ORDER BY t.date ASC
        ");
        $stmt->execute([$userId]);
        $transactions = $stmt->fetchAll();

        // Agrupar por Mês/Ano para as colunas do Kanban
        $columns = [];
        foreach ($transactions as $t) {
            $monthYear = date('M / Y', strtotime($t['date']));
            $columns[$monthYear][] = $t;
        }

        $this->view('dashboard/kanban', [
            'title' => 'Meu Kanban - MeuParcelado',
            'user_name' => AuthHelper::userName(),
            'columns' => $columns
        ]);
    }
}