-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 28 nov. 2026 à 18:00
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `lsi_pfe_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `sujets_pfe`
--

CREATE TABLE `sujets_pfe` (
  `id` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `technologies` varchar(150) NOT NULL,
  `encadrant_id` int(11) NOT NULL,
  `etudiant_id` int(11) DEFAULT NULL,
  `statut` enum('disponible','reserve') NOT NULL DEFAULT 'disponible',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sujets_pfe`
--

INSERT INTO `sujets_pfe` (`id`, `titre`, `description`, `technologies`, `encadrant_id`, `etudiant_id`, `statut`, `created_at`) VALUES
(1, 'Plateforme e-commerce', 'Boutique en ligne avec panier et paiement.', 'PHP, MySQL', 1, NULL, 'disponible', '2026-11-26 01:06:40'),
(2, 'Application mobile de suivi', 'Suivi des activités sportives.', 'Flutter, Firebase', 1, NULL, 'disponible', '2026-11-26 01:06:40'),
(3, 'Tableau de bord analytique', 'Visualisation de données de ventes.', 'Python, Django', 1, NULL, 'disponible', '2026-11-26 01:06:40');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('etudiant','encadrant') NOT NULL DEFAULT 'etudiant',
  `remember_token` varchar(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `email`, `password_hash`, `role`, `remember_token`, `created_at`) VALUES
(1, 'Pr.MAHBOUB ', 'mahboub@encadrant.ma', '$2y$10$wOn3Tleve9FnVrTUaqUX4OxRi5Qg78BJlRTHEFFa34pq3sEbAqUb2', 'encadrant', NULL, '2026-11-24 02:44:44'),
(2, 'BA-JALLOUL', 'ba-jalloul@etudiant.ma', '$2y$10$wOn3Tleve9FnVrTUaqUX4OxRi5Qg78BJlRTHEFFa34pq3sEbAqUb2', 'etudiant', NULL, '2026-11-24 02:44:44');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `sujets_pfe`
--
ALTER TABLE `sujets_pfe`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `etudiant_id` (`etudiant_id`),
  ADD KEY `encadrant_id` (`encadrant_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `sujets_pfe`
--
ALTER TABLE `sujets_pfe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `sujets_pfe`
--
ALTER TABLE `sujets_pfe`
  ADD CONSTRAINT `sujets_pfe_ibfk_1` FOREIGN KEY (`encadrant_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sujets_pfe_ibfk_2` FOREIGN KEY (`etudiant_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
