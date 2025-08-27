<?php
/**
 * Conexão com o banco de dados e funções de acesso aos dados
 * FinançasPro - Sistema de Gestão Financeira Pessoal
 */

class Database {
    private $host = '104.234.65.108';
    private $db_name = 'financas_pro';
    private $username = 'FinanceMax';
    private $password = 'financas_pro321';
    private $conn;
    
    /**
     * Conecta ao banco de dados
     * @return PDO Objeto de conexão PDO
     */
    public function connect() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                'mysql:host=' . $this->host . ';dbname=' . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $e) {
            echo 'Erro de conexão: ' . $e->getMessage();
        }
        
        return $this->conn;
    }
}

/**
 * Classe para gerenciar usuários
 */
class User {
    private $conn;
    private $table = 'users';
    
    // Propriedades do usuário
    public $id;
    public $name;
    public $email;
    public $password;
    public $profile_image;
    public $created_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Registra um novo usuário
     * @return boolean
     */
    public function register() {
        $query = 'INSERT INTO ' . $this->table . ' 
                SET name = :name, 
                    email = :email, 
                    password_hash = :password, 
                    profile_image = :profile_image';
        
        $stmt = $this->conn->prepare($query);
        
        // Limpar e sanitizar dados
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);
        $this->profile_image = $this->profile_image ? htmlspecialchars(strip_tags($this->profile_image)) : null;
        
        // Vincular parâmetros
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':profile_image', $this->profile_image);
        
        // Executar query
        if($stmt->execute()) {
            return true;
        }
        
        // Se algo der errado
        printf("Erro: %s.\n", $stmt->error);
        return false;
    }
    
    /**
     * Login de usuário
     * @param string $email Email do usuário
     * @param string $password Senha do usuário
     * @return boolean
     */
    public function login($email, $password) {
        $query = 'SELECT id, name, email, password_hash, profile_image 
                FROM ' . $this->table . ' 
                WHERE email = :email 
                LIMIT 0,1';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->email = $row['email'];
            $hashed_password = $row['password_hash'];
            $this->profile_image = $row['profile_image'];
            
            // Verificar senha
            if(password_verify($password, $hashed_password)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Obtém dados do usuário pelo ID
     * @return boolean
     */
    public function read_single() {
        $query = 'SELECT id, name, email, profile_image, created_at 
                FROM ' . $this->table . ' 
                WHERE id = :id 
                LIMIT 0,1';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->email = $row['email'];
            $this->profile_image = $row['profile_image'];
            $this->created_at = $row['created_at'];
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Atualiza dados do usuário
     * @return boolean
     */
    public function update() {
        $query = 'UPDATE ' . $this->table . ' 
                SET name = :name, 
                    email = :email' . 
                    ($this->password ? ', password_hash = :password' : '') . 
                    ($this->profile_image ? ', profile_image = :profile_image' : '') . 
                ' WHERE id = :id';
        
        $stmt = $this->conn->prepare($query);
        
        // Limpar e sanitizar dados
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        
        // Vincular parâmetros
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id', $this->id);
        
        // Vincular senha se fornecida
        if($this->password) {
            $this->password = password_hash($this->password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $this->password);
        }
        
        // Vincular imagem de perfil se fornecida
        if($this->profile_image) {
            $this->profile_image = htmlspecialchars(strip_tags($this->profile_image));
            $stmt->bindParam(':profile_image', $this->profile_image);
        }
        
        // Executar query
        if($stmt->execute()) {
            return true;
        }
        
        // Se algo der errado
        printf("Erro: %s.\n", $stmt->error);
        return false;
    }
}

/**
 * Classe para gerenciar transações
 */
class Transaction {
    private $conn;
    private $table = 'transactions';
    
    // Propriedades da transação
    public $id;
    public $user_id;
    public $account_id;
    public $category_id;
    public $amount;
    public $type;
    public $description;
    public $transaction_date;
    public $created_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Cria uma nova transação
     * @return boolean
     */
    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' 
                SET user_id = :user_id, 
                    account_id = :account_id, 
                    category_id = :category_id, 
                    amount = :amount, 
                    type = :type, 
                    description = :description, 
                    transaction_date = :transaction_date';
        
        $stmt = $this->conn->prepare($query);
        
        // Limpar e sanitizar dados
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->account_id = htmlspecialchars(strip_tags($this->account_id));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->type = htmlspecialchars(strip_tags($this->type));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->transaction_date = htmlspecialchars(strip_tags($this->transaction_date));
        
        // Vincular parâmetros
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':account_id', $this->account_id);
        $stmt->bindParam(':category_id', $this->category_id);
        $stmt->bindParam(':amount', $this->amount);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':transaction_date', $this->transaction_date);
        
        // Executar query
        if($stmt->execute()) {
            // Atualizar saldo da conta
            $this->updateAccountBalance();
            return true;
        }
        
        // Se algo der errado
        printf("Erro: %s.\n", $stmt->error);
        return false;
    }
    
    /**
     * Atualiza o saldo da conta após uma transação
     * @return boolean
     */
    private function updateAccountBalance() {
        $query = 'UPDATE accounts 
                SET balance = balance ' . ($this->type == 'income' ? '+' : '-') . ' :amount 
                WHERE id = :account_id';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':amount', $this->amount);
        $stmt->bindParam(':account_id', $this->account_id);
        
        return $stmt->execute();
    }
    
    /**
     * Obtém todas as transações de um usuário
     * @return PDOStatement
     */
    public function read() {
        $query = 'SELECT t.id, t.user_id, t.account_id, t.category_id, t.amount, t.type, 
                       t.description, t.transaction_date, t.created_at, 
                       c.name as category_name, c.color as category_color, c.icon as category_icon, 
                       a.name as account_name 
                FROM ' . $this->table . ' t 
                LEFT JOIN categories c ON t.category_id = c.id 
                LEFT JOIN accounts a ON t.account_id = a.id 
                WHERE t.user_id = :user_id 
                ORDER BY t.transaction_date DESC';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * Obtém uma transação específica
     * @return boolean
     */
    public function read_single() {
        $query = 'SELECT t.id, t.user_id, t.account_id, t.category_id, t.amount, t.type, 
                       t.description, t.transaction_date, t.created_at, 
                       c.name as category_name, c.color as category_color, c.icon as category_icon, 
                       a.name as account_name 
                FROM ' . $this->table . ' t 
                LEFT JOIN categories c ON t.category_id = c.id 
                LEFT JOIN accounts a ON t.account_id = a.id 
                WHERE t.id = :id AND t.user_id = :user_id 
                LIMIT 0,1';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $this->id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->account_id = $row['account_id'];
            $this->category_id = $row['category_id'];
            $this->amount = $row['amount'];
            $this->type = $row['type'];
            $this->description = $row['description'];
            $this->transaction_date = $row['transaction_date'];
            $this->created_at = $row['created_at'];
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Atualiza uma transação
     * @return boolean
     */
    public function update() {
        // Primeiro, obter os dados originais da transação para reverter o saldo
        $query = 'SELECT amount, type, account_id FROM ' . $this->table . ' WHERE id = :id LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Reverter o saldo da conta original
        $query = 'UPDATE accounts 
                SET balance = balance ' . ($row['type'] == 'income' ? '-' : '+') . ' :amount 
                WHERE id = :account_id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':amount', $row['amount']);
        $stmt->bindParam(':account_id', $row['account_id']);
        $stmt->execute();
        
        // Atualizar a transação
        $query = 'UPDATE ' . $this->table . ' 
                SET account_id = :account_id, 
                    category_id = :category_id, 
                    amount = :amount, 
                    type = :type, 
                    description = :description, 
                    transaction_date = :transaction_date 
                WHERE id = :id AND user_id = :user_id';
        
        $stmt = $this->conn->prepare($query);
        
        // Limpar e sanitizar dados
        $this->account_id = htmlspecialchars(strip_tags($this->account_id));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->type = htmlspecialchars(strip_tags($this->type));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->transaction_date = htmlspecialchars(strip_tags($this->transaction_date));
        
        // Vincular parâmetros
        $stmt->bindParam(':account_id', $this->account_id);
        $stmt->bindParam(':category_id', $this->category_id);
        $stmt->bindParam(':amount', $this->amount);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':transaction_date', $this->transaction_date);
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':user_id', $this->user_id);
        
        // Executar query
        if($stmt->execute()) {
            // Atualizar o saldo da nova conta
            $query = 'UPDATE accounts 
                    SET balance = balance ' . ($this->type == 'income' ? '+' : '-') . ' :amount 
                    WHERE id = :account_id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':amount', $this->amount);
            $stmt->bindParam(':account_id', $this->account_id);
            $stmt->execute();
            
            return true;
        }
        
        // Se algo der errado
        printf("Erro: %s.\n", $stmt->error);
        return false;
    }
    
    /**
     * Exclui uma transação
     * @return boolean
     */
    public function delete() {
        // Primeiro, obter os dados da transação para reverter o saldo
        $query = 'SELECT amount, type, account_id FROM ' . $this->table . ' WHERE id = :id LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Reverter o saldo da conta
        $query = 'UPDATE accounts 
                SET balance = balance ' . ($row['type'] == 'income' ? '-' : '+') . ' :amount 
                WHERE id = :account_id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':amount', $row['amount']);
        $stmt->bindParam(':account_id', $row['account_id']);
        $stmt->execute();
        
        // Excluir a transação
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id AND user_id = :user_id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':user_id', $this->user_id);
        
        if($stmt->execute()) {
            return true;
        }
        
        // Se algo der errado
        printf("Erro: %s.\n", $stmt->error);
        return false;
    }
    
    /**
     * Obtém resumo de transações por período
     * @param string $start_date Data inicial
     * @param string $end_date Data final
     * @return array
     */
    public function getSummary($start_date, $end_date) {
        $query = 'SELECT 
                    SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as total_income,
                    SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as total_expense
                FROM ' . $this->table . ' 
                WHERE user_id = :user_id 
                AND transaction_date BETWEEN :start_date AND :end_date';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtém transações agrupadas por categoria
     * @param string $start_date Data inicial
     * @param string $end_date Data final
     * @param string $type Tipo de transação (income/expense)
     * @return PDOStatement
     */
    public function getByCategory($start_date, $end_date, $type) {
        $query = 'SELECT 
                    c.name as category_name, 
                    c.color as category_color,
                    c.icon as category_icon,
                    SUM(t.amount) as total_amount
                FROM ' . $this->table . ' t
                JOIN categories c ON t.category_id = c.id
                WHERE t.user_id = :user_id 
                AND t.type = :type
                AND t.transaction_date BETWEEN :start_date AND :end_date
                GROUP BY t.category_id
                ORDER BY total_amount DESC';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':start_date', $start_date);
        $stmt->bindParam(':end_date', $end_date);
        $stmt->execute();
        
        return $stmt;
    }
}

/**
 * Classe para gerenciar categorias
 */
class Category {
    private $conn;
    private $table = 'categories';
    
    // Propriedades da categoria
    public $id;
    public $user_id;
    public $name;
    public $type;
    public $color;
    public $icon;
    public $is_default;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Obtém todas as categorias de um usuário
     * @param string $type Tipo de categoria (income/expense/all)
     * @return PDOStatement
     */
    public function read($type = 'all') {
        $query = 'SELECT id, user_id, name, type, color, icon, is_default 
                FROM ' . $this->table . ' 
                WHERE user_id = :user_id';
        
        if($type !== 'all') {
            $query .= ' AND type = :type';
        }
        
        $query .= ' ORDER BY name ASC';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        
        if($type !== 'all') {
            $stmt->bindParam(':type', $type);
        }
        
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * Cria uma nova categoria
     * @return boolean
     */
    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' 
                SET user_id = :user_id, 
                    name = :name, 
                    type = :type, 
                    color = :color, 
                    icon = :icon, 
                    is_default = :is_default';
        
        $stmt = $this->conn->prepare($query);
        
        // Limpar e sanitizar dados
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->type = htmlspecialchars(strip_tags($this->type));
        $this->color = htmlspecialchars(strip_tags($this->color));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        $this->is_default = $this->is_default ? 1 : 0;
        
        // Vincular parâmetros
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':color', $this->color);
        $stmt->bindParam(':icon', $this->icon);
        $stmt->bindParam(':is_default', $this->is_default);
        
        // Executar query
        if($stmt->execute()) {
            return true;
        }
        
        // Se algo der errado
        printf("Erro: %s.\n", $stmt->error);
        return false;
    }
}

/**
 * Classe para gerenciar contas financeiras
 */
class Account {
    private $conn;
    private $table = 'accounts';
    
    // Propriedades da conta
    public $id;
    public $user_id;
    public $name;
    public $type;
    public $balance;
    public $currency;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Obtém todas as contas de um usuário
     * @return PDOStatement
     */
    public function read() {
        $query = 'SELECT id, user_id, name, type, balance, currency 
                FROM ' . $this->table . ' 
                WHERE user_id = :user_id 
                ORDER BY name ASC';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * Cria uma nova conta
     * @return boolean
     */
    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' 
                SET user_id = :user_id, 
                    name = :name, 
                    type = :type, 
                    balance = :balance, 
                    currency = :currency';
        
        $stmt = $this->conn->prepare($query);
        
        // Limpar e sanitizar dados
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->type = htmlspecialchars(strip_tags($this->type));
        $this->balance = htmlspecialchars(strip_tags($this->balance));
        $this->currency = htmlspecialchars(strip_tags($this->currency));
        
        // Vincular parâmetros
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':balance', $this->balance);
        $stmt->bindParam(':currency', $this->currency);
        
        // Executar query
        if($stmt->execute()) {
            return true;
        }
        
        // Se algo der errado
        printf("Erro: %s.\n", $stmt->error);
        return false;
    }
}

/**
 * Classe para gerenciar metas financeiras
 */
class Goal {
    private $conn;
    private $table = 'goals';
    
    // Propriedades da meta
    public $id;
    public $user_id;
    public $name;
    public $target_amount;
    public $current_amount;
    public $start_date;
    public $target_date;
    public $category;
    public $icon;
    public $color;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Obtém todas as metas de um usuário
     * @return PDOStatement
     */
    public function read() {
        $query = 'SELECT g.id, g.user_id, g.name, g.target_amount, g.current_amount, 
                       g.start_date, g.target_date, g.category, g.icon, g.color,
                       (g.current_amount / g.target_amount * 100) as progress,
                       DATEDIFF(g.target_date, CURDATE()) as days_remaining
                FROM ' . $this->table . ' g 
                WHERE g.user_id = :user_id 
                ORDER BY g.target_date ASC';
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    /**
     * Cria uma nova meta
     * @return boolean
     */
    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' 
                SET user_id = :user_id, 
                    name = :name, 
                    target_amount = :target_amount, 
                    current_amount = :current_amount, 
                    start_date = :start_date, 
                    target_date = :target_date, 
                    category = :category, 
                    icon = :icon, 
                    color = :color';
        
        $stmt = $this->conn->prepare($query);
        
        // Limpar e sanitizar dados
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->target_amount = htmlspecialchars(strip_tags($this->target_amount));
        $this->current_amount = htmlspecialchars(strip_tags($this->current_amount));
        $this->start_date = htmlspecialchars(strip_tags($this->start_date));
        $this->target_date = htmlspecialchars(strip_tags($this->target_date));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        $this->color = htmlspecialchars(strip_tags($this->color));
        
        // Vincular parâmetros
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':target_amount', $this->target_amount);
        $stmt->bindParam(':current_amount', $this->current_amount);
        $stmt->bindParam(':start_date', $this->start_date);
        $stmt->bindParam(':target_date', $this->target_date);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':icon', $this->icon);
        $stmt->bindParam(':color', $this->color);
        
        // Executar query
        if($stmt->execute()) {
            return true;
        }
        
        // Se algo der errado
        printf("Erro: %s.\n", $stmt->error);
        return false;
    }
    
    /**
     * Adiciona uma contribuição a uma meta
     * @param float $amount Valor da contribuição
     * @param string $notes Notas sobre a contribuição
     * @return boolean
     */
    public function addContribution($amount, $notes = '') {
        // Iniciar transação
        $this->conn->beginTransaction();
        
        try {
            // Atualizar o valor atual da meta
            $query = 'UPDATE ' . $this->table . ' 
                    SET current_amount = current_amount + :amount 
                    WHERE id = :id AND user_id = :user_id';
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':id', $this->id);
            $stmt->bindParam(':user_id', $this->user_id);
            $stmt->execute();
            
            // Registrar a contribuição
            $query = 'INSERT INTO goal_contributions 
                    SET goal_id = :goal_id, 
                        user_id = :user_id, 
                        amount = :amount, 
                        contribution_date = CURDATE(), 
                        notes = :notes';
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':goal_id', $this->id);
            $stmt->bindParam(':user_id', $this->user_id);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':notes', $notes);
            $stmt->execute();
            
            // Confirmar transação
            $this->conn->commit();
            return true;
        } catch(Exception $e) {
            // Reverter transação em caso de erro
            $this->conn->rollBack();
            return false;
        }
    }
}
?>