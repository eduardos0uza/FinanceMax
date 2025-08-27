# Instalação Rápida - FinançasPro

Este documento contém instruções simplificadas para instalar o sistema FinançasPro usando os scripts automatizados.

## Requisitos

- MySQL 5.7+ ou MariaDB 10.2+
- PHP 7.4 ou superior
- Extensões PHP: PDO, mysqli, json

## Instalação no Windows

1. Certifique-se de que o MySQL e o PHP estão instalados e configurados no PATH do sistema.

2. Dê um duplo clique no arquivo `instalar.bat` ou execute-o a partir do prompt de comando:

```
instalar.bat
```

3. Siga as instruções na tela para fornecer as informações de conexão com o banco de dados.

4. O script irá:
   - Criar o banco de dados
   - Importar a estrutura do banco de dados
   - Importar dados de exemplo
   - Configurar os arquivos de conexão
   - Iniciar um servidor PHP na porta 8000

5. Acesse o sistema em: http://localhost:8000

## Instalação no Linux/Mac

1. Certifique-se de que o MySQL e o PHP estão instalados.

2. Dê permissão de execução ao script de instalação:

```bash
chmod +x instalar.sh
```

3. Execute o script:

```bash
./instalar.sh
```

4. Siga as instruções na tela para fornecer as informações de conexão com o banco de dados.

5. O script irá realizar as mesmas operações da instalação no Windows.

6. Acesse o sistema em: http://localhost:8000

## Credenciais Padrão

Após a instalação, você pode acessar o sistema com as seguintes credenciais de exemplo:

- **Email**: joao@email.com
- **Senha**: senha123

## Solução de Problemas

### Erro de Conexão com o Banco de Dados

- Verifique se o servidor MySQL está em execução
- Confirme se as credenciais fornecidas estão corretas
- Verifique se o usuário tem permissões para criar bancos de dados

### PHP não encontrado

- Verifique se o PHP está instalado corretamente
- Certifique-se de que o PHP está no PATH do sistema
- No Windows, você pode precisar adicionar o diretório do PHP ao PATH manualmente

### Porta 8000 já em uso

- Se a porta 8000 já estiver em uso, você pode modificar o script para usar outra porta
- No arquivo `instalar.bat` ou `instalar.sh`, altere o comando `php -S localhost:8000` para usar outra porta, por exemplo: `php -S localhost:8080`

## Próximos Passos

Após a instalação bem-sucedida:

1. Explore o dashboard e as funcionalidades do sistema
2. Crie sua própria conta de usuário
3. Comece a registrar suas transações financeiras
4. Configure suas metas financeiras

## Suporte

Para obter suporte ou relatar problemas, entre em contato através do email: suporte@financaspro.com.br