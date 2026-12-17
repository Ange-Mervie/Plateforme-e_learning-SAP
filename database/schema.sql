CREATE TABLE IF NOT EXISTS demandes_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(32) NOT NULL UNIQUE,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telephone VARCHAR(50) NOT NULL,
    ville VARCHAR(120) DEFAULT NULL,
    pays VARCHAR(120) DEFAULT NULL,
    situation VARCHAR(120) DEFAULT NULL,
    formation VARCHAR(255) DEFAULT NULL,
    formation_slug VARCHAR(255) DEFAULT NULL,
    module VARCHAR(255) DEFAULT NULL,
    formateur VARCHAR(120) DEFAULT NULL,
    niveau VARCHAR(100) DEFAULT NULL,
    objectif VARCHAR(255) DEFAULT NULL,
    mode VARCHAR(100) DEFAULT NULL,
    disponibilite VARCHAR(100) DEFAULT NULL,
    date_debut DATE DEFAULT NULL,
    deja_utilise_sap VARCHAR(20) DEFAULT NULL,
    deja_formation_sap VARCHAR(20) DEFAULT NULL,
    attentes TEXT,
    message TEXT,
    consentement TINYINT(1) NOT NULL DEFAULT 0,
    statut VARCHAR(50) NOT NULL DEFAULT 'nouvelle',
    assigned_trainer VARCHAR(120) DEFAULT NULL,
    internal_comment TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL,
    INDEX idx_demandes_statut (statut),
    INDEX idx_demandes_created (created_at),
    INDEX idx_demandes_email (email),
    INDEX idx_demandes_trainer (assigned_trainer)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) NOT NULL UNIQUE,
    nom VARCHAR(255) NOT NULL,
    module VARCHAR(255) DEFAULT NULL,
    description TEXT,
    objectifs TEXT,
    competences TEXT,
    prerequisites TEXT,
    programme TEXT,
    formateur_id INT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(255) NOT NULL UNIQUE,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) DEFAULT NULL,
    telephone VARCHAR(50) DEFAULT NULL,
    specialite VARCHAR(255) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
