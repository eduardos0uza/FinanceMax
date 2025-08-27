<?php
/**
 * API para adicionar contribuição a uma meta financeira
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
if (!isset($data['goal_id']) || !isset($data['amount'])) {
    jsonResponse(false, 'ID da meta e valor são obrigatórios', null, 400);
}

// Sanitizar dados de entrada
$goal_id = sanitizeInput($data['goal_id']);
$amount = (float)sanitizeInput($data['amount']);
$notes = isset($data['notes']) ? sanitizeInput($data['notes']) : '';

// Validar valor
if ($amount <= 0) {
    jsonResponse(false, 'O valor deve ser maior que zero', null, 400);
}

// Conectar ao banco de dados
$database = new Database();
$db = $database->connect();

// Verificar se a meta pertence ao usuário
$query = 'SELECT id, name, target_amount, current_amount FROM goals 
          WHERE id = :goal_id AND user_id = :user_id LIMIT 0,1';
$stmt = $db->prepare($query);
$stmt->bindParam(':goal_id', $goal_id);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    jsonResponse(false, 'Meta não encontrada ou não pertence ao usuário', null, 404);
}

// Obter dados da meta
$goalData = $stmt->fetch(PDO::FETCH_ASSOC);

// Criar objeto de meta
$goal = new Goal($db);
$goal->id = $goal_id;
$goal->user_id = $user_id;

// Tentar adicionar a contribuição
if ($goal->addContribution($amount, $notes)) {
    // Calcular novo valor atual e progresso
    $new_current_amount = $goalData['current_amount'] + $amount;
    $progress = ($new_current_amount / $goalData['target_amount']) * 100;
    $progress = min(100, max(0, $progress)); // Limitar entre 0 e 100
    
    // Retornar os dados da contribuição
    $contributionData = [
        'goal_id' => $goal_id,
        'goal_name' => $goalData['name'],
        'amount' => $amount,
        'notes' => $notes,
        'contribution_date' => date('Y-m-d'),
        'new_current_amount' => $new_current_amount,
        'progress' => $progress
    ];
    
    // Verificar se a meta foi atingida
    $message = 'Contribuição adicionada com sucesso';
    if ($progress >= 100) {
        $message .= '. Parabéns! Você atingiu sua meta!';
    }
    
    jsonResponse(true, $message, $contributionData, 201);
} else {
    jsonResponse(false, 'Erro ao adicionar contribuição', null, 500);
}
?>