-- ============================================================================
-- Sistema de Gerenciamento - Clube de Astronomia Amadora (Observatório Orionis)
-- Script SQL Completo: Criação do Banco de Dados, Tabelas e Dados de Exemplo
-- Compatível com MySQL 8.0+ / MariaDB 10.4+ (XAMPP / Laragon)
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `clube_astronomia`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `clube_astronomia`;

-- Remover tabelas existentes na ordem inversa das dependências (para reimportação limpa)
DROP TABLE IF EXISTS `registros_observacao`;
DROP TABLE IF EXISTS `objetos_celestes`;
DROP TABLE IF EXISTS `eventos`;
DROP TABLE IF EXISTS `locais`;
DROP TABLE IF EXISTS `equipamentos`;
DROP TABLE IF EXISTS `membros`;
DROP TABLE IF EXISTS `usuarios`;

-- ----------------------------------------------------------------------------
-- 1. Tabela: usuarios
-- ----------------------------------------------------------------------------
CREATE TABLE `usuarios` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(120) NOT NULL,
    `email` VARCHAR(160) NOT NULL,
    `senha` VARCHAR(255) NOT NULL,
    `nivel` ENUM('admin', 'membro') NOT NULL DEFAULT 'membro',
    `status` ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_usuarios_email` (`email`),
    KEY `idx_usuarios_nivel_status` (`nivel`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabela: membros
-- ----------------------------------------------------------------------------
CREATE TABLE `membros` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario_id` INT UNSIGNED NOT NULL,
    `telefone` VARCHAR(25) DEFAULT NULL,
    `nivel_experiencia` ENUM('iniciante', 'intermediario', 'avancado') NOT NULL DEFAULT 'iniciante',
    `data_entrada` DATE NOT NULL,
    `observacoes` TEXT DEFAULT NULL,
    `foto` VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_membros_usuario` (`usuario_id`),
    CONSTRAINT `fk_membros_usuario`
        FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabela: equipamentos
-- Obs.: coluna `dono` armazena 'clube' ou o ID numérico do membro (membros.id)
-- ----------------------------------------------------------------------------
CREATE TABLE `equipamentos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(150) NOT NULL,
    `tipo` ENUM('telescopio', 'binoculo', 'camera', 'filtro', 'outro') NOT NULL DEFAULT 'telescopio',
    `marca` VARCHAR(100) NOT NULL,
    `modelo` VARCHAR(120) NOT NULL,
    `dono` VARCHAR(50) NOT NULL DEFAULT 'clube',
    `status` ENUM('disponivel', 'em_uso', 'manutencao') NOT NULL DEFAULT 'disponivel',
    `data_aquisicao` DATE DEFAULT NULL,
    `observacoes` TEXT DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_equipamentos_tipo_status` (`tipo`, `status`),
    KEY `idx_equipamentos_dono` (`dono`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabela: locais
-- ----------------------------------------------------------------------------
CREATE TABLE `locais` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(150) NOT NULL,
    `cidade` VARCHAR(100) NOT NULL,
    `estado` CHAR(2) NOT NULL,
    `qualidade_ceu` ENUM('excelente', 'boa', 'regular', 'ruim') NOT NULL DEFAULT 'boa',
    `latitude` DECIMAL(10, 7) DEFAULT NULL,
    `longitude` DECIMAL(10, 7) DEFAULT NULL,
    `descricao` TEXT DEFAULT NULL,
    `ativo` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id`),
    KEY `idx_locais_qualidade_ativo` (`qualidade_ceu`, `ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabela: eventos
-- ----------------------------------------------------------------------------
CREATE TABLE `eventos` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `titulo` VARCHAR(180) NOT NULL,
    `data_evento` DATE NOT NULL,
    `hora_inicio` TIME NOT NULL,
    `local_id` INT UNSIGNED NOT NULL,
    `tipo` ENUM('observacao_lunar', 'planetaria', 'deep_sky', 'eclipse', 'meteoro', 'outro') NOT NULL DEFAULT 'outro',
    `descricao` TEXT DEFAULT NULL,
    `status` ENUM('agendado', 'realizado', 'cancelado') NOT NULL DEFAULT 'agendado',
    `criado_por` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_eventos_data_status` (`data_evento`, `status`),
    KEY `idx_eventos_tipo` (`tipo`),
    CONSTRAINT `fk_eventos_local`
        FOREIGN KEY (`local_id`) REFERENCES `locais` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_eventos_criador`
        FOREIGN KEY (`criado_por`) REFERENCES `usuarios` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Tabela: objetos_celestes
-- ----------------------------------------------------------------------------
CREATE TABLE `objetos_celestes` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nome` VARCHAR(150) NOT NULL,
    `tipo` ENUM('planeta', 'estrela', 'nebulosa', 'galaxia', 'aglomerado', 'cometa', 'outro') NOT NULL DEFAULT 'outro',
    `magnitude` DECIMAL(5, 2) DEFAULT NULL,
    `constelacao` VARCHAR(80) DEFAULT NULL,
    `descricao` TEXT DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_objetos_tipo` (`tipo`),
    KEY `idx_objetos_constelacao` (`constelacao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabela: registros_observacao
-- ----------------------------------------------------------------------------
CREATE TABLE `registros_observacao` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `evento_id` INT UNSIGNED NOT NULL,
    `membro_id` INT UNSIGNED NOT NULL,
    `objeto_id` INT UNSIGNED NOT NULL,
    `equipamento_id` INT UNSIGNED NOT NULL,
    `data_registro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `condicoes_ceu` ENUM('limpo', 'parcialmente_nublado', 'nublado') NOT NULL DEFAULT 'limpo',
    `anotacoes` TEXT NOT NULL,
    `imagem` VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_registros_data` (`data_registro`),
    KEY `idx_registros_condicoes` (`condicoes_ceu`),
    CONSTRAINT `fk_registros_evento`
        FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_registros_membro`
        FOREIGN KEY (`membro_id`) REFERENCES `membros` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_registros_objeto`
        FOREIGN KEY (`objeto_id`) REFERENCES `objetos_celestes` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_registros_equipamento`
        FOREIGN KEY (`equipamento_id`) REFERENCES `equipamentos` (`id`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DADOS DE EXEMPLO REALISTAS
-- Senhas padrão para demonstração:
--   Admin  (admin@astronomia.org)  -> Admin@123
--   Membro (membro@astronomia.org) -> Membro@123
-- ============================================================================

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `nivel`, `status`, `data_cadastro`) VALUES
(1, 'Dr. Carlos Eduardo Mendes', 'admin@astronomia.org', '$2y$12$YHBMgs1aBR4Rw8y.BVd3c.slrIgNMTifs537pnkbErjhI6cwwq0y2', 'admin', 'ativo', '2024-03-10 09:30:00'),
(2, 'Marina Albuquerque', 'membro@astronomia.org', '$2y$12$iGweziAN9NIXtVxHRv3VHu/l.BCT.GS8acSZYIxwGVV0NHabqt7i.', 'membro', 'ativo', '2024-06-15 14:20:00'),
(3, 'Rafael Tavares Lima', 'rafael.tavares@astronomia.org', '$2y$12$iGweziAN9NIXtVxHRv3VHu/l.BCT.GS8acSZYIxwGVV0NHabqt7i.', 'membro', 'ativo', '2024-09-02 19:00:00'),
(4, 'Beatriz Nogueira Silva', 'beatriz.nogueira@astronomia.org', '$2y$12$iGweziAN9NIXtVxHRv3VHu/l.BCT.GS8acSZYIxwGVV0NHabqt7i.', 'admin', 'ativo', '2025-01-18 11:15:00'),
(5, 'Lucas Vasconcelos', 'lucas.vasconcelos@astronomia.org', '$2y$12$iGweziAN9NIXtVxHRv3VHu/l.BCT.GS8acSZYIxwGVV0NHabqt7i.', 'membro', 'ativo', '2025-05-22 16:40:00'),
(6, 'Helena Costa Ferreira', 'helena.costa@astronomia.org', '$2y$12$iGweziAN9NIXtVxHRv3VHu/l.BCT.GS8acSZYIxwGVV0NHabqt7i.', 'membro', 'inativo', '2025-08-10 10:05:00');

INSERT INTO `membros` (`id`, `usuario_id`, `telefone`, `nivel_experiencia`, `data_entrada`, `observacoes`, `foto`) VALUES
(1, 1, '(11) 98765-4321', 'avancado', '2024-03-10', 'Coordenador técnico do observatório e especialista em astrofotografia de céu profundo.', NULL),
(2, 2, '(11) 97412-8890', 'intermediario', '2024-06-15', 'Entusiasta de observação planetária, ocultações lunares e desenho astronômico.', NULL),
(3, 3, '(35) 99123-4567', 'avancado', '2024-09-02', 'Responsável pela colimação dos refletores newtonianos do clube.', NULL),
(4, 4, '(19) 98844-1122', 'avancado', '2025-01-18', 'Instrutora dos workshops de iniciação para novos associados e espectroscopia amadora.', NULL),
(5, 5, '(11) 96321-7744', 'iniciante', '2025-05-22', 'Iniciando observações com binóculos e cartas celestes do hemisfério sul.', NULL),
(6, 6, '(12) 99200-3344', 'iniciante', '2025-08-10', 'Associada afastada temporariamente por intercâmbio acadêmico.', NULL);

INSERT INTO `equipamentos` (`id`, `nome`, `tipo`, `marca`, `modelo`, `dono`, `status`, `data_aquisicao`, `observacoes`) VALUES
(1, 'Dobsoniano Orionis 200mm', 'telescopio', 'Sky-Watcher', 'Classic 200P (8" f/6)', 'clube', 'disponivel', '2024-04-05', 'Telescópio principal para observação visual de aglomerados, nebulosas e galáxias.'),
(2, 'Schmidt-Cassegrain 8SE GoTo', 'telescopio', 'Celestron', 'NexStar 8SE', 'clube', 'disponivel', '2024-07-12', 'Sistema computadorizado GoTo ideal para observação planetária em eventos públicos.'),
(3, 'Refrator Apocromático Triplet 80mm', 'telescopio', 'William Optics', 'Zenithstar 81', '1', 'em_uso', '2024-11-20', 'Utilizado pelo coordenador em sessões de astrofotografia de grande campo.'),
(4, 'Binóculo Astronômico 15x70', 'binoculo', 'Celestron', 'SkyMaster 15x70', 'clube', 'disponivel', '2024-05-14', 'Acompanha adaptador para tripé fotográfico. Excelente para Via Láctea e cometas.'),
(5, 'Câmera Refrigerada Colorida', 'camera', 'ZWO', 'ASI294MC Pro', '1', 'disponivel', '2025-02-08', 'Sensor CMOS 4/3" refrigerado a -35°C abaixo da temperatura ambiente.'),
(6, 'Filtro Dual-Band Ha/OIII 2"', 'filtro', 'Optolong', 'L-eXtreme 7nm', 'clube', 'disponivel', '2025-03-19', 'Filtro para captura de nebulosas de emissão mesmo sob poluição luminosa moderada.'),
(7, 'Refletor Newtoniano 150mm EQ', 'telescopio', 'GSO', '150/750 f/5', '3', 'manutencao', '2024-10-01', 'Em processo de limpeza do espelho primário e recalibração do focalizador Crayford.'),
(8, 'Ocular Grande Angular 24mm 82°', 'outro', 'Explore Scientific', '24mm 2" Série 82°', 'clube', 'disponivel', '2025-06-11', 'Ocular de imersão para campos estelares amplos.');

INSERT INTO `locais` (`id`, `nome`, `cidade`, `estado`, `qualidade_ceu`, `latitude`, `longitude`, `descricao`, `ativo`) VALUES
(1, 'Sítio Astronômico Vale das Estrelas', 'Campinas', 'SP', 'boa', -22.8154200, -46.9682100, 'Área rural reservada do clube com energia elétrica, platô nivelado e horizonte sul desimpedido (Bortle 4).', 1),
(2, 'Mirante da Pedra do Baú', 'São Bento do Sapucaí', 'SP', 'excelente', -22.6879400, -45.6591200, 'Altitude de 1.750m na Serra da Mantiqueira, baixíssima umidade no inverno e céu Bortle 3.', 1),
(3, 'Observatório Alto da Serra', 'Brazópolis', 'MG', 'excelente', -22.5344000, -45.5825000, 'Local de expedições anuais de céu profundo, próximo à região do Pico dos Dias (Bortle 2/3).', 1),
(4, 'Parque Ecológico do Mirante', 'Jundiaí', 'SP', 'regular', -23.1865000, -46.8841000, 'Ponto acessível para eventos abertos à comunidade e observações lunares e planetárias (Bortle 6).', 1),
(5, 'Terraço do Campus Central', 'São Paulo', 'SP', 'ruim', -23.5505200, -46.6333100, 'Utilizado apenas para testes rápidos de colimação, alinhamento e observação solar com filtro.', 0);

INSERT INTO `eventos` (`id`, `titulo`, `data_evento`, `hora_inicio`, `local_id`, `tipo`, `descricao`, `status`, `criado_por`) VALUES
(1, 'Noite de Júpiter e Saturno em Oposição', '2026-09-18', '19:30:00', 1, 'planetaria', 'Observação detalhada das faixas equatoriais de Júpiter, luas galileanas e anéis de Saturno.', 'realizado', 1),
(2, 'Expedição Céu Profundo - Nebulosas de Inverno', '2026-10-10', '20:00:00', 2, 'deep_sky', 'Sessão noturna focada em objetos Messier e NGC ao longo do braço de Sagitário e Escorpião.', 'realizado', 1),
(3, 'Observação Pública da Lua Crescente', '2026-11-14', '18:45:00', 4, 'observacao_lunar', 'Encontro aberto a estudantes e famílias para registro fotográfico das crateras no terminador lunar.', 'realizado', 4),
(4, 'Chuva de Meteoros Leônidas — Vigília', '2026-11-17', '23:30:00', 3, 'meteoro', 'Contagem visual de meteoros por hora e registro wide-field com tripés.', 'realizado', 1),
(5, 'Maratona de Órion e Nebulosa M42', '2026-12-05', '21:00:00', 2, 'deep_sky', 'Sessão dedicada à constelação de Órion, Trapézio de M42, Nebulosa Cabeça de Cavalo e Plêiades.', 'agendado', 1),
(6, 'Observação de Geminídeas na Mantiqueira', '2026-12-13', '22:00:00', 3, 'meteoro', 'Pico da chuva de meteoros Geminídeas em céu escuro com acampamento astronômico.', 'agendado', 4),
(7, 'Conjunção Vênus-Lua e Aglomerados de Verão', '2027-01-09', '19:15:00', 1, 'planetaria', 'Registro do pôr do sol seguido de observação de aglomerados abertos em Puppis e Carina.', 'agendado', 1),
(8, 'Workshop Prático de Alinhamento Polar', '2026-11-02', '19:00:00', 1, 'outro', 'Evento cancelado devido à frente fria persistente e cobertura total de nuvens.', 'cancelado', 4);

INSERT INTO `objetos_celestes` (`id`, `nome`, `tipo`, `magnitude`, `constelacao`, `descricao`) VALUES
(1, 'Júpiter', 'planeta', -2.70, 'Touro', 'Maior planeta do Sistema Solar; destaque para a Grande Mancha Vermelha e suas quatro luas galileanas.'),
(2, 'Saturno', 'planeta', 0.45, 'Aquário', 'Sistema de anéis visível mesmo em pequenos telescópios, com destaque para a Divisão de Cassini e Titã.'),
(3, 'Nebulosa de Órion (M42)', 'nebulosa', 4.00, 'Órion', 'Berçário estelar brilhante visível a olho nu em céus escuros, abrigando o famoso aglomerado do Trapézio.'),
(4, 'Galáxia de Andrômeda (M31)', 'galaxia', 3.44, 'Andrômeda', 'Galáxia espiral gigante mais próxima da Via Láctea, observada próxima ao horizonte norte no Brasil.'),
(5, 'Plêiades (M45)', 'aglomerado', 1.60, 'Touro', 'Aglomerado estelar aberto das Sete Irmãs, espetacular através de binóculos 15x70.'),
(6, 'Ômega Centauri (NGC 5139)', 'aglomerado', 3.68, 'Centauro', 'Maior e mais brilhante aglomerado globular da Via Láctea, com milhões de estrelas antigas.'),
(7, 'Nebulosa da Carina (NGC 3372)', 'nebulosa', 1.00, 'Carina', 'Imensa região de formação estelar do hemisfério sul, lar da estrela Eta Carinae.'),
(8, 'Nebulosa da Lagoa (M8)', 'nebulosa', 6.00, 'Sagitário', 'Nuvem interestelar brilhante cortada por uma faixa escura de poeira na direção do centro galáctico.'),
(9, 'Sírius (Alpha Canis Majoris)', 'estrela', -1.46, 'Cão Maior', 'Estrela mais brilhante do céu noturno, sistema binário acompanhado pela anã branca Sírius B.'),
(10, 'Marte', 'planeta', -0.90, 'Gêmeos', 'Planeta vermelho, permitindo observar calotas polares e formações escuras de albedo em oposição.'),
(11, 'Lua — Região da Cratera Tycho', 'outro', -12.50, 'N/A', 'Cratera de impacto jovem com sistema proeminente de raios brilhantes no hemisfério sul lunar.'),
(12, 'Cometa C/2025 A6 (Lemmon)', 'cometa', 6.20, 'Escorpião', 'Cometa de longo período com coma esverdeada e cauda iônica discreta visível em instrumentos médios.');

INSERT INTO `registros_observacao` (`id`, `evento_id`, `membro_id`, `objeto_id`, `equipamento_id`, `data_registro`, `condicoes_ceu`, `anotacoes`, `imagem`) VALUES
(1, 1, 1, 1, 2, '2026-09-18 20:45:00', 'limpo', 'Excelente seeing atmosférico. Trânsito da sombra de Io visível no disco equatorial sul de Júpiter com ocular de 9mm.', NULL),
(2, 1, 2, 2, 1, '2026-09-18 21:30:00', 'limpo', 'Anéis de Saturno nítidos; Titã e Reia identificados facilmente ao leste do planeta.', NULL),
(3, 1, 5, 11, 4, '2026-09-18 19:55:00', 'limpo', 'Primeira observação detalhada dos mares lunares e cordilheiras utilizando binóculo montado em tripé.', NULL),
(4, 2, 1, 8, 3, '2026-10-10 21:15:00', 'limpo', 'Sessão de captura com filtro Optolong L-eXtreme: 24 subs de 180s revelando filamentos de hidrogênio ionizado.', NULL),
(5, 2, 3, 6, 1, '2026-10-10 22:10:00', 'limpo', 'Núcleo completamente resolvido em centenas de estrelas individuais com o Dobsoniano de 200mm.', NULL),
(6, 2, 4, 7, 4, '2026-10-10 23:05:00', 'parcialmente_nublado', 'Passagem breve de cirros pelo quadrante sul, mas a estrutura da Nebulosa Homunculus permaneceu contrastada.', NULL),
(7, 2, 2, 12, 1, '2026-10-11 00:20:00', 'limpo', 'Coma difusa bem centralizada e pequena cauda visível por visão periférica após adaptação ao escuro.', NULL),
(8, 3, 4, 11, 2, '2026-11-14 19:20:00', 'limpo', 'Demonstração pública da cratera Tycho e dos Montes Apeninos para mais de 35 visitantes.', NULL),
(9, 3, 5, 1, 1, '2026-11-14 20:10:00', 'parcialmente_nublado', 'Quatro luas galileanas alinhadas; nuvens esparsas obrigaram pausas curtas entre os turnos de observação.', NULL),
(10, 4, 1, 3, 5, '2026-11-18 00:40:00', 'limpo', 'Registro HDR do núcleo do Trapézio em M42 combinando exposições de 15s e 120s para evitar saturação.', NULL),
(11, 4, 3, 5, 8, '2026-11-18 01:15:00', 'limpo', 'Campo estelar amplo das Plêiades enquadrado por completo com a ocular de 24mm 82°, leve nebulosidade de reflexão ao redor de Mérope.', NULL),
(12, 4, 2, 9, 2, '2026-11-18 02:00:00', 'nublado', 'Neblina orográfica fechou o vale rapidamente após a meia-noite; observação encerrada por segurança dos equipamentos.', NULL);

SET FOREIGN_KEY_CHECKS = 1;
