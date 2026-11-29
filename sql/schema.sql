CREATE DATABASE IF NOT EXISTS lsi_pfe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lsi_pfe_db;
CREATE TABLE users (
id INT AUTO_INCREMENT PRIMARY KEY,
nom VARCHAR(100) NOT NULL,
email VARCHAR(150) NOT NULL UNIQUE,
password_hash VARCHAR(255) NOT NULL,
role ENUM(&#39;etudiant&#39;, &#39;encadrant&#39;) NOT NULL DEFAULT &#39;etudiant&#39;,
remember_token VARCHAR(64) NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE sujets_pfe (
id INT AUTO_INCREMENT PRIMARY KEY,
titre VARCHAR(200) NOT NULL,
description TEXT NOT NULL,
technologies VARCHAR(150) NOT NULL,
encadrant_id INT NOT NULL,
etudiant_id INT NULL UNIQUE,
statut ENUM(&#39;disponible&#39;, &#39;reserve&#39;) NOT NULL DEFAULT &#39;disponible&#39;,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (encadrant_id) REFERENCES users(id) ON DELETE CASCADE,
FOREIGN KEY (etudiant_id) REFERENCES users(id) ON DELETE SET NULL
);