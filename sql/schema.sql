CREATE DATABASE IF NOT EXISTS lsi_pfe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lsi_pfe_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('etudiant', 'encadrant') NOT NULL DEFAULT 'etudiant',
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
    statut ENUM('disponible', 'reserve') NOT NULL DEFAULT 'disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (encadrant_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (etudiant_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Comptes de test (mot de passe : Test1234)
INSERT INTO users (id, nom, email, password_hash, role) VALUES
(1, 'Pr.MAHBOUB', 'mahboub@encadrant.ma', '$2y$10$wOn3Tleve9FnVrTUaqUX4OxRi5Qg78BJlRTHEFFa34pq3sEbAqUb2', 'encadrant'),
(2, 'BA-JALLOUL', 'ba-jalloul@etudiant.ma', '$2y$10$wOn3Tleve9FnVrTUaqUX4OxRi5Qg78BJlRTHEFFa34pq3sEbAqUb2', 'etudiant');

-- Sujets d'exemple
INSERT INTO sujets_pfe (titre, description, technologies, encadrant_id, statut) VALUES
('Plateforme e-commerce', 'Boutique en ligne avec panier et paiement.', 'PHP, MySQL', 1, 'disponible'),
('Application mobile de suivi', 'Suivi des activités sportives.', 'Flutter, Firebase', 1, 'disponible'),
('Tableau de bord analytique', 'Visualisation de données de ventes.', 'Python, Django', 1, 'disponible');