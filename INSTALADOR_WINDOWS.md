# Instalador Windows - FinançasPro

Este documento contém instruções para utilizar o instalador Windows do sistema FinançasPro.

## Requisitos

- Windows 7, 8, 10 ou 11
- MySQL 5.7+ ou MariaDB 10.2+
- PHP 7.4 ou superior
- Navegador web moderno (Chrome, Firefox, Edge)

## Como Usar o Instalador

1. Dê um duplo clique no arquivo `setup_windows.bat` para iniciar o instalador.

2. O instalador apresentará um menu com as seguintes opções:

   ![Menu do Instalador](img/instalador_menu.png)

   - **[1] Verificar Requisitos**: Verifica se o MySQL, PHP e um navegador web estão instalados no sistema.
   - **[2] Instalar Banco de Dados**: Configura o banco de dados MySQL, cria as tabelas e importa dados de exemplo.
   - **[3] Configurar Sistema**: Verifica e configura os arquivos de configuração do sistema.
   - **[4] Iniciar Servidor**: Inicia o servidor PHP embutido na porta 8000.
   - **[5] Abrir no Navegador**: Abre o sistema no navegador padrão.
   - **[6] Sair**: Encerra o instalador.

## Passo a Passo para Instalação

### 1. Verificar Requisitos

Selecione a opção **[1]** para verificar se todos os requisitos estão instalados no seu sistema.

- Se algum requisito estiver faltando, o instalador indicará como baixá-lo e instalá-lo.
- Certifique-se de que o MySQL e o PHP estão no PATH do sistema para que possam ser executados a partir do prompt de comando.

### 2. Instalar Banco de Dados

Selecione a opção **[2]** para configurar o banco de dados:

- Digite o host do banco de dados (padrão: localhost)
- Digite o usuário do banco de dados (padrão: root)
- Digite a senha do banco de dados
- Digite o nome do banco de dados (padrão: financas_pro)

O instalador irá:
- Criar o banco de dados
- Importar a estrutura do banco de dados
- Importar dados de exemplo
- Criar o arquivo de configuração

### 3. Configurar Sistema

Selecione a opção **[3]** para verificar e configurar os arquivos de configuração do sistema.

### 4. Iniciar Servidor

Selecione a opção **[4]** para iniciar o servidor PHP embutido na porta 8000.

- O servidor será iniciado em uma nova janela do prompt de comando.
- Para parar o servidor, pressione CTRL+C na janela do servidor ou feche-a.

### 5. Abrir no Navegador

Selecione a opção **[5]** para abrir o sistema no navegador padrão.

- O sistema será aberto no endereço http://localhost:8000

## Solução de Problemas

### Erro ao Criar o Banco de Dados

- Verifique se o MySQL está em execução
- Verifique se as credenciais fornecidas estão corretas
- Verifique se o usuário tem permissões para criar bancos de dados

### Erro ao Iniciar o Servidor

- Verifique se o PHP está instalado corretamente
- Verifique se a porta 8000 não está sendo usada por outro programa
- Tente usar outra porta editando o arquivo `setup_windows.bat`

### Erro ao Abrir no Navegador

- Verifique se o servidor está em execução
- Tente acessar o sistema manualmente digitando http://localhost:8000 no navegador

## Credenciais Padrão

Após a instalação, você pode acessar o sistema com as seguintes credenciais de exemplo:

- **Email**: joao@email.com
- **Senha**: senha123

## Suporte

Para obter suporte ou relatar problemas, entre em contato através do email: suporte@financaspro.com.br