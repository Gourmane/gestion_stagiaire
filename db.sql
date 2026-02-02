-- 1. Création de la base de données
CREATE DATABASE IF NOT EXISTS `gestion_stagiaire` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gestion_stagiaire`;

-- 2. Table des Administrateurs (Connexion)
CREATE TABLE IF NOT EXISTS `administrateur` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL, -- ✅ Taille corrigée pour le hachage
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Table des Stagiaires (Gestion)
CREATE TABLE IF NOT EXISTS `stagiaire` (
  `code` INT(11) NOT NULL AUTO_INCREMENT,
  `cin` VARCHAR(20) NOT NULL,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `date_naissance` DATE NOT NULL,
  `adresse` TEXT DEFAULT NULL,
  `filiere` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Table des Posts (Annonces)
CREATE TABLE IF NOT EXISTS `posts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `contenu` TEXT NOT NULL,
  `date_post` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Table Historique (Audit)
CREATE TABLE IF NOT EXISTS `historique` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `admin_email` VARCHAR(150) NOT NULL,
  `operation` VARCHAR(100) NOT NULL,
  `prenom_ST` VARCHAR(100) DEFAULT NULL,
  `nom_ST` VARCHAR(100) DEFAULT NULL,
  `filiere_ST` VARCHAR(100) DEFAULT NULL,
  `date_operation` DATE NOT NULL,
  `time_operation` TIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;