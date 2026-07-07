-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 28/05/2025 às 23:01
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `ateliah`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `cpf` varchar(255) NOT NULL,
  `telefone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `numero` varchar(255) DEFAULT NULL,
  `complemento` varchar(255) DEFAULT NULL,
  `bairro` varchar(255) DEFAULT NULL,
  `cidade` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `cep` varchar(255) DEFAULT NULL,
  `observacoes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `clients`
--

INSERT INTO `clients` (`id`, `name`, `cpf`, `telefone`, `email`, `endereco`, `numero`, `complemento`, `bairro`, `cidade`, `estado`, `cep`, `observacoes`, `created_at`, `updated_at`, `ativo`) VALUES
(1, 'João Silva', '123.456.789-01', '(11) 98765-4321', 'joao.silva@email.com', 'Rua das Flores', '100', 'Apto 101', 'Centro', 'São Paulo', 'SP', '01001-000', 'Cliente desde 2020', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(2, 'Maria Oliveira', '234.567.890-12', '(21) 99876-5432', 'maria.oliveira@email.com', 'Avenida Brasil', '200', 'Casa 2', 'Copacabana', 'Rio de Janeiro', 'RJ', '22021-001', 'Preferência por e-mail', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(3, 'Carlos Souza', '345.678.901-23', '(31) 98765-4321', 'carlos.souza@email.com', 'Rua da Paz', '300', '', 'Savassi', 'Belo Horizonte', 'MG', '30140-001', 'Cliente VIP', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(4, 'Ana Costa', '456.789.012-34', '(41) 99876-5432', 'ana.costa@email.com', 'Rua XV de Novembro', '400', 'Sala 5', 'Centro', 'Curitiba', 'PR', '80020-010', 'Atendimento preferencial', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(5, 'Pedro Santos', '567.890.123-45', '(51) 98765-4321', 'pedro.santos@email.com', 'Avenida Farrapos', '500', 'Apto 302', 'Navegantes', 'Porto Alegre', 'RS', '90230-000', '', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(6, 'Lucia Ferreira', '678.901.234-56', '(61) 99876-5432', 'lucia.ferreira@email.com', 'Quadra 102', '600', 'Bloco C', 'Asa Sul', 'Brasília', 'DF', '70297-400', 'Cliente novo', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(7, 'Marcos Rocha', '789.012.345-67', '(71) 98765-4321', 'marcos.rocha@email.com', 'Avenida Sete de Setembro', '700', '', 'Barra', 'Salvador', 'BA', '40140-001', 'Pessoa jurídica', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 0),
(8, 'Fernanda Lima', '890.123.456-78', '(81) 99876-5432', 'fernanda.lima@email.com', 'Rua do Sol', '800', 'Apto 501', 'Boa Viagem', 'Recife', 'PE', '51011-000', 'Contato após 14h', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(9, 'Ricardo Alves', '901.234.567-89', '(85) 98765-4321', 'ricardo.alves@email.com', 'Avenida Beira Mar', '900', '', 'Meireles', 'Fortaleza', 'CE', '60165-121', '', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(10, 'Patricia Gomes', '012.345.678-90', '(91) 99876-5432', 'patricia.gomes@email.com', 'Travessa Quintino Bocaiúva', '1000', 'Casa', 'Nazaré', 'Belém', 'PA', '66035-190', 'Cliente especial', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(11, 'Roberto Nunes', '123.456.789-02', '(48) 98765-4321', 'roberto.nunes@email.com', 'Rua Felipe Schmidt', '110', 'Sala 3', 'Centro', 'Florianópolis', 'SC', '88010-001', 'Sócio desde 2018', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(12, 'Juliana Castro', '234.567.890-13', '(98) 99876-5432', 'juliana.castro@email.com', 'Avenida dos Holandeses', '120', 'Apto 1001', 'Calhau', 'São Luís', 'MA', '65071-380', 'Contato apenas WhatsApp', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 0),
(13, 'Eduardo Martins', '345.678.901-24', '(67) 98765-4321', 'eduardo.martins@email.com', 'Rua 14 de Julho', '130', '', 'Centro', 'Campo Grande', 'MS', '79002-141', '', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(14, 'Camila Ribeiro', '456.789.012-35', '(92) 99876-5432', 'camila.ribeiro@email.com', 'Avenida Eduardo Ribeiro', '140', 'Casa 4', 'Centro', 'Manaus', 'AM', '69005-000', 'Cliente desde 2019', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(15, 'Gustavo Henrique', '567.890.123-46', '(68) 98765-4321', 'gustavo.henrique@email.com', 'Rua Epaminondas Jácome', '150', '', 'Base', 'Rio Branco', 'AC', '69900-000', 'Pagamento em dinheiro', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(16, 'Sandra Pereira', '678.901.234-57', '(96) 99876-5432', 'sandra.pereira@email.com', 'Avenida FAB', '160', 'Apto 201', 'Buritizal', 'Macapá', 'AP', '68900-000', 'Cliente preferencial', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(17, 'Antônio Carlos', '789.012.345-68', '(95) 98765-4321', 'antonio.carlos@email.com', 'Avenida Ene Garcez', '170', '', 'Centro', 'Boa Vista', 'RR', '69301-000', '', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 0),
(18, 'Beatriz Souza', '890.123.456-79', '(63) 99876-5432', 'beatriz.souza@email.com', 'Quadra 103 Norte', '180', 'Casa 5', 'Plano Diretor Norte', 'Palmas', 'TO', '77001-014', 'Cliente novo', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(19, 'Felipe Oliveira', '901.234.567-80', '(79) 98765-4321', 'felipe.oliveira@email.com', 'Rua Itabaianinha', '190', '', 'Centro', 'Aracaju', 'SE', '49010-040', 'Atendimento rápido', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(20, 'Vanessa Costa', '012.345.678-91', '(86) 99876-5432', 'vanessa.costa@email.com', 'Avenida Frei Serafim', '200', 'Apto 302', 'Centro', 'Teresina', 'PI', '64000-000', 'Cliente desde 2021', '2025-05-26 21:39:20', '2025-05-26 21:39:20', 1),
(21, 'jose das couves', '333333333', '673333333333', 'joao@jose', 'Rio Grande Do Sul', NULL, NULL, NULL, 'Corumbá', 'MS', '79311-100', NULL, '2025-05-27 06:21:04', '2025-05-27 06:21:04', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `itemservicos`
--

CREATE TABLE `itemservicos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ordem_id` bigint(20) UNSIGNED NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `tipo_servico` enum('ajuste','confeccao','reparo','customizacao','outro') NOT NULL,
  `quantidade` int(11) NOT NULL,
  `valor_unitario` decimal(10,2) NOT NULL,
  `medidas` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `itemservicos`
--

INSERT INTO `itemservicos` (`id`, `ordem_id`, `descricao`, `tipo_servico`, `quantidade`, `valor_unitario`, `medidas`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 10, 'ajusta barra da calça', 'ajuste', 1, 99.00, '99', '2025-05-27 21:03:20', '2025-05-27 21:03:20', NULL),
(2, 11, 'vestido', 'confeccao', 1, 99.00, '99', '2025-05-27 21:31:10', '2025-05-27 21:31:10', NULL),
(3, 12, 'ajusta barra da calça', 'ajuste', 1, 78.00, '90', '2025-05-27 21:32:38', '2025-05-27 21:32:38', NULL),
(4, 13, 'ajusta barra da calça', 'reparo', 1, 888.00, '90', '2025-05-27 21:35:36', '2025-05-27 21:35:36', NULL),
(5, 14, 'vestido', 'confeccao', 1, 900.00, NULL, '2025-05-27 23:46:07', '2025-05-27 23:46:07', NULL),
(6, 14, 'saia e lags', 'confeccao', 1, 90.00, NULL, '2025-05-27 23:46:07', '2025-05-27 23:46:07', NULL),
(7, 15, 'ajusta barra da calça', 'confeccao', 1, 7000.00, '90', '2025-05-27 23:48:42', '2025-05-27 23:48:42', NULL),
(8, 10, 'calca jeans', 'customizacao', 1, 67.00, NULL, '2025-05-28 07:04:52', '2025-05-28 07:04:52', NULL),
(9, 16, 'saia e vestido de crianca', 'reparo', 1, 56.00, '34 e 45', '2025-05-28 07:55:03', '2025-05-28 07:55:03', NULL),
(10, 17, 'Vestido estampado referencia - flores brancas - material sensivel', 'reparo', 1, 67.00, '35 cm', '2025-05-28 16:23:28', '2025-05-28 16:23:28', NULL),
(11, 17, 'casaco de couro - limpeza e hidratação', 'reparo', 1, 50.00, NULL, '2025-05-28 16:23:28', '2025-05-28 16:23:28', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_05_25_221624_create__clients_table', 1),
(2, '2025_05_25_224712_add_ativo_to_clients', 1),
(3, '2025_05_26_205549_create_users_table', 2),
(5, '2025_05_26_212000_create_sessions_table', 3),
(6, '2025_05_26_215455_add_data_nascimento_to_clients_table', 4),
(7, '2025_05_26_215928_add_data_nascimento_to_users_table', 5),
(8, '2025_05_27_031504_add_genero_to_users_table', 6),
(9, '2025_05_27_031906_remove_data_nascimento_from_clients_table', 7),
(10, '2025_05_27_052029_create_ordens_table', 8),
(11, '2025_05_27_052448_create_itemservicos_table', 9),
(12, '2025_05_27_180113_remove_subtotal_from_itemservicos_table', 10),
(13, '2025_05_27_182330_add_deleted_at_to_item_servicos_table', 11);

-- --------------------------------------------------------

--
-- Estrutura para tabela `ordens`
--

CREATE TABLE `ordens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `numero_os` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `funcionario_id` bigint(20) UNSIGNED NOT NULL,
  `data_abertura` date NOT NULL,
  `data_entrega_prevista` date NOT NULL,
  `data_finalizacao` timestamp NULL DEFAULT NULL,
  `status` enum('aberta','em_andamento','aguardando_material','aguardando_aprovacao','pronta_retirada','finalizada','cancelada') NOT NULL DEFAULT 'aberta',
  `valor_total` decimal(10,2) NOT NULL,
  `sinal_adiantamento` decimal(10,2) DEFAULT NULL,
  `valor_restante` decimal(10,2) NOT NULL,
  `forma_pagamento` enum('dinheiro','cartao_debito','cartao_credito','pix','transferencia','nao_aplicavel') DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `ordens`
--

INSERT INTO `ordens` (`id`, `numero_os`, `client_id`, `funcionario_id`, `data_abertura`, `data_entrega_prevista`, `data_finalizacao`, `status`, `valor_total`, `sinal_adiantamento`, `valor_restante`, `forma_pagamento`, `observacoes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(10, 'OS202505001', 17, 2, '2025-05-27', '2025-05-27', NULL, 'aguardando_material', 166.00, 0.00, 166.00, NULL, 'qsAqDFqf', '2025-05-27 21:03:20', '2025-05-28 07:04:52', NULL),
(11, 'OS202505002', 18, 2, '2025-05-27', '2025-05-27', NULL, 'aguardando_material', 99.00, 0.00, 99.00, NULL, 'qsAqDFqf', '2025-05-27 21:31:10', '2025-05-28 07:43:25', NULL),
(12, 'OS202505003', 4, 2, '2025-05-27', '2025-06-06', NULL, 'aberta', 78.00, NULL, 78.00, 'cartao_debito', 'x\\nlknvlknvkl', '2025-05-27 21:32:38', '2025-05-27 21:32:38', NULL),
(13, 'OS202505004', 13, 2, '2025-05-27', '2025-06-07', '2025-05-28 15:01:15', 'finalizada', 888.00, 0.00, 888.00, NULL, 'sc,.jbvcsjkvhb', '2025-05-27 21:35:35', '2025-05-28 15:01:15', NULL),
(14, 'OS202505005', 19, 2, '2025-05-27', '2025-05-29', NULL, 'em_andamento', 990.00, 0.00, 990.00, NULL, NULL, '2025-05-27 23:46:07', '2025-05-28 07:55:31', NULL),
(15, 'OS202505006', 18, 2, '2025-05-27', '2025-06-07', NULL, 'pronta_retirada', 7000.00, 0.00, 7000.00, NULL, NULL, '2025-05-27 23:48:42', '2025-05-28 16:17:34', NULL),
(16, 'OS202505007', 21, 1, '2025-05-28', '2025-06-07', NULL, 'pronta_retirada', 56.00, 0.00, 56.00, NULL, NULL, '2025-05-28 07:55:03', '2025-05-28 08:29:05', NULL),
(17, 'OS202505008', 12, 1, '2025-05-28', '2025-06-19', NULL, 'aguardando_material', 117.00, 0.00, 117.00, NULL, NULL, '2025-05-28 16:23:28', '2025-05-28 16:23:44', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Lq3eIjpJ3d4A4Q2iNlIVWAddtkx0c92nk7hC0aT4', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVkFJS01rR0lKejFBVUxveUo0aFV1Tkl1OG1OTWlNRE9jM05MdEo0diI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTI6Imh0dHA6Ly9wcm9qZXRvLmxvY2FsL29yZGVuc19zZXJ2aWNvcy9jYWRhc3RyYXJfb3JkZW0iO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1748465824);

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `data_nascimento` date DEFAULT NULL,
  `genero` enum('masculino','feminino','outro') DEFAULT NULL,
  `usuario` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `cpf` varchar(255) DEFAULT NULL,
  `telefone` varchar(255) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `cidade` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL,
  `cep` varchar(255) DEFAULT NULL,
  `cargo` varchar(255) DEFAULT NULL,
  `departamento` varchar(255) DEFAULT NULL,
  `data_admissao` date DEFAULT NULL,
  `salario` decimal(10,2) DEFAULT NULL,
  `nivel_acesso` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `data_nascimento`, `genero`, `usuario`, `email`, `cpf`, `telefone`, `endereco`, `cidade`, `estado`, `cep`, `cargo`, `departamento`, `data_admissao`, `salario`, `nivel_acesso`, `photo`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', NULL, NULL, 'admin', 'admin@admin.com', '000.000.000-00', '(00) 00000-0000', NULL, NULL, NULL, NULL, 'Administrador do Sistema', 'Tecnologia', '2025-05-26', NULL, 'administrador', NULL, NULL, '$2y$12$cBYfpMuExedKiZXsyqR.0.uB6.hYEaygWcb2ai5BsZMRagkt8xWSK', NULL, '2025-05-27 00:16:48', '2025-05-27 00:16:48'),
(2, 'Darth Vader', '2000-03-31', 'masculino', 'Vader', 'Darth@sith', '222222222', '6732334444', 'Rio Grande Do Sul', 'Corumbá', 'TO', '79311-100', 'administrativo', 'administrativo', '2025-05-27', 100000.00, 'administrador', 'photos/yKJIynmRJL2wBuJG8NKWZAZWKexus5lghlA6GaGb.jpg', NULL, '$2y$12$A8WVZjV9L/7FkeW6NGluM.b/lnclSUPp8erbT3gP6tUx2OnJZ7FEK', NULL, '2025-05-27 06:24:20', '2025-05-27 06:24:20');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_cpf_unique` (`cpf`);

--
-- Índices de tabela `itemservicos`
--
ALTER TABLE `itemservicos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `itemservicos_ordem_id_foreign` (`ordem_id`);

--
-- Índices de tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `ordens`
--
ALTER TABLE `ordens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ordens_numero_os_unique` (`numero_os`),
  ADD KEY `ordens_client_id_foreign` (`client_id`),
  ADD KEY `ordens_funcionario_id_foreign` (`funcionario_id`);

--
-- Índices de tabela `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_usuario_unique` (`usuario`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_cpf_unique` (`cpf`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de tabela `itemservicos`
--
ALTER TABLE `itemservicos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `ordens`
--
ALTER TABLE `ordens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `itemservicos`
--
ALTER TABLE `itemservicos`
  ADD CONSTRAINT `itemservicos_ordem_id_foreign` FOREIGN KEY (`ordem_id`) REFERENCES `ordens` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `ordens`
--
ALTER TABLE `ordens`
  ADD CONSTRAINT `ordens_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `ordens_funcionario_id_foreign` FOREIGN KEY (`funcionario_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
