-- MySQL :  mysql -u root < database/schema.sql
CREATE DATABASE IF NOT EXISTS exam_18_12_2026 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE exam_18_12_2026;

CREATE TABLE IF NOT EXISTS exemple (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

INSERT INTO exemple (nom) VALUES ('Premier'), ('Deuxième');
