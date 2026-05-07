-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 07 mai 2026 à 10:31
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
-- Base de données : `binidang_market_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `annonces`
--

CREATE TABLE `annonces` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `categorie` enum('Alimentaire','Vêtements','Électronique','Services','Autre') NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `negociable` tinyint(1) DEFAULT 0,
  `localisation` varchar(150) DEFAULT NULL,
  `statut` enum('disponible','vendu','suspendu') DEFAULT 'disponible',
  `date_publication` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL,
  `evaluateur_id` int(11) NOT NULL,
  `evalue_id` int(11) NOT NULL,
  `annonce_id` int(11) NOT NULL,
  `note` int(11) NOT NULL CHECK (`note` between 1 and 5),
  `commentaire` varchar(300) DEFAULT NULL,
  `date_eval` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `expediteur_id` int(11) NOT NULL,
  `destinataire_id` int(11) NOT NULL,
  `annonce_id` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `date_envoi` datetime DEFAULT current_timestamp(),
  `lu` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `photos_annonces`
--

CREATE TABLE `photos_annonces` (
  `id` int(11) NOT NULL,
  `annonce_id` int(11) NOT NULL,
  `chemin_photo` varchar(255) NOT NULL,
  `ordre` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT 'default.png',
  `role` enum('user','admin') DEFAULT 'user',
  `date_inscription` datetime DEFAULT current_timestamp(),
  `statut` enum('actif','suspendu') DEFAULT 'actif',
  `mode_paiement` enum('Orange Money','MTN Mobile Money','Les deux') DEFAULT NULL,
  `numero_paiement` varchar(20) DEFAULT NULL,
  `type_activite` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `photo`, `role`, `date_inscription`, `statut`, `mode_paiement`, `numero_paiement`, `type_activite`) VALUES
(1, 'falmata', 'haroune kamba', 'falmataharoune80@gmail.com', '$2y$10$kdjQVuu/PpSyEXJDv0pvZOLT1XMXcuTAjGJYNYlQt5.in2oKzIRh.', '692773799', 'default.png', 'admin', '2026-04-12 12:02:24', 'actif', 'Les deux', '692773799/670551560', 'tous'),
(2, 'Ahlam', 'Haroun', 'harounfalmata550@gmail.com', '$2y$10$FDLvHfupaK1W4irLSYJLpuyEOdNnO175XsPeHxmJBzK5pLD5U9D0G', '670551560', 'default.png', 'user', '2026-04-12 14:30:09', 'actif', 'Les deux', '694414001/670551560', 'Chaussures'),
(3, 'kerry', 'bryan', 'kerry@gmail.com', '$2y$10$8wL2CAXKJmgVRwx53V9dtOsRsk/q8HMBCL2b7onqtyOJjrAVq0CmK', '655461298', 'default.png', 'user', '2026-04-12 16:48:37', 'actif', NULL, NULL, NULL),
(4, 'prince', 'bella', 'prince@gmail.com', '$2y$10$pw30otH1wOhC7a6wFUr62eHjU4yJveZPLTpfykUZUbzw41HuRZ36O', '6754395466', 'default.png', 'user', '2026-04-12 17:18:32', 'actif', NULL, NULL, NULL),
(5, 'ids', 'idrissou', 'ids@gmail.com', '$2y$10$MTTx.yYAUZHcWoIGG4Drlu2SMoT5Ny5VKqA0LFbOocsiXhfJkUyg6', '693756830', 'default.png', 'user', '2026-04-12 22:38:08', 'actif', NULL, NULL, NULL),
(6, 'NGAR ABEL', 'DADRINGAR', 'dadringar@gmail.com', '$2y$10$BHSs0G6U0hyxLenbflShDuYGk3kZJoC83J85Ey7BYzfO9ocwIyhh.', '656965654', 'default.png', 'user', '2026-04-13 11:28:59', 'actif', NULL, NULL, NULL),
(7, 'mohamed', 'arafat', 'mohamed@gmail.com', '$2y$10$hrvLNMtOHdw5fAo8wY63NePBHUTPJpw0BEI08zZ5MtcMb3KAlK/U2', '694363925', 'default.png', 'user', '2026-04-14 14:40:03', 'actif', NULL, NULL, NULL),
(8, 'hissein', 'yaya', 'hisseinyayabouba28@gmail.com', '$2y$10$Vx0fQbtqbvOHQkNigqUHuexW7A5cUH1r4LjnPPkTuLBbi.6IlJL1O', '689818144', 'default.png', 'user', '2026-04-20 14:40:14', 'actif', NULL, NULL, NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `annonces`
--
ALTER TABLE `annonces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evaluateur_id` (`evaluateur_id`),
  ADD KEY `evalue_id` (`evalue_id`),
  ADD KEY `annonce_id` (`annonce_id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expediteur_id` (`expediteur_id`),
  ADD KEY `destinataire_id` (`destinataire_id`),
  ADD KEY `annonce_id` (`annonce_id`);

--
-- Index pour la table `photos_annonces`
--
ALTER TABLE `photos_annonces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `annonce_id` (`annonce_id`);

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
-- AUTO_INCREMENT pour la table `annonces`
--
ALTER TABLE `annonces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `photos_annonces`
--
ALTER TABLE `photos_annonces`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `annonces`
--
ALTER TABLE `annonces`
  ADD CONSTRAINT `annonces_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `evaluations_ibfk_1` FOREIGN KEY (`evaluateur_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_ibfk_2` FOREIGN KEY (`evalue_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluations_ibfk_3` FOREIGN KEY (`annonce_id`) REFERENCES `annonces` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`expediteur_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`destinataire_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`annonce_id`) REFERENCES `annonces` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `photos_annonces`
--
ALTER TABLE `photos_annonces`
  ADD CONSTRAINT `photos_annonces_ibfk_1` FOREIGN KEY (`annonce_id`) REFERENCES `annonces` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
