-- Création de la BBD
CREATE DATABASE IF NOT EXISTS book_library CHARSET utf8mb4;

-- Utilisation de la BBD
USE book_library;

-- Création de la table "category"
CREATE TABLE IF NOT EXISTS category(
id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
category_name VARCHAR(50) UNIQUE NOT NULL
)ENGINE=InnoDB;

-- Création de la table "editor"
CREATE TABLE IF NOT EXISTS editor(
id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
editor_name VARCHAR(50) UNIQUE NOT NULL
)ENGINE=InnoDB;

-- Création de la table "book"
CREATE TABLE IF NOT EXISTS book(
id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
title VARCHAR(50) NOT NULL,
summary VARCHAR(255) NOT NULL,
author VARCHAR(50) NOT NULL,
publish_at DATE NOT NULL,
category_id INT NOT NULL,
editor_id INT NOT NULL
)ENGINE=InnoDB;

-- Création des contraintes

ALTER TABLE book
ADD CONSTRAINT fk_to_detail_category
FOREIGN KEY (category_id)
REFERENCES category(id) ON DELETE CASCADE;

ALTER TABLE book
ADD CONSTRAINT fk_to_publish_editor
FOREIGN KEY (editor_id)
REFERENCES editor(id) ON DELETE CASCADE;