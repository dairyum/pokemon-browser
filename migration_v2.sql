-- =========================================================
-- Script de Migración y Optimización: Pokemon RPG v2
-- Optimiza rendimiento, convierte a InnoDB y agrega índices
-- =========================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

-- 1. Conversión de motores a InnoDB y charset utf8mb4
ALTER TABLE `users` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `pokemon` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `pokedex` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `bag` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `trades` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `types` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `moves` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `logins` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `news` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `maps` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `gym` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
ALTER TABLE `battle_logs` ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- 2. Corrección de columna trap (eliminación o vaciado de contraseñas guardadas en texto plano)
UPDATE `logins` SET `trap` = '[REMOVED_FOR_SECURITY]';

-- 3. Índices de Rendimiento para eliminar cuellos de botella

-- pokemon: consultas frecuentes por dueño y ranura, y pokédex + tipo
CREATE INDEX `idx_pokemon_owner_slot` ON `pokemon` (`owner_id`, `slot`);
CREATE INDEX `idx_pokemon_dex_type` ON `pokemon` (`pokedex_id`, `type`);

-- users: búsquedas por usuario y actividad
CREATE INDEX `idx_users_username` ON `users` (`username`);
CREATE INDEX `idx_users_last_active` ON `users` (`last_active`);

-- bag: búsqueda de objetos por usuario y nombre
CREATE INDEX `idx_bag_owner_item` ON `bag` (`owner_id`, `item_name`);

-- trades: intercambios abiertos por iniciador y compañero
CREATE INDEX `idx_trades_partner_status` ON `trades` (`partner_id`, `status`);
CREATE INDEX `idx_trades_starter_status` ON `trades` (`starter_id`, `status`);

-- logins: control de fuerza bruta por IP y estado
CREATE INDEX `idx_logins_ip_success` ON `logins` (`ip`, `success`);

-- news: listado de noticias con datos del autor
CREATE INDEX `idx_news_poster` ON `news` (`poster_id`, `newsid`);

-- pm: creación de tabla de mensajería privada e índices
CREATE TABLE IF NOT EXISTS `pm` (
  `id` int(11) NOT NULL,
  `id2` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `user1` int(11) NOT NULL,
  `user2` int(11) NOT NULL,
  `message` text NOT NULL,
  `timestamp` int(11) NOT NULL,
  `user1read` varchar(3) NOT NULL DEFAULT 'no',
  `user2read` varchar(3) NOT NULL DEFAULT 'no',
  PRIMARY KEY (`id`, `id2`),
  KEY `idx_pm_user1` (`user1`, `user1read`),
  KEY `idx_pm_user2` (`user2`, `user2read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
