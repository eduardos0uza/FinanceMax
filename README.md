# FinançasPro - Sistema de Gestão Financeira Pessoal

![FinançasPro Logo](assets/img/logo.png)

O FinançasPro é um sistema completo de gestão financeira pessoal que permite aos usuários controlar suas finanças, acompanhar despesas e receitas, estabelecer metas financeiras e visualizar relatórios detalhados sobre sua saúde financeira.

## Funcionalidades Principais

- **Dashboard Interativo**: Visualize sua situação financeira atual com gráficos e resumos.
- **Controle de Transações**: Registre e categorize despesas e receitas.
- **Múltiplas Contas**: Gerencie diferentes contas bancárias e carteiras.
- **Metas Financeiras**: Estabeleça objetivos financeiros e acompanhe seu progresso.
- **Relatórios Detalhados**: Analise seus gastos e receitas com relatórios personalizados.
- **Orçamentos**: Crie orçamentos mensais por categoria.
- **Design Responsivo**: Acesse de qualquer dispositivo - desktop, tablet ou smartphone.

## Estrutura do Projeto

```
financaspro/
├── api/                  # Backend API
│   ├── auth/             # Endpoints de autenticação
│   ├── transactions/     # Endpoints de transações
│   ├── goals/            # Endpoints de metas financeiras
│   ├── dashboard/        # Endpoints do dashboard
│   └── config.php        # Configurações da API
├── assets/               # Recursos estáticos
│   ├── css/              # Arquivos CSS
│   ├── js/               # Arquivos JavaScript
│   ├── img/              # Imagens
│   └── fonts/            # Fontes
├── database/             # Arquivos do banco de dados
│   ├── schema.sql        # Estrutura do banco de dados
│   ├── sample_data.sql   # Dados de exemplo
│   └── db_connect.php    # Classe de conexão com o banco
├── pages/                # Páginas do sistema
│   ├── dashboard.html    # Dashboard principal
│   ├── transactions.html # Gerenciamento de transações
│   ├── goals.html        # Metas financeiras
│   └── reports.html      # Relatórios financeiros
├── index.html            # Página inicial
├── login.html            # Página de login
├── register.html         # Página de cadastro
└── INSTALACAO.md         # Instruções de instalação
```

## Tecnologias Utilizadas

### Frontend
- HTML5, CSS3, JavaScript
- Bootstrap 5 para layout responsivo
- Chart.js para gráficos interativos
- jQuery para manipulação do DOM e requisições AJAX
- Font Awesome para ícones

### Backend
- PHP 7.4+
- MySQL/MariaDB para banco de dados
- JWT para autenticação
- PDO para conexão segura com o banco de dados

## Banco de Dados

O sistema utiliza um banco de dados relacional com as seguintes tabelas principais:

- **users**: Informações dos usuários
- **accounts**: Contas financeiras dos usuários
- **categories**: Categorias de transações
- **transactions**: Registro de transações financeiras
- **goals**: Metas financeiras
- **budgets**: Orçamentos por categoria

Para mais detalhes sobre a estrutura do banco de dados, consulte o arquivo `database/README.md`.

## API

O sistema possui uma API RESTful que permite:

- Autenticação de usuários (login/registro)
- Gerenciamento de transações (CRUD)
- Controle de metas financeiras
- Obtenção de dados para o dashboard
- Geração de relatórios

Para mais detalhes sobre os endpoints disponíveis, consulte o arquivo `api/README.md`.

## Instalação

Para instalar o sistema FinançasPro, você tem duas opções:

### Instalação Rápida (Recomendada)

Utilize os scripts automatizados para uma instalação rápida e fácil:

- **Windows**: 
  - Execute o arquivo `setup_windows.bat` para usar o instalador com interface interativa
  - Ou execute o arquivo `instalar.bat` para instalação via linha de comando
- **Linux/Mac**: Execute o arquivo `instalar.sh`

Para mais detalhes sobre a instalação rápida, consulte:
- [INSTALADOR_WINDOWS.md](INSTALADOR_WINDOWS.md) - Guia do instalador Windows com interface
- [INSTALACAO_RAPIDA.md](INSTALACAO_RAPIDA.md) - Guia de instalação rápida via linha de comando

### Instalação Manual

Para instruções detalhadas sobre como instalar e configurar o sistema manualmente, consulte o arquivo [INSTALACAO.md](INSTALACAO.md).

## Segurança

O sistema implementa diversas medidas de segurança:

- Senhas armazenadas com hash seguro (bcrypt)
- Autenticação via tokens JWT
- Proteção contra SQL Injection usando PDO
- Validação de entrada de dados
- Proteção contra CSRF
- Cabeçalhos de segurança HTTP

## Licença

Este projeto está licenciado sob a licença MIT - veja o arquivo LICENSE para mais detalhes.

## Contato

Para suporte ou mais informações, entre em contato através do email: contato@financaspro.com.br

---

© 2023 FinançasPro - Todos os direitos reservados.