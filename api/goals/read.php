<?php
/**
 * API para obter metas financeiras do usuário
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

// Criar objeto de meta
$goal = new Goal($db);
$goal->user_id = $user_id;

// Obter todas as metas do usuário
$stmt = $goal->read();

// Verificar se existem metas
$goals = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Calcular progresso
    $progress = ($row['current_amount'] / $row['target_amount']) * 100;
    $progress = min(100, max(0, $progress)); // Limitar entre 0 e 100
    
    // Calcular dias restantes
    $days_remaining = $row['days_remaining'];
    
    // Formatar os dados
    $goal_item = [
        'id' => $row['id'],
        'name' => $row['name'],
        'target_amount' => (float)$row['target_amount'],
        'current_amount' => (float)$row['current_amount'],
        'start_date' => $row['start_date'],
        'target_date' => $row['target_date'],
        'category' => $row['category'],
        'icon' => $row['icon'],
        'color' => $row['color'],
        'progress' => (float)$progress,
        'days_remaining' => (int)$days_remaining,
        'status' => $days_remaining < 0 ? 'expired' : ($progress >= 100 ? 'completed' : 'active')
    ];
    
    $goals[] = $goal_item;
}

// Obter contribuições recentes para cada meta
if (!empty($goals)) {
    foreach ($goals as &$goal_item) {
        $query = 'SELECT id, amount, contribution_date, notes 
                FROM goal_contributions 
                WHERE goal_id = :goal_id AND user_id = :user_id 
                ORDER BY contribution_date DESC 
                LIMIT 5';
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':goal_id', $goal_item['id']);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        $contributions = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $contributions[] = [
                'id' => $row['id'],
                'amount' => (float)$row['amount'],
                'contribution_date' => $row['contribution_date'],
                'notes' => $row['notes']
            ];
        }
        
        $goal_item['recent_contributions'] = $contributions;
    }
}

// Calcular estatísticas gerais
$stats = [
    'total_goals' => count($goals),
    'completed_goals' => 0,
    'active_goals' => 0,
    'expired_goals' => 0,
    'total_saved' => 0,
    'total_target' => 0
];

foreach ($goals as $goal) {
    if ($goal['status'] === 'completed') {
        $stats['completed_goals']++;
    } elseif ($goal['status'] === 'active') {
        $stats['active_goals']++;
    } else {
        $stats['expired_goals']++;
    }
    
    $stats['total_saved'] += $goal['current_amount'];
    $stats['total_target'] += $goal['target_amount'];
}

// Calcular progresso geral
$stats['overall_progress'] = $stats['total_target'] > 0 ? 
    ($stats['total_saved'] / $stats['total_target']) * 100 : 0;
$stats['overall_progress'] = min(100, max(0, $stats['overall_progress']));

// Retornar os resultados
$response = [
    'goals' => $goals,
    'stats' => $stats
];

jsonResponse(true, 'Metas obtidas com sucesso', $response);
?>