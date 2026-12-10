-- Migration for an existing demandes_contact table.
-- Back up the table before running these statements.

ALTER TABLE demandes_contact
    ADD COLUMN reference VARCHAR(32) NULL AFTER id,
    ADD COLUMN ville VARCHAR(120) NULL AFTER telephone,
    ADD COLUMN situation VARCHAR(120) NULL AFTER pays,
    ADD COLUMN formation_slug VARCHAR(255) NULL AFTER formation,
    ADD COLUMN formateur VARCHAR(120) NULL AFTER module,
    ADD COLUMN objectif VARCHAR(255) NULL AFTER niveau,
    ADD COLUMN mode VARCHAR(100) NULL AFTER objectif,
    ADD COLUMN disponibilite VARCHAR(100) NULL AFTER mode,
    ADD COLUMN date_debut DATE NULL AFTER disponibilite,
    ADD COLUMN deja_utilise_sap VARCHAR(20) NULL AFTER date_debut,
    ADD COLUMN deja_formation_sap VARCHAR(20) NULL AFTER deja_utilise_sap,
    ADD COLUMN attentes TEXT NULL AFTER deja_formation_sap,
    ADD COLUMN consentement TINYINT(1) NOT NULL DEFAULT 0 AFTER message,
    ADD COLUMN assigned_trainer VARCHAR(120) NULL AFTER statut,
    ADD COLUMN internal_comment TEXT NULL AFTER assigned_trainer,
    ADD COLUMN updated_at DATETIME NULL AFTER created_at;

UPDATE demandes_contact
SET reference = CONCAT('ELV-', DATE_FORMAT(created_at, '%Y%m%d'), '-', LPAD(id, 6, '0'))
WHERE reference IS NULL OR reference = '';

-- Add the unique index after references are filled.
ALTER TABLE demandes_contact
    ADD UNIQUE KEY uq_demandes_reference (reference),
    ADD INDEX idx_demandes_statut (statut),
    ADD INDEX idx_demandes_created (created_at),
    ADD INDEX idx_demandes_email (email),
    ADD INDEX idx_demandes_trainer (assigned_trainer);

ALTER TABLE demandes_contact
    MODIFY COLUMN reference VARCHAR(32) NOT NULL;
