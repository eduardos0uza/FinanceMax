-- FinançasPro - Dados de Exemplo

USE financas_pro;

-- Inserir usuários de exemplo
INSERT INTO users (name, email, password_hash, profile_image) VALUES
('João Silva', 'joao@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL),
('Maria Oliveira', 'maria@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL),
('Carlos Santos', 'carlos@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL);

-- Inserir categorias padrão para o usuário 1 (João)
INSERT INTO categories (user_id, name, type, color, icon, is_default) VALUES
(1, 'Salário', 'income', '#4CAF50', 'fa-money-bill', TRUE),
(1, 'Freelance', 'income', '#8BC34A', 'fa-laptop-code', TRUE),
(1, 'Investimentos', 'income', '#009688', 'fa-chart-line', TRUE),
(1, 'Outros Ganhos', 'income', '#2196F3', 'fa-plus-circle', TRUE),
(1, 'Moradia', 'expense', '#F44336', 'fa-home', TRUE),
(1, 'Alimentação', 'expense', '#FF9800', 'fa-utensils', TRUE),
(1, 'Transporte', 'expense', '#795548', 'fa-car', TRUE),
(1, 'Lazer', 'expense', '#9C27B0', 'fa-film', TRUE),
(1, 'Saúde', 'expense', '#E91E63', 'fa-heartbeat', TRUE),
(1, 'Educação', 'expense', '#3F51B5', 'fa-graduation-cap', TRUE),
(1, 'Compras', 'expense', '#607D8B', 'fa-shopping-cart', TRUE),
(1, 'Contas', 'expense', '#F44336', 'fa-file-invoice', TRUE);

-- Inserir contas financeiras para o usuário 1 (João)
INSERT INTO accounts (user_id, name, type, balance, currency) VALUES
(1, 'Conta Corrente', 'checking', 3500.00, 'BRL'),
(1, 'Poupança', 'savings', 12000.00, 'BRL'),
(1, 'Cartão de Crédito', 'credit_card', -1500.00, 'BRL'),
(1, 'Investimentos', 'investment', 25000.00, 'BRL');

-- Inserir transações para o usuário 1 (João)
INSERT INTO transactions (user_id, account_id, category_id, amount, type, description, transaction_date) VALUES
-- Receitas
(1, 1, 1, 3500.00, 'income', 'Salário Mensal', '2023-08-05'),
(1, 1, 2, 800.00, 'income', 'Projeto Freelance', '2023-08-10'),
(1, 4, 3, 230.00, 'income', 'Dividendos', '2023-08-15'),
-- Despesas
(1, 1, 5, 1200.00, 'expense', 'Aluguel', '2023-08-10'),
(1, 1, 6, 450.00, 'expense', 'Supermercado', '2023-08-12'),
(1, 3, 7, 150.00, 'expense', 'Combustível', '2023-08-14'),
(1, 3, 8, 200.00, 'expense', 'Cinema e Jantar', '2023-08-18'),
(1, 1, 9, 120.00, 'expense', 'Farmácia', '2023-08-20'),
(1, 1, 12, 180.00, 'expense', 'Conta de Luz', '2023-08-15'),
(1, 1, 12, 90.00, 'expense', 'Conta de Água', '2023-08-16'),
(1, 3, 11, 350.00, 'expense', 'Roupas', '2023-08-22');

-- Inserir transações recorrentes para o usuário 1 (João)
INSERT INTO recurring_transactions (user_id, account_id, category_id, amount, type, description, frequency, start_date) VALUES
(1, 1, 1, 3500.00, 'income', 'Salário', 'monthly', '2023-08-05'),
(1, 1, 5, 1200.00, 'expense', 'Aluguel', 'monthly', '2023-08-10'),
(1, 1, 12, 180.00, 'expense', 'Conta de Luz', 'monthly', '2023-08-15'),
(1, 1, 12, 90.00, 'expense', 'Conta de Água', 'monthly', '2023-08-16');

-- Inserir metas financeiras para o usuário 1 (João)
INSERT INTO goals (user_id, name, target_amount, current_amount, start_date, target_date, category, icon, color) VALUES
(1, 'Viagem para Europa', 15000.00, 5000.00, '2023-01-01', '2023-12-31', 'Lazer', 'fa-plane', '#9C27B0'),
(1, 'Comprar Carro', 50000.00, 12000.00, '2023-01-01', '2024-06-30', 'Transporte', 'fa-car', '#795548'),
(1, 'Fundo de Emergência', 20000.00, 8000.00, '2023-01-01', '2023-10-31', 'Poupança', 'fa-shield-alt', '#2196F3');

-- Inserir contribuições para metas do usuário 1 (João)
INSERT INTO goal_contributions (goal_id, user_id, amount, contribution_date, notes) VALUES
(1, 1, 2000.00, '2023-02-15', 'Bônus anual'),
(1, 1, 1000.00, '2023-04-10', 'Economia mensal'),
(1, 1, 2000.00, '2023-06-05', 'Freelance extra'),
(2, 1, 5000.00, '2023-03-20', 'Venda de moto antiga'),
(2, 1, 3000.00, '2023-05-12', 'Economia trimestral'),
(2, 1, 4000.00, '2023-07-08', 'Bônus de projeto'),
(3, 1, 3000.00, '2023-02-28', 'Início do fundo'),
(3, 1, 2000.00, '2023-04-30', 'Depósito mensal'),
(3, 1, 3000.00, '2023-06-30', 'Depósito mensal');

-- Inserir orçamentos para o usuário 1 (João)
INSERT INTO budgets (user_id, category_id, amount, period_start, period_end) VALUES
(1, 6, 600.00, '2023-08-01', '2023-08-31'),  -- Alimentação
(1, 7, 300.00, '2023-08-01', '2023-08-31'),  -- Transporte
(1, 8, 400.00, '2023-08-01', '2023-08-31'),  -- Lazer
(1, 9, 200.00, '2023-08-01', '2023-08-31'),  -- Saúde
(1, 11, 500.00, '2023-08-01', '2023-08-31'); -- Compras

-- Inserir configurações para o usuário 1 (João)
INSERT INTO user_settings (user_id, currency, language, theme, notification_preferences) VALUES
(1, 'BRL', 'pt-BR', 'light', '{"email": true, "push": true, "sms": false}');

-- Inserir notificações para o usuário 1 (João)
INSERT INTO notifications (user_id, title, message, type, is_read) VALUES
(1, 'Orçamento Excedido', 'Seu orçamento de Alimentação foi excedido em 10%.', 'warning', FALSE),
(1, 'Lembrete de Pagamento', 'Você tem uma conta de luz para pagar amanhã.', 'reminder', FALSE),
(1, 'Meta Alcançada', 'Parabéns! Você atingiu 50% da sua meta "Fundo de Emergência".', 'success', TRUE);

-- Inserir relatórios salvos para o usuário 1 (João)
INSERT INTO saved_reports (user_id, name, type, parameters, date_range_start, date_range_end) VALUES
(1, 'Despesas Mensais por Categoria', 'expense', '{"groupBy": "category"}', '2023-08-01', '2023-08-31'),
(1, 'Receitas vs Despesas', 'balance', '{"compareWith": "previous_month"}', '2023-08-01', '2023-08-31'),
(1, 'Análise de Orçamento', 'budget', '{"showOverBudget": true}', '2023-08-01', '2023-08-31');