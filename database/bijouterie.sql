-- =====================================================================
-- Base de données : bijouterie
-- SGBD            : MySQL 8 / MariaDB 10.4+ (XAMPP)
-- Import          : phpMyAdmin > Importer, ou  mysql -u root < bijouterie.sql
-- =====================================================================

DROP DATABASE IF EXISTS bijouterie;
CREATE DATABASE bijouterie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bijouterie;

-- ---------------------------------------------------------------------
-- 1. HÉRITAGE UTILISATEUR -> CLIENT / ADMIN  (contrainte XT)
-- ---------------------------------------------------------------------
CREATE TABLE utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom            VARCHAR(50)  NOT NULL,
    email          VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe   VARCHAR(255) NOT NULL            -- haché avec password_hash()
) ENGINE=InnoDB;

CREATE TABLE client (
    id_utilisateur   INT PRIMARY KEY,
    prenom           VARCHAR(50)  NOT NULL,
    telephone        VARCHAR(20),
    adresse          VARCHAR(255),
    date_inscription DATE NOT NULL DEFAULT (CURRENT_DATE),
    CONSTRAINT fk_client_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE admin (
    id_utilisateur INT PRIMARY KEY,
    role           VARCHAR(30) NOT NULL DEFAULT 'gestionnaire',
    CONSTRAINT fk_admin_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. CATALOGUE
-- ---------------------------------------------------------------------
CREATE TABLE categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    libelle      VARCHAR(50) NOT NULL UNIQUE,
    description  VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE produit (
    id_produit   INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100) NOT NULL,
    description  VARCHAR(500),
    prix         DECIMAL(10,2) NOT NULL CHECK (prix > 0),
    stock        INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    image        VARCHAR(500),
    matiere      VARCHAR(50),
    date_ajout   DATE NOT NULL DEFAULT (CURRENT_DATE),
    id_categorie INT NOT NULL,
    CONSTRAINT fk_produit_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie(id_categorie) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Spécialisation de PRODUIT (contrainte X : exclusif)
CREATE TABLE bague (
    id_produit  INT PRIMARY KEY,
    taille_doigt TINYINT NOT NULL,
    CONSTRAINT fk_bague_produit FOREIGN KEY (id_produit)
        REFERENCES produit(id_produit) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE collier (
    id_produit INT PRIMARY KEY,
    longueur_cm DECIMAL(5,1) NOT NULL,
    CONSTRAINT fk_collier_produit FOREIGN KEY (id_produit)
        REFERENCES produit(id_produit) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE bracelet (
    id_produit INT PRIMARY KEY,
    tour_poignet_cm DECIMAL(4,1) NOT NULL,
    CONSTRAINT fk_bracelet_produit FOREIGN KEY (id_produit)
        REFERENCES produit(id_produit) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE boucle_oreille (
    id_produit INT PRIMARY KEY,
    type_attache VARCHAR(30) NOT NULL,
    CONSTRAINT fk_boucle_produit FOREIGN KEY (id_produit)
        REFERENCES produit(id_produit) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. COMMANDES
-- ---------------------------------------------------------------------
CREATE TABLE commande (
    id_commande       INT AUTO_INCREMENT PRIMARY KEY,
    date_commande     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut            ENUM('en_attente','confirmee','expediee','livree','annulee')
                      NOT NULL DEFAULT 'en_attente',
    montant_total     DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (montant_total >= 0),
    adresse_livraison VARCHAR(255) NOT NULL,
    id_client         INT NOT NULL,
    CONSTRAINT fk_commande_client FOREIGN KEY (id_client)
        REFERENCES client(id_utilisateur) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ligne_commande (
    id_commande   INT NOT NULL,
    id_produit    INT NOT NULL,
    quantite      INT NOT NULL CHECK (quantite > 0),
    prix_unitaire DECIMAL(10,2) NOT NULL CHECK (prix_unitaire > 0),   -- prix figé à l'achat
    PRIMARY KEY (id_commande, id_produit),
    CONSTRAINT fk_ligne_commande FOREIGN KEY (id_commande)
        REFERENCES commande(id_commande) ON DELETE CASCADE,
    CONSTRAINT fk_ligne_produit FOREIGN KEY (id_produit)
        REFERENCES produit(id_produit) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. INDEX (recherche / filtres)
-- ---------------------------------------------------------------------
CREATE INDEX idx_produit_categorie ON produit(id_categorie);
CREATE INDEX idx_produit_nom       ON produit(nom);
CREATE INDEX idx_commande_client   ON commande(id_client);
CREATE INDEX idx_commande_statut   ON commande(statut);

-- ---------------------------------------------------------------------
-- 5. VUES (statistiques admin)
-- ---------------------------------------------------------------------
CREATE VIEW v_ventes_par_produit AS
SELECT p.id_produit, p.nom,
       SUM(l.quantite)                  AS quantite_vendue,
       SUM(l.quantite * l.prix_unitaire) AS chiffre_affaires
FROM ligne_commande l
JOIN produit  p ON p.id_produit  = l.id_produit
JOIN commande c ON c.id_commande = l.id_commande
WHERE c.statut <> 'annulee'
GROUP BY p.id_produit, p.nom;

CREATE VIEW v_ventes_par_categorie AS
SELECT cat.libelle,
       SUM(l.quantite * l.prix_unitaire) AS chiffre_affaires
FROM ligne_commande l
JOIN produit   p   ON p.id_produit   = l.id_produit
JOIN categorie cat ON cat.id_categorie = p.id_categorie
JOIN commande  c   ON c.id_commande  = l.id_commande
WHERE c.statut <> 'annulee'
GROUP BY cat.libelle;

-- =====================================================================
-- DONNÉES DE TEST
-- Mot de passe de tous les comptes de test : password
-- (hash bcrypt standard ; en production, utiliser password_hash())
-- =====================================================================
INSERT INTO utilisateur (nom, email, mot_de_passe) VALUES
('Administrateur', 'admin@bijouterie.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Alaoui',  'sara@mail.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Bennani', 'omar@mail.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO admin (id_utilisateur, role) VALUES (1, 'super_admin');

INSERT INTO client (id_utilisateur, prenom, telephone, adresse) VALUES
(2, 'Sara', '0600000001', '12 rue des Orangers, Agadir'),
(3, 'Omar', '0600000002', '5 avenue Hassan II, Casablanca');

INSERT INTO categorie (libelle, description) VALUES
('Bagues',            'Bagues en or, argent et pierres précieuses'),
('Colliers',          'Colliers et pendentifs'),
('Bracelets',         'Bracelets et joncs'),
('Boucles d''oreilles','Boucles d''oreilles, créoles et puces');

INSERT INTO produit (nom, description, prix, stock, image, matiere, id_categorie) VALUES
('Bague Solitaire Éclat',   'Bague solitaire avec zircon', 1450.00, 8,  'bague1.jpg',   'Or 18k',     1),
('Bague Alliance Classique','Alliance fine et élégante',    980.00, 15, 'bague2.jpg',   'Or 18k',     1),
('Collier Perle Nacrée',    'Collier avec perle de culture',1200.00,6,  'collier1.jpg', 'Argent 925', 2),
('Pendentif Cœur',          'Pendentif cœur avec chaîne',    650.00,12, 'collier2.jpg', 'Argent 925', 2),
('Bracelet Jonc Doré',      'Jonc rigide poli',             1100.00,10, 'bracelet1.jpg','Or 18k',     3),
('Bracelet Chaîne Fine',    'Chaîne maille forçat',          420.00,20, 'bracelet2.jpg','Argent 925', 3),
('Créoles Lumière',         'Créoles légères',               780.00,14, 'boucles1.jpg', 'Or 18k',     4),
('Puces Diamant',           'Puces serties de diamants',    2900.00,4,  'boucles2.jpg', 'Or blanc',   4);

INSERT INTO bague (id_produit, taille_doigt) VALUES (1, 54), (2, 52);
INSERT INTO collier (id_produit, longueur_cm) VALUES (3, 45.0), (4, 42.0);
INSERT INTO bracelet (id_produit, tour_poignet_cm) VALUES (5, 17.0), (6, 18.0);
INSERT INTO boucle_oreille (id_produit, type_attache) VALUES (7, 'Fermoir créole'), (8, 'Poussette');

INSERT INTO commande (date_commande, statut, montant_total, adresse_livraison, id_client) VALUES
('2026-11-20 14:30:00', 'livree',   2430.00, '12 rue des Orangers, Agadir', 2),
('2026-12-01 10:15:00', 'expediee', 1200.00, '5 avenue Hassan II, Casablanca', 3),
('2026-12-05 18:40:00', 'en_attente', 420.00, '12 rue des Orangers, Agadir', 2);

INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES
(1, 1, 1, 1450.00),
(1, 2, 1,  980.00),
(2, 3, 1, 1200.00),
(3, 6, 1,  420.00);
