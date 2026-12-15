--  Popcorn Review - Fichier 1/2 : création de la base et des tables
--  Rôles : 1 = utilisateur, 2 = critique, 3 = administrateur

DROP DATABASE IF EXISTS popcorn_review;

CREATE DATABASE popcorn_review
CHARACTER SET utf8mb4
COLLATE utf8mb4_0900_ai_ci;

USE popcorn_review;

--  Tables sans clé étrangère

CREATE TABLE utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role INT NOT NULL DEFAULT 1,
    CONSTRAINT uq_utilisateur_pseudo UNIQUE (pseudo),
    CONSTRAINT uq_utilisateur_email UNIQUE (email),
    CONSTRAINT chk_utilisateur_role CHECK (role IN (1, 2, 3))
) ENGINE=InnoDB;

CREATE TABLE film (
    id_film INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    realisateur VARCHAR(150) NOT NULL,
    annee SMALLINT UNSIGNED NOT NULL,
    synopsis TEXT,
    affiche VARCHAR(255),
    CONSTRAINT chk_film_annee CHECK (annee >= 1888)
) ENGINE=InnoDB;

CREATE TABLE categorie (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    CONSTRAINT uq_categorie_nom UNIQUE (nom)
) ENGINE=InnoDB;


--  Tables avec clés étrangères (créées après les tables qu'elles référencent)

CREATE TABLE critique (
    id_critique INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    contenu TEXT NOT NULL,
    note TINYINT UNSIGNED NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    epinglee TINYINT(1) NOT NULL DEFAULT 0, -- 1 = mise en avant par l'admin 
    id_utilisateur INT NOT NULL,
    id_film INT NOT NULL,
    CONSTRAINT chk_critique_note CHECK (note BETWEEN 1 AND 5),
    -- CASCADE : quand un utilisateur supprime son compte, ses critiques n'ont plus de sens sans auteur et sont supprimées avec lui.
    CONSTRAINT fk_critique_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE,
    -- on ne peut pas supprimer un film qui a encore des critiques,, pour ne pas effacer par erreur le travail des critiques.
    CONSTRAINT fk_critique_film FOREIGN KEY (id_film)
        REFERENCES film(id_film)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table d'association AIMER (utilisateur 0,n - 0,n critique)
CREATE TABLE aimer (
    id_utilisateur INT,
    id_critique INT,
    CONSTRAINT pk_aimer PRIMARY KEY (id_utilisateur, id_critique),
    -- CASCADE : un like n'a pas de sens sans l'utilisateur qui l'a donné.
    CONSTRAINT fk_aimer_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateur(id_utilisateur)
        ON DELETE CASCADE ON UPDATE CASCADE,
    -- CASCADE : un like n'a pas de sens sans la critique aimée.
    CONSTRAINT fk_aimer_critique FOREIGN KEY (id_critique)
        REFERENCES critique(id_critique)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Table d'association APPARTENIR (film 1,n - 0,n categorie)
CREATE TABLE appartenir (
    id_film INT,
    id_categorie INT,
    CONSTRAINT pk_appartenir PRIMARY KEY (id_film, id_categorie),
    -- CASCADE : si un film est supprimé, ses liens avec les genres disparaissent.
    CONSTRAINT fk_appartenir_film FOREIGN KEY (id_film)
        REFERENCES film(id_film)
        ON DELETE CASCADE ON UPDATE CASCADE,
    -- RESTRICT : on ne peut pas supprimer un genre encore utilisé par un film.
    CONSTRAINT fk_appartenir_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie(id_categorie)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
