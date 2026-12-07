CREATE DATABASE IF NOT EXISTS campus_activites CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_activites;

-- Catégories : une catégorie classe plusieurs activités
CREATE TABLE IF NOT EXISTS categorie (
id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
nom VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Comptes : un compte crée plusieurs activités et s'inscrit à plusieurs activités
CREATE TABLE IF NOT EXISTS compte (
id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
nom VARCHAR(80) NOT NULL,
prenom VARCHAR(80) NOT NULL,
email VARCHAR(150) NOT NULL UNIQUE,
mot_de_passe VARCHAR(255) NOT NULL,
date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS activite (
id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
titre VARCHAR(120) NOT NULL,
description TEXT NOT NULL,
date_activite DATETIME NOT NULL,
lieu VARCHAR(120) NOT NULL,
capacite INT UNSIGNED NOT NULL,
categorie_id INT UNSIGNED NOT NULL,
createur_id INT UNSIGNED NOT NULL,
CONSTRAINT fk_activite_categorie FOREIGN KEY (categorie_id)
REFERENCES categorie(id) ON UPDATE CASCADE ON DELETE RESTRICT,
CONSTRAINT fk_activite_createur FOREIGN KEY (createur_id)
REFERENCES compte(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Inscriptions : table d'association entre compte et activité
CREATE TABLE IF NOT EXISTS inscription (
id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
compte_id INT UNSIGNED NOT NULL,
activite_id INT UNSIGNED NOT NULL,
date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
CONSTRAINT fk_inscription_compte FOREIGN KEY (compte_id)
REFERENCES compte(id) ON UPDATE CASCADE ON DELETE CASCADE,
CONSTRAINT fk_inscription_activite FOREIGN KEY (activite_id)
REFERENCES activite(id) ON UPDATE CASCADE ON DELETE CASCADE,
-- Un compte ne s'inscrit qu'une fois à une même activité
CONSTRAINT uq_inscription UNIQUE (compte_id, activite_id)
) ENGINE=InnoDB;

-- Limite de capacité : refuse l'inscription si l'activité est complète
DELIMITER //
CREATE TRIGGER trg_inscription_capacite
BEFORE INSERT ON inscription
FOR EACH ROW
BEGIN
DECLARE nb_inscrits INT UNSIGNED;
DECLARE cap INT UNSIGNED;

SELECT capacite INTO cap FROM activite WHERE id = NEW.activite_id FOR UPDATE;
SELECT COUNT(*) INTO nb_inscrits FROM inscription WHERE activite_id = NEW.activite_id;

IF nb_inscrits >= cap THEN
SIGNAL SQLSTATE '45000'
SET MESSAGE_TEXT = 'Capacité maximale atteinte pour cette activité';
END IF;
END//
DELIMITER ;

-- Données de départ
INSERT INTO categorie (id, nom) VALUES
(1, 'Atelier'),
(2, 'Numérique'),
(3, 'Rencontre'),
(4, 'Sport');

INSERT INTO compte (id, nom, prenom, email, mot_de_passe) VALUES
(1, 'Martin', 'Claire', 'claire.martin@campus.fr', '$2y$10$remplacer_par_un_hash_bcrypt_1'),
(2, 'Durand', 'Lucas', 'lucas.durand@campus.fr', '$2y$10$remplacer_par_un_hash_bcrypt_2'),
(3, 'Petit', 'Emma', 'emma.petit@campus.fr', '$2y$10$remplacer_par_un_hash_bcrypt_3');

-- Les dates sont calculées le jour de l'import. Les quatre identifiants restent stables.
INSERT INTO activite (id, titre, description, date_activite, lieu, capacite, categorie_id, createur_id) VALUES
(1, 'Atelier réparation', 'Diagnostiquez une panne simple.', TIMESTAMP(CURRENT_DATE + INTERVAL 7 DAY, '14:00:00'), 'Salle B12', 12, 1, 1),
(2, 'Découverte du jeu vidéo', 'Créez un niveau jouable en équipe.', TIMESTAMP(CURRENT_DATE + INTERVAL 10 DAY, '16:30:00'), 'Salle informatique', 16, 2, 1),
(3, 'Rencontre avec des anciens', 'Échangez sur les métiers après le BTS.', TIMESTAMP(CURRENT_DATE + INTERVAL 15 DAY, '17:00:00'), 'Auditorium', 30, 3, 2),
(4, 'Tournoi du campus', 'Affrontez d''autres équipes dans une ambiance conviviale.', TIMESTAMP(CURRENT_DATE + INTERVAL 20 DAY, '15:00:00'), 'Gymnase', 24, 4, 2);

INSERT INTO inscription (compte_id, activite_id) VALUES
(1, 3),
(2, 1),
(3, 1),
(3, 2);