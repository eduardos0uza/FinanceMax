<?php
/**
 * API de Login
 * FinançasPro - Sistema de Gestão Financeira Pessoal
 */

// Incluir arquivo de configuração
require_once '../config.php';

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Método não permitido', null, 405);
}

// Obter dados da requisição
$data = getRequestData();

// Verificar se os campos obrigatórios foram fornecidos
if (!isset($data['email']) || !isset($data['password'])) {
    jsonResponse(false, 'Email e senha são obrigatórios', null, 400);
}

// Sanitizar dados de entrada
$email = sanitizeInput($data['email']);
$password = sanitizeInput($data['password']);

// Validar email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Email inválido', null, 400);
}

// Conectar ao banco de dados
$database = new Database();
$db = $database->connect();

// Criar objeto de usuário
$user = new User($db);

// Tentar fazer login
if ($user->login($email, $password)) {
    // Gerar token JWT
    $token = generateToken($user->id, $user->name, $user->email);
    
    // Retornar dados do usuário e token
    $userData = [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'profile_image' => $user->profile_image,
        'token' => $token
    ];
    
    jsonResponse(true, 'Login realizado com sucesso', $userData);
} else {
    jsonResponse(false, 'Email ou senha incorretos', null, 401);
}
?>