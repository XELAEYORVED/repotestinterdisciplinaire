-- =============================================================
--  Utilisateur MySQL dédié à l'application (pour le serveur de production)
--  Principe du moindre privilège : jamais « root » pour une appli web.
--  Change le mot de passe, puis reporte-le dans config/config.php
-- =============================================================
CREATE USER IF NOT EXISTS 'intranet_app'@'localhost' IDENTIFIED BY 'ChangeMoi!2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON intranet.* TO 'intranet_app'@'localhost';
FLUSH PRIVILEGES;
