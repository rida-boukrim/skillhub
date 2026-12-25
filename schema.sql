CREATE DATABASE IF NOT EXISTS skillhub_db ;
USE skillhub_db;

CREATE TABLE IF NOT EXISTS formations (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT ,
    titre VARCHAR(50) NOT NULL ,
    descriptione TEXT NOT NULL ,
    categorie ENUM ('Developpement Web','Design','Marketing Digital','Data','Management') NOT NULL ,
    formateur VARCHAR(50) NOT NULL ,
    niveau ENUM ('Debutant','Intermediaire','Avance') NOT NULL ,
    duree INT NOT NULL CHECK (duree > 0),
    prix DECIMAL NOT NULL CHECK (prix >= 0 ),
    date_debut DATE NOT NULL ,
    place INT NOT NULL ,
    imagee VARCHAR(255) NOT NULL ,
    statut ENUM ('Disponible','Complet','Annule') NOT NULL ,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
-- docker compose exec -T mysql sh -c 'exec mysql -uroot -p"$MYSQL_ROOT_PASSWORD" skillhub_db' < schema.sql
-- docker compose exec mysql mysql -uroot -p