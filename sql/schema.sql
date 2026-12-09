-- =============================================================
--  Schéma de la base « intranet »
--  MCD → MLD :
--    SERVICE (1,N) ── emploie ── (1,1) EMPLOYE
--      → la clé étrangère service_id va du côté 1,1 : dans employe
--    PRODUIT et UTILISATEUR sont indépendants
-- =============================================================

DROP DATABASE IF EXISTS intranet;
CREATE DATABASE intranet CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE intranet;

-- Les services de l'entreprise (Direction, Production…)
CREATE TABLE service (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Les employés : chacun appartient à exactement un service
CREATE TABLE employe (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(50)  NOT NULL,
    prenom        VARCHAR(50)  NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    poste         VARCHAR(50)  NOT NULL,
    date_embauche DATE         NOT NULL,
    service_id    INT          NOT NULL,
    CONSTRAINT fk_employe_service
        FOREIGN KEY (service_id) REFERENCES service(id)
        ON DELETE RESTRICT   -- impossible de supprimer un service qui a encore des employés
) ENGINE=InnoDB;

-- Les produits : visibles sur l'extranet seulement si publie = TRUE
CREATE TABLE produit (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(80)   NOT NULL,
    description TEXT          NOT NULL,
    prix        DECIMAL(8,2)  NOT NULL,          -- DECIMAL et pas FLOAT pour de l'argent
    stock       INT           NOT NULL DEFAULT 0,
    publie      BOOLEAN       NOT NULL DEFAULT FALSE,
    CONSTRAINT chk_prix  CHECK (prix >= 0),
    CONSTRAINT chk_stock CHECK (stock >= 0)
) ENGINE=InnoDB;

-- Comptes locaux (utilisés quand l'authentification n'est pas branchée sur l'Active Directory)
CREATE TABLE utilisateur (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    login        VARCHAR(50)  NOT NULL UNIQUE,
    nom_complet  VARCHAR(100) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,           -- hash produit par password_hash(), JAMAIS en clair
    role         ENUM('admin', 'lecteur') NOT NULL DEFAULT 'lecteur'
) ENGINE=InnoDB;
