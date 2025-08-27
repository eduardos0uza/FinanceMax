<?php
/**
 * API para obter transações do usuário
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

// Criar objeto de transação
$transaction = new Transaction($db);
$transaction->user_id = $user_id;

// Parâmetros de filtro
$type = isset($_GET['type']) ? sanitizeInput($_GET['type']) : null;
$category_id = isset($_GET['category_id']) ? sanitizeInput($_GET['category_id']) : null;
$account_id = isset($_GET['account_id']) ? sanitizeInput($_GET['account_id']) : null;
$start_date = isset($_GET['start_date']) ? sanitizeInput($_GET['start_date']) : null;
$end_date = isset($_GET['end_date']) ? sanitizeInput($_GET['end_date']) : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

// Construir a consulta SQL com base nos filtros
$query = 'SELECT t.id, t.user_id, t.account_id, t.category_id, t.amount, t.type, 
               t.description, t.transaction_date, t.created_at, 
               c.name as category_name, c.color as category_color, c.icon as category_icon, 
               a.name as account_name 
        FROM transactions t 
        LEFT JOIN categories c ON t.category_id = c.id 
        LEFT JOIN accounts a ON t.account_id = a.id 
        WHERE t.user_id = :user_id';

$params = [':user_id' => $user_id];

// Adicionar filtros à consulta
if ($type) {
    $query .= ' AND t.type = :type';
    $params[':type'] = $type;
}

if ($category_id) {
    $query .= ' AND t.category_id = :category_id';
    $params[':category_id'] = $category_id;
}

if ($account_id) {
    $query .= ' AND t.account_id = :account_id';
    $params[':account_id'] = $account_id;
}

if ($start_date) {
    $query .= ' AND t.transaction_date >= :start_date';
    $params[':start_date'] = $start_date;
}

if ($end_date) {
    $query .= ' AND t.transaction_date <= :end_date';
    $params[':end_date'] = $end_date;
}

// Adicionar ordenação
$query .= ' ORDER BY t.transaction_date DESC';

// Adicionar limite e offset
$query .= ' LIMIT :limit OFFSET :offset';
$params[':limit'] = $limit;
$params[':offset'] = $offset;

// Preparar e executar a consulta
$stmt = $db->prepare($query);

// Vincular parâmetros
foreach ($params as $key => $value) {
    if ($key === ':limit' || $key === ':offset') {
        $stmt->bindValue($key, $value, PDO::PARAM_INT);
    } else {
        $stmt->bindValue($key, $value);
    }
}

$stmt->execute();

// Obter resultados
$transactions = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Formatar os dados
    $transaction_item = [
        'id' => $row['id'],
        'account_id' => $row['account_id'],
        'account_name' => $row['account_name'],
        'category_id' => $row['category_id'],
        'category_name' => $row['category_name'],
        'category_color' => $row['category_color'],
        'category_icon' => $row['category_icon'],
        'amount' => (float)$row['amount'],
        'type' => $row['type'],
        'description' => $row['description'],
        'transaction_date' => $row['transaction_date'],
        'created_at' => $row['created_at']
    ];
    
    $transactions[] = $transaction_item;
}

// Obter o total de transações (sem limite e offset)
$countQuery = str_replace('SELECT t.id, t.user_id, t.account_id, t.category_id, t.amount, t.type, 
               t.description, t.transaction_date, t.created_at, 
               c.name as category_name, c.color as category_color, c.icon as category_icon, 
               a.name as account_name', 'SELECT COUNT(*) as total', $query);
$countQuery = preg_replace('/\s+LIMIT\s+:\w+\s+OFFSET\s+:\w+/i', '', $countQuery);

$countStmt = $db->prepare($countQuery);

// Vincular parâmetros (exceto limit e offset)
foreach ($params as $key => $value) {
    if ($key !== ':limit' && $key !== ':offset') {
        $countStmt->bindValue($key, $value);
    }
}

$countStmt->execute();
$totalCount = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

// Calcular resumo financeiro
$summary = [];
if ($start_date && $end_date) {
    $summary = $transaction->getSummary($start_date, $end_date);
}

// Retornar os resultados
$response = [
    'transactions' => $transactions,
    'total' => (int)$totalCount,
    'limit' => $limit,
    'offset' => $offset
];

if (!empty($summary)) {
    $response['summary'] = [
        'total_income' => (float)$summary['total_income'],
        'total_expense' => (float)$summary['total_expense'],
        'balance' => (float)($summary['total_income'] - $summary['total_expense'])
    ];
}

jsonResponse(true, 'Transações obtidas com sucesso', $response);
?>