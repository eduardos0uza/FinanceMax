<?php
/**
 * API de Registro de Usuários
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
if (!isset($data['name']) || !isset($data['email']) || !isset($data['password'])) {
    jsonResponse(false, 'Nome, email e senha são obrigatórios', null, 400);
}

// Sanitizar dados de entrada
$name = sanitizeInput($data['email']);
$email = sanitizeInput($data['email']);
$password = sanitizeInput($data['password']);
$profile_image = isset($data['profile_image']) ? sanitizeInput($data['profile_image']) : null;

// Validar email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(false, 'Email inválido', null, 400);
}

// Validar senha (mínimo 8 caracteres)
if (strlen($password) < 8) {
    jsonResponse(false, 'A senha deve ter pelo menos 8 caracteres', null, 400);
}

// Conectar ao banco de dados
$database = new Database();
$db = $database->connect();

// Verificar se o email já está em uso
$query = 'SELECT id FROM users WHERE email = :email LIMIT 0,1';
$stmt = $db->prepare($query);
$stmt->bindParam(':email', $email);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    jsonResponse(false, 'Este email já está em uso', null, 409);
}

// Criar objeto de usuário
$user = new User($db);
$user->name = $name;
$user->email = $email;
$user->password = $password;
$user->profile_image = $profile_image;

// Tentar registrar o usuário
if ($user->register()) {
    // Obter o ID do usuário recém-criado
    $user_id = $db->lastInsertId();
    
    // Criar categorias padrão para o usuário
    createDefaultCategories($db, $user_id);
    
    // Criar conta padrão para o usuário
    createDefaultAccount($db, $user_id);
    
    // Gerar token JWT
    $token = generateToken($user_id, $name, $email);
    
    // Retornar dados do usuário e token
    $userData = [
        'id' => $user_id,
        'name' => $name,
        'email' => $email,
        'profile_image' => $profile_image,
        'token' => $token
    ];
    
    jsonResponse(true, 'Usuário registrado com sucesso', $userData, 201);
} else {
    jsonResponse(false, 'Erro ao registrar usuário', null, 500);
}

/**
 * Cria categorias padrão para um novo usuário
 * @param PDO $db Conexão com o banco de dados
 * @param int $user_id ID do usuário
 */
function createDefaultCategories($db, $user_id) {
    // Categorias de receita
    $incomeCategories = [
        ['Salário', '#4CAF50', 'fa-money-bill'],
        ['Freelance', '#8BC34A', 'fa-laptop-code'],
        ['Investimentos', '#009688', 'fa-chart-line'],
        ['Outros Ganhos', '#2196F3', 'fa-plus-circle']
    ];
    
    // Categorias de despesa
    $expenseCategories = [
        ['Moradia', '#F44336', 'fa-home'],
        ['Alimentação', '#FF9800', 'fa-utensils'],
        ['Transporte', '#795548', 'fa-car'],
        ['Lazer', '#9C27B0', 'fa-film'],
        ['Saúde', '#E91E63', 'fa-heartbeat'],
        ['Educação', '#3F51B5', 'fa-graduation-cap'],
        ['Compras', '#607D8B', 'fa-shopping-cart'],
        ['Contas', '#F44336', 'fa-file-invoice']
    ];
    
    // Inserir categorias de receita
    foreach ($incomeCategories as $cat) {
        $category = new Category($db);
        $category->user_id = $user_id;
        $category->name = $cat[0];
        $category->type = 'income';
        $category->color = $cat[1];
        $category->icon = $cat[2];
        $category->is_default = true;
        $category->create();
    }
    
    // Inserir categorias de despesa
    foreach ($expenseCategories as $cat) {
        $category = new Category($db);
        $category->user_id = $user_id;
        $category->name = $cat[0];
        $category->type = 'expense';
        $category->color = $cat[1];
        $category->icon = $cat[2];
        $category->is_default = true;
        $category->create();
    }
}

/**
 * Cria uma conta padrão para um novo usuário
 * @param PDO $db Conexão com o banco de dados
 * @param int $user_id ID do usuário
 */
function createDefaultAccount($db, $user_id) {
    $account = new Account($db);
    $account->user_id = $user_id;
    $account->name = 'Conta Principal';
    $account->type = 'checking';
    $account->balance = 0.00;
    $account->currency = 'BRL';
    $account->create();
}
?>