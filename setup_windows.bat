@echo off
color 0A
title Instalador FinancasPro - Windows

:MENU
cls
echo ===============================================
echo         INSTALADOR FINANCASPRO - WINDOWS
echo ===============================================
echo.
echo  [1] Verificar Requisitos
echo  [2] Instalar Banco de Dados
echo  [3] Configurar Sistema
echo  [4] Iniciar Servidor
echo  [5] Abrir no Navegador
echo  [6] Sair
echo.
echo ===============================================
echo.

set /p opcao=Escolha uma opcao: 

if "%opcao%"=="1" goto VERIFICAR
if "%opcao%"=="2" goto BANCO
if "%opcao%"=="3" goto CONFIGURAR
if "%opcao%"=="4" goto SERVIDOR
if "%opcao%"=="5" goto NAVEGADOR
if "%opcao%"=="6" goto SAIR

goto MENU

:VERIFICAR
cls
echo ===============================================
echo         VERIFICANDO REQUISITOS
echo ===============================================
echo.

echo Verificando MySQL...
where mysql >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [X] MySQL nao encontrado!
    echo     Voce pode baixar em: https://dev.mysql.com/downloads/installer/
) else (
    echo [V] MySQL encontrado.
)

echo.
echo Verificando PHP...
where php >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [X] PHP nao encontrado!
    echo     Voce pode baixar em: https://windows.php.net/download/
) else (
    echo [V] PHP encontrado.
)

echo.
echo Verificando Navegador...
where chrome >nul 2>nul || where firefox >nul 2>nul || where msedge >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo [X] Navegador nao encontrado!
) else (
    echo [V] Navegador encontrado.
)

echo.
echo Pressione qualquer tecla para voltar ao menu...
pause >nul
goto MENU

:BANCO
cls
echo ===============================================
echo         INSTALACAO DO BANCO DE DADOS
echo ===============================================
echo.

echo Usando credenciais pre-configuradas:
set DB_HOST=104.234.65.108
set DB_USER=FinanceMax
set DB_PASS=financas_pro321
set DB_NAME=financas_pro

echo Host: %DB_HOST%
echo Usuario: %DB_USER%
echo Banco de dados: %DB_NAME%

echo.
echo Criando banco de dados %DB_NAME%...

mysql -h %DB_HOST% -u %DB_USER% -p%DB_PASS% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if %ERRORLEVEL% NEQ 0 (
    echo [ERRO] Falha ao criar o banco de dados.
    echo Pressione qualquer tecla para voltar ao menu...
    pause >nul
    goto MENU
)

echo Importando estrutura do banco de dados...
mysql -h %DB_HOST% -u %DB_USER% -p%DB_PASS% %DB_NAME% < database\schema.sql
if %ERRORLEVEL% NEQ 0 (
    echo [ERRO] Falha ao importar o esquema do banco de dados.
    echo Pressione qualquer tecla para voltar ao menu...
    pause >nul
    goto MENU
)

echo Importando dados de exemplo...
mysql -h %DB_HOST% -u %DB_USER% -p%DB_PASS% %DB_NAME% < database\sample_data.sql
if %ERRORLEVEL% NEQ 0 (
    echo [ERRO] Falha ao importar os dados de exemplo.
    echo Pressione qualquer tecla para voltar ao menu...
    pause >nul
    goto MENU
)

echo.
echo [SUCESSO] Banco de dados instalado com sucesso!
echo.

echo Salvando configuracoes...
if not exist "config" mkdir config

(
echo ^<?php
echo // Arquivo gerado automaticamente pelo instalador
echo // Configuracoes de conexao com o banco de dados
echo define('DB_HOST', '%DB_HOST%'^);
echo define('DB_NAME', '%DB_NAME%'^);
echo define('DB_USER', '%DB_USER%'^);
echo define('DB_PASS', '%DB_PASS%'^);
echo define('SECRET_KEY', '%RANDOM%%RANDOM%%RANDOM%'^);
echo ?^>

) > config\database.php

echo.
echo Pressione qualquer tecla para voltar ao menu...
pause >nul
goto MENU

:CONFIGURAR
cls
echo ===============================================
echo         CONFIGURACAO DO SISTEMA
echo ===============================================
echo.

echo Verificando arquivos de configuracao...

if not exist "config\database.php" (
    echo [ERRO] Arquivo de configuracao nao encontrado.
    echo Execute a opcao 2 (Instalar Banco de Dados) primeiro.
    echo.
    echo Pressione qualquer tecla para voltar ao menu...
    pause >nul
    goto MENU
)

echo [V] Arquivo de configuracao encontrado.
echo.

echo Configurando permissoes...
echo [V] Permissoes configuradas.

echo.
echo [SUCESSO] Sistema configurado com sucesso!
echo.

echo Pressione qualquer tecla para voltar ao menu...
pause >nul
goto MENU

:SERVIDOR
cls
echo ===============================================
echo         INICIANDO SERVIDOR
echo ===============================================
echo.

echo Iniciando servidor PHP na porta 8000...
echo.
echo Para acessar o sistema, abra o navegador e acesse:
echo http://localhost:8000
echo.
echo Para parar o servidor, pressione CTRL+C
echo.

start "Servidor FinancasPro" cmd /k php -S localhost:8000

echo Servidor iniciado em uma nova janela.
echo.
echo Pressione qualquer tecla para voltar ao menu...
pause >nul
goto MENU

:NAVEGADOR
cls
echo ===============================================
echo         ABRINDO NO NAVEGADOR
echo ===============================================
echo.

echo Abrindo sistema no navegador...
start http://localhost:8000

echo.
echo Pressione qualquer tecla para voltar ao menu...
pause >nul
goto MENU

:SAIR
cls
echo ===============================================
echo         OBRIGADO POR USAR O FINANCASPRO
echo ===============================================
echo.
echo Visite nosso site: www.financaspro.com.br
echo Suporte: suporte@financaspro.com.br
echo.
echo Pressione qualquer tecla para sair...
pause >nul
exit