
CREATE DATABASE IF NOT EXISTS touche_pas_au_klaxon
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE touche_pas_au_klaxon;

-- Table des employés
CREATE TABLE utilisateurs (
    id_utilisateur INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'utilisateur'
) ENGINE=InnoDB;

-- Table des agences
CREATE TABLE agences (
    id_agence INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ville VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Table des trajets
CREATE TABLE trajets (
    id_trajet INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    places_total INT UNSIGNED NOT NULL,
    places_disponibles INT UNSIGNED NOT NULL,
    depart_at DATETIME NOT NULL,
    arrivee_at DATETIME NOT NULL,

    id_agence_depart INT UNSIGNED NOT NULL,
    id_agence_arrivee INT UNSIGNED NOT NULL,
    id_utilisateur INT UNSIGNED NOT NULL,

    CONSTRAINT fk_depart
        FOREIGN KEY (id_agence_depart)
        REFERENCES agences(id_agence),

    CONSTRAINT fk_arrivee
        FOREIGN KEY (id_agence_arrivee)
        REFERENCES agences(id_agence),

    CONSTRAINT fk_utilisateur
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur),

    CONSTRAINT chk_agences
        CHECK (id_agence_depart <> id_agence_arrivee),

    CONSTRAINT chk_dates
        CHECK (arrivee_at > depart_at),

    CONSTRAINT chk_places
        CHECK (
            places_total > 0
            AND places_disponibles <= places_total
        )
) ENGINE=InnoDB;
