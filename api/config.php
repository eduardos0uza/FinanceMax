<?php
/**
 * Configurações da API
 * FinançasPro - Sistema de Gestão Financeira Pessoal
 */

// Cabeçalhos para permitir acesso à API
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');

// Se for uma requisição OPTIONS, retornar apenas os cabeçalhos
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Definir fuso horário
date_default_timezone_set('America/Sao_Paulo');

// Incluir arquivo de conexão com o banco de dados
require_once '../database/db_connect.php';

// Função para gerar resposta JSON
function jsonResponse($success, $message, $data = null, $code = 200) {
    http_response_code($code);
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit;
}

// Função para validar token JWT
function validateToken() {
    // Verificar se o cabeçalho Authorization está presente
    if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
        jsonResponse(false, 'Token não fornecido', null, 401);
    }
    
    // Obter o token do cabeçalho
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
    $token = str_replace('Bearer ', '', $authHeader);
    
    // Obter a chave secreta
    if (file_exists('../config/database.php')) {
        require_once '../config/database.php';
        $secret_key = defined('SECRET_KEY') ? SECRET_KEY : 'chave_secreta_financaspro_2023';
    } else {
        $secret_key = 'chave_secreta_financaspro_2023';
    }
    
    // Verificar se o token é válido (implementação simplificada)
    // Em um ambiente de produção, use uma biblioteca JWT adequada
    try {
        // Decodificar o token (implementação simplificada)
        $tokenParts = explode('.', $token);
        if (count($tokenParts) !== 3) {
            throw new Exception('Token inválido');
        }
        
        $payload = base64_decode($tokenParts[1]);
        $data = json_decode($payload, true);
        
        // Verificar se o token expirou
        if (!isset($data['exp']) || $data['exp'] < time()) {
            throw new Exception('Token expirado');
        }
        
        // Retornar os dados do usuário
        return $data;
    } catch (Exception $e) {
        jsonResponse(false, $e->getMessage(), null, 401);
    }
}

// Função para gerar token JWT
function generateToken($user_id, $name, $email) {
    // Chave secreta para assinar o token
    // Verificar se existe arquivo de configuração com a chave secreta
    if (file_exists('../config/database.php')) {
        require_once '../config/database.php';
        $secret_key = defined('SECRET_KEY') ? SECRET_KEY : 'chave_secreta_financaspro_2023';
    } else {
        $secret_key = 'chave_secreta_financaspro_2023';
    }
    
    // Definir os dados do payload
    $payload = [
        'iss' => 'financas_pro',  // emissor
        'iat' => time(),           // emitido em
        'exp' => time() + 3600,    // expira em (1 hora)
        'user_id' => $user_id,
        'name' => $name,
        'email' => $email
    ];
    
    // Codificar o cabeçalho
    $header = [
        'alg' => 'HS256',
        'typ' => 'JWT'
    ];
    $header_encoded = base64_encode(json_encode($header));
    
    // Codificar o payload
    $payload_encoded = base64_encode(json_encode($payload));
    
    // Criar a assinatura
    $signature = hash_hmac('sha256', "$header_encoded.$payload_encoded", $secret_key, true);
    $signature_encoded = base64_encode($signature);
    
    // Criar o token
    $token = "$header_encoded.$payload_encoded.$signature_encoded";
    
    return $token;
}

// Função para obter dados da requisição
function getRequestData() {
    // Obter dados do corpo da requisição
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    // Se não houver dados JSON, usar dados do formulário
    if ($data === null) {
        $data = $_POST;
    }
    
    return $data;
}

// Função para sanitizar dados de entrada
function sanitizeInput($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = sanitizeInput($value);
        }
    } else {
        $data = htmlspecialchars(strip_tags($data));
    }
    
    return $data;
}
?>