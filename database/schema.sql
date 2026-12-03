CREATE TABLE `entidade` (
  `id` integer PRIMARY KEY AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `endereco` varchar(200),
  `descricao` text,
  `cnpj` char(14) UNIQUE NOT NULL
);

CREATE TABLE `usuarios` (
  `id` integer PRIMARY KEY AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `email` varchar(150) UNIQUE NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `perfil` ENUM ('admin', 'editor') NOT NULL DEFAULT 'editor',
  `ativo` boolean NOT NULL DEFAULT true,
  `created_at` timestamp DEFAULT (now()),
  `updated_at` timestamp
);

CREATE TABLE `contatos` (
  `id` integer PRIMARY KEY AUTO_INCREMENT,
  `tipo` ENUM ('email', 'telefone', 'instagram', 'whatsapp', 'facebook') NOT NULL,
  `valor` varchar(150) NOT NULL,
  `rotulo` varchar(60),
  `principal` boolean NOT NULL DEFAULT false,
  `ordem` integer DEFAULT 0,
  `ativo` boolean NOT NULL DEFAULT true
);

CREATE TABLE `eventos` (
  `id` integer PRIMARY KEY AUTO_INCREMENT,
  `criado_por` integer,
  `titulo` varchar(150) NOT NULL,
  `tipo` varchar(40),
  `descricao` text,
  `data_evento` date NOT NULL,
  `horario` time,
  `local` varchar(150),
  `imagem` varchar(255),
  `created_at` timestamp DEFAULT (now())
);

CREATE TABLE `apoios` (
  `id` integer PRIMARY KEY AUTO_INCREMENT,
  `tipo` ENUM ('valor', 'voluntario', 'itens', 'outro') NOT NULL,
  `valor` decimal(10,2),
  `recorrencia` ENUM ('unica', 'mensal'),
  `nome` varchar(120) NOT NULL,
  `contato` varchar(150),
  `mensagem` text,
  `status` ENUM ('novo', 'em contato', 'concluido') NOT NULL DEFAULT 'novo',
  `created_at` timestamp DEFAULT (now())
);

CREATE TABLE `conteudos` (
  `id` integer PRIMARY KEY AUTO_INCREMENT,
  `chave` varchar(60) UNIQUE NOT NULL,
  `corpo` text NOT NULL,
  `atualizado_por` integer,
  `updated_at` timestamp
);

ALTER TABLE `eventos` ADD FOREIGN KEY (`criado_por`) REFERENCES `usuarios` (`id`);

ALTER TABLE `conteudos` ADD FOREIGN KEY (`atualizado_por`) REFERENCES `usuarios` (`id`);
