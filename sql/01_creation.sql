-- =============================================================
-- Touche pas au klaxon — script de creation de la base
-- Auteur : Charly OFFRY
-- SGBD   : MySQL 8 / MariaDB 10.11
--
-- A executer en premier, avec un compte administrateur du SGBD.
-- =============================================================

DROP DATABASE IF EXISTS klaxon;
CREATE DATABASE klaxon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE klaxon;

-- -------------------------------------------------------------
-- Compte applicatif
-- L'application ne se connecte jamais avec un compte administrateur :
-- ses droits sont limites a la seule base klaxon.
-- -------------------------------------------------------------
DROP USER IF EXISTS 'klaxon'@'localhost';
CREATE USER 'klaxon'@'localhost' IDENTIFIED BY 'Klaxon@2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON klaxon.* TO 'klaxon'@'localhost';
FLUSH PRIVILEGES;

-- -------------------------------------------------------------
-- Les villes ou l'entreprise est implantee.
-- -------------------------------------------------------------
CREATE TABLE agence (
    id_agence INT NOT NULL AUTO_INCREMENT,
    nom       VARCHAR(100) NOT NULL,
    PRIMARY KEY (id_agence),
    CONSTRAINT uq_agence_nom UNIQUE (nom)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- Les employes, importes du systeme RH.
-- Le brief interdit leur creation, modification et suppression
-- par l'application : cette table est alimentee par script.
-- -------------------------------------------------------------
CREATE TABLE utilisateur (
    id_utilisateur INT NOT NULL AUTO_INCREMENT,
    nom            VARCHAR(100) NOT NULL,
    prenom         VARCHAR(100) NOT NULL,
    telephone      VARCHAR(20)  NOT NULL,
    email          VARCHAR(180) NOT NULL,
    mot_de_passe   VARCHAR(255) NOT NULL,
    role           ENUM('utilisateur', 'admin') NOT NULL DEFAULT 'utilisateur',
    PRIMARY KEY (id_utilisateur),
    CONSTRAINT uq_utilisateur_email UNIQUE (email)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- Les trajets proposes.
--
-- Les contraintes CHECK traduisent en base les regles de coherence
-- du cahier des charges. Elles font doublon avec la validation PHP,
-- et c'est voulu : si un jour une autre application ecrit dans cette
-- base, les regles tiennent quand meme.
-- -------------------------------------------------------------
CREATE TABLE trajet (
    id_trajet          INT NOT NULL AUTO_INCREMENT,
    id_agence_depart   INT NOT NULL,
    id_agence_arrivee  INT NOT NULL,
    gdh_depart         DATETIME NOT NULL,
    gdh_arrivee        DATETIME NOT NULL,
    places_total       INT NOT NULL,
    places_disponibles INT NOT NULL,
    id_utilisateur     INT NOT NULL,
    PRIMARY KEY (id_trajet),

    CONSTRAINT fk_trajet_depart  FOREIGN KEY (id_agence_depart)  REFERENCES agence(id_agence),
    CONSTRAINT fk_trajet_arrivee FOREIGN KEY (id_agence_arrivee) REFERENCES agence(id_agence),
    -- Si un employe quitte l'entreprise, ses trajets partent avec lui.
    CONSTRAINT fk_trajet_auteur  FOREIGN KEY (id_utilisateur)    REFERENCES utilisateur(id_utilisateur)
        ON DELETE CASCADE,

    CONSTRAINT ck_agences_differentes CHECK (id_agence_depart <> id_agence_arrivee),
    CONSTRAINT ck_arrivee_apres_depart CHECK (gdh_arrivee > gdh_depart),
    CONSTRAINT ck_places_total_positif CHECK (places_total > 0),
    CONSTRAINT ck_places_disponibles   CHECK (places_disponibles >= 0
                                          AND places_disponibles <= places_total)
) ENGINE=InnoDB;

-- La page d'accueil trie et filtre sur la date de depart a chaque visite :
-- c'est la requete la plus frequente de l'application.
CREATE INDEX idx_trajet_depart ON trajet (gdh_depart);
