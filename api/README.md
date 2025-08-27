# API FinançasPro

Este diretório contém os endpoints da API RESTful do sistema FinançasPro de gestão financeira pessoal.

## Estrutura da API

A API foi desenvolvida em PHP e segue os princípios RESTful, fornecendo endpoints para todas as funcionalidades do sistema.

### Arquivos Principais

- `config.php`: Configurações gerais da API, incluindo cabeçalhos CORS, funções de autenticação JWT e funções utilitárias.

### Endpoints Disponíveis

#### Autenticação

- `auth/login.php`: Autenticação de usuários existentes
- `auth/register.php`: Registro de novos usuários

#### Transações

- `transactions/read.php`: Obter transações do usuário com filtros
- `transactions/create.php`: Criar uma nova transação

#### Metas Financeiras

- `goals/read.php`: Obter metas financeiras do usuário
- `goals/contribute.php`: Adicionar contribuição a uma meta

#### Dashboard

- `dashboard/summary.php`: Obter resumo financeiro para o dashboard

## Autenticação

A API utiliza autenticação baseada em tokens JWT (JSON Web Tokens). Para acessar endpoints protegidos, é necessário incluir o token no cabeçalho da requisição:

```
Authorization: Bearer {seu_token_jwt}
```

O token é obtido através do endpoint de login e tem validade de 1 hora.

## Formato das Respostas

Todas as respostas da API seguem o mesmo formato JSON:

```json
{
  "success": true|false,
  "message": "Mensagem descritiva",
  "data": { ... } // Opcional, presente apenas em caso de sucesso
}
```

## Códigos de Status HTTP

- `200 OK`: Requisição bem-sucedida
- `201 Created`: Recurso criado com sucesso
- `400 Bad Request`: Erro na requisição (dados inválidos)
- `401 Unauthorized`: Erro de autenticação (token inválido ou expirado)
- `404 Not Found`: Recurso não encontrado
- `405 Method Not Allowed`: Método HTTP não permitido
- `409 Conflict`: Conflito (ex: email já em uso)
- `500 Internal Server Error`: Erro interno do servidor

## Exemplos de Uso

### Login

**Requisição:**

```
POST /api/auth/login.php
Content-Type: application/json

{
  "email": "usuario@exemplo.com",
  "password": "senha123"
}
```

**Resposta:**

```json
{
  "success": true,
  "message": "Login realizado com sucesso",
  "data": {
    "id": 1,
    "name": "Nome do Usuário",
    "email": "usuario@exemplo.com",
    "profile_image": null,
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

### Criar Transação

**Requisição:**

```
POST /api/transactions/create.php
Content-Type: application/json
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...

{
  "account_id": 1,
  "category_id": 5,
  "amount": 150.00,
  "type": "expense",
  "description": "Compras no supermercado",
  "transaction_date": "2023-08-15"
}
```

**Resposta:**

```json
{
  "success": true,
  "message": "Transação criada com sucesso",
  "data": {
    "id": 123,
    "user_id": 1,
    "account_id": 1,
    "category_id": 5,
    "amount": 150,
    "type": "expense",
    "description": "Compras no supermercado",
    "transaction_date": "2023-08-15"
  }
}
```

### Obter Resumo do Dashboard

**Requisição:**

```
GET /api/dashboard/summary.php?period=month
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

**Resposta:**

```json
{
  "success": true,
  "message": "Resumo do dashboard obtido com sucesso",
  "data": {
    "period": {
      "name": "month",
      "start_date": "2023-08-01",
      "end_date": "2023-08-31"
    },
    "summary": {
      "total_balance": 14000,
      "income": {
        "current": 4530,
        "previous": 4200,
        "variation": 7.86
      },
      "expense": {
        "current": 2740,
        "previous": 2500,
        "variation": 9.6
      },
      "balance": {
        "current": 1790,
        "previous": 1700,
        "variation": 5.29
      }
    },
    "recent_transactions": [...],
    "expense_categories": [...],
    "income_categories": [...],
    "monthly_evolution": [...],
    "upcoming_goals": [...]
  }
}
```

## Segurança

A API implementa as seguintes medidas de segurança:

- Autenticação baseada em tokens JWT
- Sanitização de todas as entradas de dados
- Validação de permissões de acesso aos dados
- Uso de prepared statements para prevenir injeção SQL
- Cabeçalhos CORS configurados adequadamente

## Requisitos

- PHP 7.4+
- Extensão PDO para MySQL
- Banco de dados MySQL 5.7+ ou MariaDB 10.2+

## Configuração

Para configurar a API, edite o arquivo `config.php` e ajuste as configurações conforme necessário, especialmente a chave secreta para os tokens JWT:

```php
$secret_key = 'sua_chave_secreta_aqui';
```

Em um ambiente de produção, é recomendável armazenar essa chave em uma variável de ambiente.