# Banco de Dados FinançasPro

Este diretório contém os arquivos relacionados ao banco de dados do sistema FinançasPro de gestão financeira pessoal.

## Estrutura do Banco de Dados

O banco de dados foi projetado para armazenar todas as informações necessárias para o funcionamento do sistema, incluindo dados de usuários, transações financeiras, categorias, contas, metas e relatórios.

### Arquivos Principais

- `schema.sql`: Contém a definição completa da estrutura do banco de dados, incluindo todas as tabelas, colunas, chaves primárias e estrangeiras.
- `sample_data.sql`: Contém dados de exemplo para testes e demonstração do sistema.
- `db_connect.php`: Classe PHP para conexão com o banco de dados e funções de acesso aos dados.

### Tabelas Principais

1. **users**: Armazena informações dos usuários do sistema.
2. **categories**: Categorias de transações (receitas e despesas).
3. **accounts**: Contas financeiras dos usuários (conta corrente, poupança, etc.).
4. **transactions**: Registro de todas as transações financeiras.
5. **recurring_transactions**: Transações recorrentes (mensais, semanais, etc.).
6. **goals**: Metas financeiras dos usuários.
7. **goal_contributions**: Contribuições para as metas financeiras.
8. **budgets**: Orçamentos definidos pelos usuários.
9. **saved_reports**: Relatórios salvos pelos usuários.
10. **user_settings**: Configurações personalizadas dos usuários.
11. **notifications**: Notificações do sistema para os usuários.

## Instalação e Configuração

### Requisitos

- MySQL 5.7+ ou MariaDB 10.2+
- PHP 7.4+ com extensão PDO

### Passos para Instalação

1. Crie um banco de dados MySQL chamado `financas_pro`:

```sql
CREATE DATABASE financas_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Execute o script de criação das tabelas:

```bash
mysql -u seu_usuario -p financas_pro < schema.sql
```

3. (Opcional) Carregue os dados de exemplo:

```bash
mysql -u seu_usuario -p financas_pro < sample_data.sql
```

4. Configure as credenciais de acesso no arquivo `db_connect.php`:

```php
private $host = '104.234.65.108';
private $db_name = 'financas_pro';
private $username = 'FinanceMax';
private $password = 'financas_pro321';
```

## Diagrama de Relacionamento

O banco de dados segue a seguinte estrutura de relacionamentos:

- Um **usuário** pode ter múltiplas **categorias**, **contas**, **transações**, **metas** e **orçamentos**.
- Cada **transação** está associada a uma **categoria** e uma **conta**.
- Cada **meta** pode ter múltiplas **contribuições**.
- Cada **orçamento** está associado a uma **categoria**.

## Segurança

O sistema implementa as seguintes medidas de segurança para proteção dos dados:

- Senhas armazenadas com hash seguro (PHP password_hash)
- Sanitização de todas as entradas de dados
- Uso de prepared statements para prevenir injeção SQL
- Validação de permissões de acesso aos dados

## API de Acesso aos Dados

O arquivo `db_connect.php` fornece classes para acesso aos dados do banco:

- `Database`: Classe para conexão com o banco de dados
- `User`: Gerenciamento de usuários (registro, login, atualização)
- `Transaction`: Gerenciamento de transações financeiras
- `Category`: Gerenciamento de categorias
- `Account`: Gerenciamento de contas financeiras
- `Goal`: Gerenciamento de metas financeiras

Exemplo de uso:

```php
// Conectar ao banco de dados
$database = new Database();
$db = $database->connect();

// Criar uma nova transação
$transaction = new Transaction($db);
$transaction->user_id = 1;
$transaction->account_id = 1;
$transaction->category_id = 5;
$transaction->amount = 100.00;
$transaction->type = 'expense';
$transaction->description = 'Compras no supermercado';
$transaction->transaction_date = '2023-08-15';
$transaction->create();
```