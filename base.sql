DROP DATABASE IF EXISTS IMC;
CREATE DATABASE IMC;
USE IMC;

-- Table des utilisateurs (Gère l'auth et le profil de base)
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    mdp VARCHAR(255) NOT NULL,
    genre ENUM('M', 'F') NOT NULL, -- Plus précis pour les calculs de santé
    solde DECIMAL(12,2) NOT NULL DEFAULT 0,
    est_gold BOOLEAN NOT NULL DEFAULT FALSE,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB;

-- Table des détails (Séparation en 2 pages lors de l'inscription)
CREATE TABLE profils (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    taille DECIMAL(5,2) NOT NULL, -- en mètres (ex: 1.75)
    poids DECIMAL(5,2) NOT NULL, -- en kg (ex: 70.50)
    imc_initial DECIMAL(5,2) NOT NULL,
    id_objectif INT NOT NULL, -- Ajout de la liaison avec l'objectif
    date_enregistrement TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_details_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des objectifs (Les 3 choix du sujet)
CREATE TABLE objectifs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) -- 'Augmenter son poids', 'Réduire son poids', 'Atteindre son IMC idéal'
) ENGINE=InnoDB;

-- Table des régimes (Composition demandée)
CREATE TABLE regimes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL UNIQUE,
    p_viande DECIMAL(5,2) NOT NULL, -- % viande
    p_poisson DECIMAL(5,2) NOT NULL, -- % poisson[cite: 1]
    p_volaille DECIMAL(5,2) NOT NULL, -- % volaille[cite: 1]
    impact_poids_par_semaine DECIMAL(5,2) NOT NULL -- Variation poids[cite: 1]
) ENGINE=InnoDB;

-- Table des prix (Car le prix varie selon la durée)[cite: 1]
CREATE TABLE regimes_prix (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_regime BIGINT UNSIGNED NOT NULL,
    duree_jours INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_regime) REFERENCES regimes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des activités sportives[cite: 1]
CREATE TABLE sports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL UNIQUE,
    calories_burn_index DECIMAL(5,2) NOT NULL
) ENGINE=InnoDB;

-- Codes wallet (Les 15 codes requis)[cite: 1]
CREATE TABLE codes_wallet (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(60) NOT NULL UNIQUE,
    montant DECIMAL(10,2) NOT NULL,
    est_valide BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

-- Suivi des achats (Pour les stats du Back Office et export PDF)[cite: 1]
CREATE TABLE achats (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    id_regime BIGINT UNSIGNED, -- Si c'est un régime
    type ENUM('regime', 'gold') NOT NULL,
    montant_paye DECIMAL(10,2) NOT NULL,
    date_achat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_achats_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO objectifs (libelle) VALUES
('Perte de poids'),
('Prise de Masse'),
('Atteindre son IMC idéal');