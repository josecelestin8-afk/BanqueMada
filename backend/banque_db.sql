-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 12 juin 2026 à 11:35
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
-- Base de données : `banque_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `client_bancaire`
--

CREATE TABLE `client_bancaire` (
  `id` int(11) NOT NULL,
  `numCompte` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `solde` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `client_bancaire`
--

INSERT INTO `client_bancaire` (`id`, `numCompte`, `nom`, `solde`, `created_at`) VALUES
(2, 'CP20267159', 'Jose', 2000.00, '2026-06-12 08:07:13'),
(4, 'CP20265905', 'NOm', 2000.00, '2026-06-12 08:08:00'),
(6, 'CP20262708', 'Vola Chan', 500.00, '2026-06-12 08:31:24'),
(7, 'CP20265844', 'LLLL', 34000000.00, '2026-06-12 09:07:27');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `login` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `role` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `login`, `password`, `role`, `email`, `nom`) VALUES
(1, 'admin', '1234', 'admin', 'jose@gmail.com', 'jose'),
(2, 'jose', '1234', 'utilisateur', 'admin@gmail.com', 'Jose');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `client_bancaire`
--
ALTER TABLE `client_bancaire`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numCompte` (`numCompte`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `client_bancaire`
--
ALTER TABLE `client_bancaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
