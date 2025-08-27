#!/bin/bash

echo "==================================================="
echo "          INSTALADOR FINANCASPRO"
echo "==================================================="
echo ""

# Verificar se o MySQL está instalado
if ! command -v mysql &> /dev/null; then
    echo "[ERRO] MySQL não encontrado. Por favor, instale o MySQL antes de continuar."
    echo "Você pode instalar o MySQL com: sudo apt install mysql-server (Ubuntu/Debian)"
    echo "ou: sudo yum install mysql-server (CentOS/RHEL)"
    exit 1
fi

# Verificar se o PHP está instalado
if ! command -v php &> /dev/null; then
    echo "[ERRO] PHP não encontrado. Por favor, instale o PHP antes de continuar."
    echo "Você pode instalar o PHP com: sudo apt install php php-mysql (Ubuntu/Debian)"
    echo "ou: sudo yum install php php-mysql (CentOS/RHEL)"
    exit 1
fi

echo "[INFO] Verificando requisitos... OK"
echo ""

# Configuração do banco de dados
DB_HOST="104.234.65.108"
DB_USER="FinanceMax"
DB_PASS="financas_pro321"
DB_NAME="financas_pro"

echo "Host do banco de dados: $DB_HOST"
echo "Usuário do banco de dados: $DB_USER"
echo "Nome do banco de dados: $DB_NAME"

echo ""
echo "[INFO] Criando banco de dados $DB_NAME..."

# Criar o banco de dados
mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if [ $? -ne 0 ]; then
    echo "[ERRO] Falha ao criar o banco de dados."
    exit 1
fi

echo "[INFO] Importando estrutura do banco de dados..."

# Importar o esquema do banco de dados
mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < database/schema.sql
if [ $? -ne 0 ]; then
    echo "[ERRO] Falha ao importar o esquema do banco de dados."
    exit 1
fi

echo "[INFO] Importando dados de exemplo..."

# Importar dados de exemplo
mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < database/sample_data.sql
if [ $? -ne 0 ]; then
    echo "[ERRO] Falha ao importar os dados de exemplo."
    exit 1
fi

echo "[INFO] Configurando arquivos de conexão..."

# Criar diretório de configuração se não existir
mkdir -p config

# Gerar uma chave secreta aleatória
SECRET_KEY=$(cat /dev/urandom | tr -dc 'a-zA-Z0-9' | fold -w 32 | head -n 1)

# Criar arquivo de configuração
cat > config/database.php << EOF
<?php
// Arquivo gerado automaticamente pelo instalador
// Configurações de conexão com o banco de dados
define('DB_HOST', '$DB_HOST');
define('DB_NAME', '$DB_NAME');
define('DB_USER', '$DB_USER');
define('DB_PASS', '$DB_PASS');
define('SECRET_KEY', '$SECRET_KEY');
?>
EOF

echo "[INFO] Configuração concluída com sucesso!"
echo ""
echo "[INFO] Iniciando servidor PHP na porta 8000..."
echo "[INFO] Acesse o sistema em: http://localhost:8000"
echo "[INFO] Pressione CTRL+C para encerrar o servidor quando terminar."
echo ""

# Iniciar o servidor PHP
php -S localhost:8000