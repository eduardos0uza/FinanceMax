<?php
/**
 * API para obter resumo do dashboard
 * FinançasPro - Sistema de Gestão Financeira Pessoal
 */

// Incluir arquivo de configuração
require_once '../config.php';

// Verificar se é uma requisição GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(false, 'Método não permitido', null, 405);
}

// Validar token e obter dados do usuário
$userData = validateToken();
$user_id = $userData['user_id'];

// Conectar ao banco de dados
$database = new Database();
$db = $database->connect();

// Obter período de análise
$period = isset($_GET['period']) ? sanitizeInput($_GET['period']) : 'month';

// Definir datas com base no período
$today = date('Y-m-d');
switch ($period) {
    case 'week':
        $start_date = date('Y-m-d', strtotime('-7 days'));
        $end_date = $today;
        $previous_start = date('Y-m-d', strtotime('-14 days'));
        $previous_end = date('Y-m-d', strtotime('-8 days'));
        break;
    case 'month':
        $start_date = date('Y-m-01'); // Primeiro dia do mês atual
        $end_date = $today;
        $previous_start = date('Y-m-01', strtotime('-1 month')); // Primeiro dia do mês anterior
        $previous_end = date('Y-m-t', strtotime('-1 month')); // Último dia do mês anterior
        break;
    case 'year':
        $start_date = date('Y-01-01'); // Primeiro dia do ano atual
        $end_date = $today;
        $previous_start = date('Y-01-01', strtotime('-1 year')); // Primeiro dia do ano anterior
        $previous_end = date('Y-12-31', strtotime('-1 year')); // Último dia do ano anterior
        break;
    default:
        $start_date = date('Y-m-01'); // Padrão: mês atual
        $end_date = $today;
        $previous_start = date('Y-m-01', strtotime('-1 month'));
        $previous_end = date('Y-m-t', strtotime('-1 month'));
}

// Criar objeto de transação
$transaction = new Transaction($db);
$transaction->user_id = $user_id;

// Obter resumo financeiro do período atual
$current_summary = $transaction->getSummary($start_date, $end_date);
$current_income = (float)$current_summary['total_income'];
$current_expense = (float)$current_summary['total_expense'];
$current_balance = $current_income - $current_expense;

// Obter resumo financeiro do período anterior para comparação
$previous_summary = $transaction->getSummary($previous_start, $previous_end);
$previous_income = (float)$previous_summary['total_income'];
$previous_expense = (float)$previous_summary['total_expense'];
$previous_balance = $previous_income - $previous_expense;

// Calcular variações percentuais
$income_variation = $previous_income > 0 ? (($current_income - $previous_income) / $previous_income) * 100 : 0;
$expense_variation = $previous_expense > 0 ? (($current_expense - $previous_expense) / $previous_expense) * 100 : 0;
$balance_variation = $previous_balance != 0 ? (($current_balance - $previous_balance) / abs($previous_balance)) * 100 : 0;

// Obter saldo total das contas
$query = 'SELECT SUM(balance) as total_balance FROM accounts WHERE user_id = :user_id';
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$total_balance = (float)$stmt->fetch(PDO::FETCH_ASSOC)['total_balance'];

// Obter transações recentes
$query = 'SELECT t.id, t.amount, t.type, t.description, t.transaction_date, 
               c.name as category_name, c.color as category_color, c.icon as category_icon, 
               a.name as account_name 
        FROM transactions t 
        LEFT JOIN categories c ON t.category_id = c.id 
        LEFT JOIN accounts a ON t.account_id = a.id 
        WHERE t.user_id = :user_id 
        ORDER BY t.transaction_date DESC 
        LIMIT 5';
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();

$recent_transactions = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $recent_transactions[] = [
        'id' => $row['id'],
        'amount' => (float)$row['amount'],
        'type' => $row['type'],
        'description' => $row['description'],
        'transaction_date' => $row['transaction_date'],
        'category_name' => $row['category_name'],
        'category_color' => $row['category_color'],
        'category_icon' => $row['category_icon'],
        'account_name' => $row['account_name']
    ];
}

// Obter despesas por categoria
$expense_categories = [];
$stmt = $transaction->getByCategory($start_date, $end_date, 'expense');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $expense_categories[] = [
        'category_name' => $row['category_name'],
        'category_color' => $row['category_color'],
        'category_icon' => $row['category_icon'],
        'amount' => (float)$row['total_amount'],
        'percentage' => $current_expense > 0 ? ((float)$row['total_amount'] / $current_expense) * 100 : 0
    ];
}

// Obter receitas por categoria
$income_categories = [];
$stmt = $transaction->getByCategory($start_date, $end_date, 'income');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $income_categories[] = [
        'category_name' => $row['category_name'],
        'category_color' => $row['category_color'],
        'category_icon' => $row['category_icon'],
        'amount' => (float)$row['total_amount'],
        'percentage' => $current_income > 0 ? ((float)$row['total_amount'] / $current_income) * 100 : 0
    ];
}

// Obter dados para gráfico de evolução mensal (últimos 6 meses)
$monthly_data = [];
for ($i = 5; $i >= 0; $i--) {
    $month_start = date('Y-m-01', strtotime("-$i months"));
    $month_end = date('Y-m-t', strtotime("-$i months"));
    $month_name = date('M', strtotime("-$i months")); // Nome abreviado do mês
    
    $monthly_summary = $transaction->getSummary($month_start, $month_end);
    $monthly_income = (float)$monthly_summary['total_income'];
    $monthly_expense = (float)$monthly_summary['total_expense'];
    $monthly_balance = $monthly_income - $monthly_expense;
    
    $monthly_data[] = [
        'month' => $month_name,
        'income' => $monthly_income,
        'expense' => $monthly_expense,
        'balance' => $monthly_balance
    ];
}

// Obter metas próximas do prazo
$query = 'SELECT id, name, target_amount, current_amount, target_date, 
                 (current_amount / target_amount * 100) as progress, 
                 DATEDIFF(target_date, CURDATE()) as days_remaining 
          FROM goals 
          WHERE user_id = :user_id AND target_date >= CURDATE() 
          ORDER BY days_remaining ASC 
          LIMIT 3';
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();

$upcoming_goals = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $upcoming_goals[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'target_amount' => (float)$row['target_amount'],
        'current_amount' => (float)$row['current_amount'],
        'target_date' => $row['target_date'],
        'progress' => (float)$row['progress'],
        'days_remaining' => (int)$row['days_remaining']
    ];
}

// Montar resposta
$response = [
    'period' => [
        'name' => $period,
        'start_date' => $start_date,
        'end_date' => $end_date
    ],
    'summary' => [
        'total_balance' => $total_balance,
        'income' => [
            'current' => $current_income,
            'previous' => $previous_income,
            'variation' => round($income_variation, 2)
        ],
        'expense' => [
            'current' => $current_expense,
            'previous' => $previous_expense,
            'variation' => round($expense_variation, 2)
        ],
        'balance' => [
            'current' => $current_balance,
            'previous' => $previous_balance,
            'variation' => round($balance_variation, 2)
        ]
    ],
    'recent_transactions' => $recent_transactions,
    'expense_categories' => $expense_categories,
    'income_categories' => $income_categories,
    'monthly_evolution' => $monthly_data,
    'upcoming_goals' => $upcoming_goals
];

jsonResponse(true, 'Resumo do dashboard obtido com sucesso', $response);
?>