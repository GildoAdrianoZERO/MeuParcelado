<?php
namespace App\Models;

use App\Core\Database;
use DateTime;

class Transaction
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function createSimple($data)
    {
        $stmt = $this->db->prepare("INSERT INTO transactions (user_id, category_id, account_id, description, amount, date, type, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'paid')");
        return $stmt->execute([
            $data['user_id'],
            $data['category_id'],
            $data['account_id'],
            $data['description'],
            $data['amount'],
            $data['date'],
            $data['type']
        ]);
    }

    public function createInstallments($data)
    {
        try {
            $this->db->beginTransaction();

            // 1. Criar o Grupo
            $stmtGroup = $this->db->prepare("INSERT INTO installment_groups (user_id, description, total_value, total_installments, start_date) VALUES (?, ?, ?, ?, ?)");
            $stmtGroup->execute([$data['user_id'], $data['description'], $data['amount'], $data['installments'], $data['date']]);
            $groupId = $this->db->lastInsertId();

            // 2. Gerar parcelas
            $amountPerParcel = $data['amount'] / $data['installments'];
            $date = new DateTime($data['date']);

            for ($i = 1; $i <= $data['installments']; $i++) {
                $stmt = $this->db->prepare("INSERT INTO transactions (user_id, category_id, account_id, installment_group_id, description, amount, date, type, installment_number, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([
                    $data['user_id'],
                    $data['category_id'],
                    $data['account_id'],
                    $groupId,
                    $data['description'] . " ($i/{$data['installments']})",
                    $amountPerParcel,
                    $date->format('Y-m-d'),
                    $data['type'],
                    $i
                ]);
                $date->modify('+1 month');
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getMonthlyStats($userId)
    {
        $month = date('m');
        $year = date('Y');

        // Soma Receitas do Mês
        $stmt = $this->db->prepare("SELECT SUM(amount) as total FROM transactions WHERE user_id = ? AND type = 'income' AND MONTH(date) = ? AND YEAR(date) = ?");
        $stmt->execute([$userId, $month, $year]);
        $receitas = $stmt->fetch()['total'] ?? 0;

        // Soma Despesas (Fixas e Variáveis)
        $stmt = $this->db->prepare("SELECT 
        SUM(CASE WHEN is_fixed = 1 THEN amount ELSE 0 END) as fixas,
        SUM(CASE WHEN is_fixed = 0 AND type = 'expense' THEN amount ELSE 0 END) as variaveis
        FROM transactions 
        WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ?");
        $stmt->execute([$userId, $month, $year]);
        $despesas = $stmt->fetch();

        $fixas = $despesas['fixas'] ?? 0;
        $variaveis = $despesas['variaveis'] ?? 0;

        return [
            'receitas' => (float) $receitas,
            'gastos_fixos' => (float) $fixas,
            'gastos_variaveis' => (float) $variaveis,
            'saldo' => (float) ($receitas - ($fixas + $variaveis))
        ];
    }
}