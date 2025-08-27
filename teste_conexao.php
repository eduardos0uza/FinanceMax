<?php
// Ativar exibição de erros
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir arquivo de conexão com o banco de dados
require_once 'database/db_connect.php';

// Tentar conectar ao banco de dados
try {
    $database = new Database();
    $db = $database->connect();
    echo "<h2>Conexão com o banco de dados estabelecida com sucesso!</h2>";
    echo "<p>Host: {$database->host}</p>";
    echo "<p>Banco de dados: {$database->db_name}</p>";
    echo "<p>Usuário: {$database->username}</p>";
    
    // Verificar se a tabela users existe
    $query = "SHOW TABLES LIKE 'users'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "<p>Tabela 'users' encontrada.</p>";
        
        // Contar usuários
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "<p>Total de usuários: {$row['total']}</p>";
    } else {
        echo "<p>Tabela 'users' não encontrada. Verifique se o banco de dados foi inicializado corretamente.</p>";
    }
    
    // Verificar se a classe User existe
    if (file_exists('api/models/User.php')) {
        echo "<p>Arquivo 'api/models/User.php' encontrado.</p>";
        
        // Incluir a classe User
        require_once 'api/models/User.php';
        
        // Verificar se a classe User pode ser instanciada
        try {
            $user = new User($db);
            echo "<p>Classe User instanciada com sucesso.</p>";
        } catch (Exception $e) {
            echo "<p>Erro ao instanciar a classe User: {$e->getMessage()}</p>";
        }
    } else {
        echo "<p>Arquivo 'api/models/User.php' não encontrado.</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>Erro de conexão com o banco de dados:</h2>";
    echo "<p>{$e->getMessage()}</p>";
}
?>

<p><a href="index.html">Voltar para a página inicial</a></p>