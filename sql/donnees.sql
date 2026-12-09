-- =============================================================
--  Données de test (cohérentes : dates d'embauche passées, prix positifs…)
--  À importer APRÈS schema.sql
-- =============================================================
USE intranet;

INSERT INTO service (nom) VALUES
    ('Direction'), ('Production'), ('Qualité'), ('Communication'), ('Administration');

INSERT INTO employe (nom, prenom, email, poste, date_embauche, service_id) VALUES
    ('Dubois',  'Pierre', 'pierre.dubois@entreprise.lan',  'Directeur',             '2019-03-01', 1),
    ('Lambert', 'Jean',   'jean.lambert@entreprise.lan',   'Brasseur',              '2021-09-15', 2),
    ('Martin',  'Sophie', 'sophie.martin@entreprise.lan',  'Brasseuse',             '2022-01-10', 2),
    ('Leroy',   'Maxime', 'maxime.leroy@entreprise.lan',   'Responsable qualité',   '2020-06-01', 3),
    ('Petit',   'Emma',   'emma.petit@entreprise.lan',     'Chargée de communication', '2023-04-03', 4),
    ('Moreau',  'Lucas',  'lucas.moreau@entreprise.lan',   'Comptable',             '2018-11-19', 5);

INSERT INTO produit (nom, description, prix, stock, publie) VALUES
    ('Bière Blonde',  'Blonde légère et fruitée, 5,5 %.',          9.50, 140, TRUE),
    ('Bière Brune',   'Brune aux notes de café et de caramel, 7 %.', 11.50, 200, TRUE),
    ('Bière Ambrée',  'Ambrée maltée, 6,5 %.',                     13.50,  50, TRUE),
    ('Bière Blanche', 'Blanche au zeste d''orange, 4,8 %.',        10.50,   0, TRUE),
    ('Cuvée de Noël', 'Édition limitée, pas encore commercialisée.', 15.00, 30, FALSE);

-- Comptes de test (mots de passe hachés avec password_hash) :
--   admin   / admin123    → rôle admin   (peut tout modifier)
--   lecteur / lecteur123  → rôle lecteur (consultation seulement)
INSERT INTO utilisateur (login, nom_complet, mot_de_passe, role) VALUES
    ('admin',   'Administrateur', '$2y$10$gl0iYYN0Oxxlwy7ftXh0GeqHQ3/8nLToyaFrQvbZwFPpE0Q4XK88u', 'admin'),
    ('lecteur', 'Lecteur Test',   '$2y$10$AZpUAWgNSFF6/vdFLCn5BuUwaQVnO7IKW4NN6SBM8guC6n/ZB5wh.', 'lecteur');
