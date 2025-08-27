# Instruções de Instalação - FinançasPro

Este documento contém as instruções para instalação e configuração do sistema FinançasPro de gestão financeira pessoal.

## Requisitos do Sistema

- Servidor web (Apache, Nginx, etc.)
- PHP 7.4 ou superior
- MySQL 5.7+ ou MariaDB 10.2+
- Extensões PHP: PDO, mysqli, json

## Passos para Instalação

### 1. Configuração do Banco de Dados

1. Crie um banco de dados MySQL para o sistema:

```sql
CREATE DATABASE financas_pro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Importe o esquema do banco de dados:

```bash
mysql -u seu_usuario -p financas_pro < database/schema.sql
```

3. (Opcional) Importe os dados de exemplo para testes:

```bash
mysql -u seu_usuario -p financas_pro < database/sample_data.sql
```

### 2. Configuração da Conexão com o Banco de Dados

Edite o arquivo `database/db_connect.php` e atualize as credenciais de acesso ao banco de dados:

```php
private $host = 'localhost';     // Servidor do banco de dados
private $db_name = 'financas_pro'; // Nome do banco de dados
private $username = 'root';      // Usuário do banco de dados
private $password = '';          // Senha do banco de dados
```

### 3. Configuração da API

Edite o arquivo `api/config.php` e atualize a chave secreta para os tokens JWT:

```php
$secret_key = 'financas_pro_secret_key'; // Altere para uma chave segura
```

Em um ambiente de produção, é recomendável armazenar essa chave em uma variável de ambiente.

### 4. Configuração do Servidor Web

#### Apache

Crie ou edite o arquivo `.htaccess` na raiz do projeto:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Redirecionar todas as requisições para arquivos ou diretórios inexistentes para index.html
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^ index.html [L]
    
    # Permitir acesso direto à API
    RewriteRule ^api/ - [L]
</IfModule>

# Configurações de CORS para a API
<IfModule mod_headers.c>
    <FilesMatch "\.(php)$">
        Header set Access-Control-Allow-Origin "*"
        Header set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
        Header set Access-Control-Allow-Headers "Origin, X-Requested-With, Content-Type, Accept, Authorization"
    </FilesMatch>
</IfModule>
```

#### Nginx

Adicione a seguinte configuração ao seu arquivo de configuração do Nginx:

```nginx
server {
    listen 80;
    server_name seu_dominio.com;
    root /caminho/para/financas_pro;
    index index.html index.php;
    
    location / {
        try_files $uri $uri/ /index.html;
    }
    
    location /api/ {
        try_files $uri $uri/ /api/index.php?$query_string;
        
        # Configurações de CORS para a API
        add_header 'Access-Control-Allow-Origin' '*';
        add_header 'Access-Control-Allow-Methods' 'GET, POST, PUT, DELETE, OPTIONS';
        add_header 'Access-Control-Allow-Headers' 'Origin, X-Requested-With, Content-Type, Accept, Authorization';
        
        if ($request_method = 'OPTIONS') {
            add_header 'Access-Control-Allow-Origin' '*';
            add_header 'Access-Control-Allow-Methods' 'GET, POST, PUT, DELETE, OPTIONS';
            add_header 'Access-Control-Allow-Headers' 'Origin, X-Requested-With, Content-Type, Accept, Authorization';
            add_header 'Access-Control-Max-Age' 1728000;
            add_header 'Content-Type' 'text/plain charset=UTF-8';
            add_header 'Content-Length' 0;
            return 204;
        }
    }
    
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock; # Ajuste conforme sua versão do PHP
    }
    
    location ~ /\.ht {
        deny all;
    }
}
```

### 5. Permissões de Arquivos

Certifique-se de que o servidor web tenha permissões adequadas para os diretórios e arquivos do projeto:

```bash
chmod -R 755 /caminho/para/financas_pro
chown -R www-data:www-data /caminho/para/financas_pro # Ajuste conforme o usuário do seu servidor web
```

## Testando a Instalação

1. Acesse o sistema pelo navegador: `http://seu_dominio.com` ou `http://localhost` se estiver em ambiente local.

2. Teste a API com uma requisição para o endpoint de login:

```bash
curl -X POST http://seu_dominio.com/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"joao@email.com","password":"senha123"}'
```

Se a instalação foi bem-sucedida, você deverá receber uma resposta JSON com um token de autenticação.

## Solução de Problemas

### Erro de Conexão com o Banco de Dados

Verifique se:
- As credenciais do banco de dados estão corretas
- O servidor MySQL está em execução
- O banco de dados `financas_pro` foi criado
- O usuário do banco de dados tem permissões adequadas

### Erro de Permissão de Arquivos

Verifique se o servidor web tem permissões de leitura e escrita nos diretórios necessários:

```bash
chmod -R 755 /caminho/para/financas_pro
chmod -R 777 /caminho/para/financas_pro/uploads # Se houver um diretório de uploads
```

### Problemas com CORS

Se estiver enfrentando problemas de CORS ao acessar a API, verifique se os cabeçalhos CORS estão configurados corretamente no servidor web e no arquivo `api/config.php`.

## Próximos Passos

Após a instalação bem-sucedida:

1. Crie uma conta de administrador
2. Configure as categorias padrão
3. Explore o dashboard e as funcionalidades do sistema
4. Personalize o sistema conforme suas necessidades

## Suporte

Para obter suporte ou relatar problemas, entre em contato através do email: suporte@financaspro.com.br