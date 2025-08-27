<?php
/**
 * API para criar uma nova transação
 * FinançasPro - Sistema de Gestão Financeira Pessoal
 */

// Incluir arquivo de configuração
require_once '../config.php';

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Método não permitido', null, 405);
}

// Validar token e obter dados do usuário
$userData = validateToken();
$user_id = $userData['user_id'];

// Obter dados da requisição
$data = getRequestData();

// Verificar se os campos obrigatórios foram fornecidos
if (!isset($data['account_id']) || !isset($data['category_id']) || 
    !isset($data['amount']) || !isset($data['type']) || 
    !isset($data['transaction_date'])) {
    jsonResponse(false, 'Campos obrigatórios não fornecidos', null, 400);
}

// Sanitizar dados de entrada
$account_id = sanitizeInput($data['account_id']);
$category_id = sanitizeInput($data['category_id']);
$amount = (float)sanitizeInput($data['amount']);
$type = sanitizeInput($data['type']);
$description = isset($data['description']) ? sanitizeInput($data['description']) : '';
$transaction_date = sanitizeInput($data['transaction_date']);

// Validar tipo de transação
if ($type !== 'income' && $type !== 'expense') {
    jsonResponse(false, 'Tipo de transação inválido', null, 400);
}

// Validar valor
if ($amount <= 0) {
    jsonResponse(false, 'O valor deve ser maior que zero', null, 400);
}

// Validar data
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $transaction_date)) {
    jsonResponse(false, 'Formato de data inválido (use YYYY-MM-DD)', null, 400);
}

// Conectar ao banco de dados
$database = new Database();
$db = $database->connect();

// Verificar se a conta pertence ao usuário
$query = 'SELECT id FROM accounts WHERE id = :account_id AND user_id = :user_id LIMIT 0,1';
$stmt = $db->prepare($query);
$stmt->bindParam(':account_id', $account_id);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    jsonResponse(false, 'Conta não encontrada ou não pertence ao usuário', null, 404);
}

// Verificar se a categoria pertence ao usuário
$query = 'SELECT id, type FROM categories WHERE id = :category_id AND user_id = :user_id LIMIT 0,1';
$stmt = $db->prepare($query);
$stmt->bindParam(':category_id', $category_id);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    jsonResponse(false, 'Categoria não encontrada ou não pertence ao usuário', null, 404);
}

// Verificar se o tipo da categoria corresponde ao tipo da transação
$category = $stmt->fetch(PDO::FETCH_ASSOC);
if ($category['type'] !== $type) {
    jsonResponse(false, 'O tipo da categoria não corresponde ao tipo da transação', null, 400);
}

// Criar objeto de transação
$transaction = new Transaction($db);
$transaction->user_id = $user_id;
$transaction->account_id = $account_id;
$transaction->category_id = $category_id;
$transaction->amount = $amount;
$transaction->type = $type;
$transaction->description = $description;
$transaction->transaction_date = $transaction_date;

// Tentar criar a transação
if ($transaction->create()) {
    // Obter o ID da transação recém-criada
    $transaction_id = $db->lastInsertId();
    
    // Obter os detalhes da transação criada
    $transaction->id = $transaction_id;
    $transaction->read_single();
    
    // Retornar os dados da transação
    $transactionData = [
        'id' => $transaction_id,
        'user_id' => $user_id,
        'account_id' => $account_id,
        'category_id' => $category_id,
        'amount' => $amount,
        'type' => $type,
        'description' => $description,
        'transaction_date' => $transaction_date
    ];
    
    jsonResponse(true, 'Transação criada com sucesso', $transactionData, 201);
} else {
    jsonResponse(false, 'Erro ao criar transação', null, 500);
}
?>