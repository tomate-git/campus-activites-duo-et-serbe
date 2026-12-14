-- À importer une seule fois, après 02_evolution.sql.
-- Une annulation conserve l'activité et ferme les nouvelles inscriptions.

USE campus_activites;

ALTER TABLE activite
    ADD COLUMN etat ENUM('ouverte', 'annulee') NOT NULL DEFAULT 'ouverte' AFTER capacite;
