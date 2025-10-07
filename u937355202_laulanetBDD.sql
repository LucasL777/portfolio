-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 07 oct. 2025 à 09:57
-- Version du serveur : 11.8.3-MariaDB-log
-- Version de PHP : 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `u937355202_laulanetBDD`
--

-- --------------------------------------------------------

--
-- Structure de la table `adherent_td4`
--

CREATE TABLE `adherent_td4` (
  `id` int(5) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `login` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `dateNaissance` date NOT NULL,
  `Sexe` tinyint(1) NOT NULL,
  `Annee_BAC` int(4) NOT NULL,
  `tel` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `adherent_td4`
--

INSERT INTO `adherent_td4` (`id`, `nom`, `prenom`, `email`, `login`, `password`, `dateNaissance`, `Sexe`, `Annee_BAC`, `tel`) VALUES
(9, 'ff', 'ff', 'ff@gmail.com', 'ff', '11', '0001-01-01', 0, 2003, 'tel'),
(10, 'gg', 'gg', 'gg@gmail.com', 'gg', '22', '0001-01-01', 0, 2004, 'tel'),
(11, 'tt', 'tt', 'tt@gmail.com', 'tt', '55', '0002-02-22', 0, 2008, '0102030405');

-- --------------------------------------------------------

--
-- Structure de la table `clef_td4`
--

CREATE TABLE `clef_td4` (
  `id` int(11) NOT NULL,
  `nb` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `clef_td4`
--

INSERT INTO `clef_td4` (`id`, `nb`) VALUES
(1, 1111111111);

-- --------------------------------------------------------

--
-- Structure de la table `journastage_classe`
--

CREATE TABLE `journastage_classe` (
  `id_classe` int(11) NOT NULL,
  `libelle` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `journastage_classe`
--

INSERT INTO `journastage_classe` (`id_classe`, `libelle`) VALUES
(1, 'SLAM1'),
(2, 'SISR');

-- --------------------------------------------------------

--
-- Structure de la table `journastage_compte_rendu`
--

CREATE TABLE `journastage_compte_rendu` (
  `id_compte_rendu` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `contenu` text NOT NULL,
  `date` date NOT NULL,
  `PJ` varchar(255) DEFAULT NULL,
  `id_etudiant` int(11) NOT NULL,
  `date_time` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `journastage_compte_rendu`
--

INSERT INTO `journastage_compte_rendu` (`id_compte_rendu`, `titre`, `contenu`, `date`, `PJ`, `id_etudiant`, `date_time`) VALUES
(1, 'Titre 1', 'Compte rendu 1', '2025-05-20', NULL, 2, '2025-05-20'),
(2, 'Titre 2', 'Compte-rendu 2', '2025-09-09', NULL, 9, '2025-09-09'),
(3, 'Titre 3 ', 'Compte-rendu 3', '2025-09-01', NULL, 8, '2025-09-09');

-- --------------------------------------------------------

--
-- Structure de la table `journastage_enseigner`
--

CREATE TABLE `journastage_enseigner` (
  `id_professeur` int(11) NOT NULL,
  `id_classe` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `journastage_enseigner`
--

INSERT INTO `journastage_enseigner` (`id_professeur`, `id_classe`) VALUES
(3, 1),
(3, 2);

-- --------------------------------------------------------

--
-- Structure de la table `journastage_utilisateur`
--

CREATE TABLE `journastage_utilisateur` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `type` int(11) NOT NULL,
  `date_naissance` date NOT NULL,
  `id_classe` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `journastage_utilisateur`
--

INSERT INTO `journastage_utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe`, `type`, `date_naissance`, `id_classe`) VALUES
(1, 'Laulanet', 'Lucas', 'lucas.laulanet08@gmail.com', '5f4dcc3b5aa765d61d8327deb882cf99', 0, '0000-00-00', NULL),
(2, 'Robert', 'Juien', 'robertjulien@email.com', 'b59c67bf196a4758191e42f76670ceba', 1, '2025-01-01', 1),
(3, 'Martin', 'Thomas', 'prof@email.com', '5f4dcc3b5aa765d61d8327deb882cf99', 2, '2024-12-31', NULL),
(8, 'Dupont', 'Marie', 'mariedupont@email.com', '5f4dcc3b5aa765d61d8327deb882cf99', 1, '0000-00-00', 2),
(9, 'Petit', 'Clara', 'petitclara@email.com', '5f4dcc3b5aa765d61d8327deb882cf99', 1, '0000-00-00', 2);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `adherent_td4`
--
ALTER TABLE `adherent_td4`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `clef_td4`
--
ALTER TABLE `clef_td4`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `journastage_classe`
--
ALTER TABLE `journastage_classe`
  ADD PRIMARY KEY (`id_classe`);

--
-- Index pour la table `journastage_compte_rendu`
--
ALTER TABLE `journastage_compte_rendu`
  ADD PRIMARY KEY (`id_compte_rendu`),
  ADD KEY `id_etudiant` (`id_etudiant`);

--
-- Index pour la table `journastage_enseigner`
--
ALTER TABLE `journastage_enseigner`
  ADD PRIMARY KEY (`id_professeur`,`id_classe`),
  ADD KEY `id_classe` (`id_classe`);

--
-- Index pour la table `journastage_utilisateur`
--
ALTER TABLE `journastage_utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_classe` (`id_classe`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `adherent_td4`
--
ALTER TABLE `adherent_td4`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `journastage_classe`
--
ALTER TABLE `journastage_classe`
  MODIFY `id_classe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `journastage_compte_rendu`
--
ALTER TABLE `journastage_compte_rendu`
  MODIFY `id_compte_rendu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `journastage_utilisateur`
--
ALTER TABLE `journastage_utilisateur`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `journastage_compte_rendu`
--
ALTER TABLE `journastage_compte_rendu`
  ADD CONSTRAINT `journastage_compte_rendu_ibfk_1` FOREIGN KEY (`id_etudiant`) REFERENCES `journastage_utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `journastage_enseigner`
--
ALTER TABLE `journastage_enseigner`
  ADD CONSTRAINT `journastage_enseigner_ibfk_1` FOREIGN KEY (`id_professeur`) REFERENCES `journastage_utilisateur` (`id_utilisateur`) ON DELETE CASCADE,
  ADD CONSTRAINT `journastage_enseigner_ibfk_2` FOREIGN KEY (`id_classe`) REFERENCES `journastage_classe` (`id_classe`) ON DELETE CASCADE;

--
-- Contraintes pour la table `journastage_utilisateur`
--
ALTER TABLE `journastage_utilisateur`
  ADD CONSTRAINT `journastage_utilisateur_ibfk_1` FOREIGN KEY (`id_classe`) REFERENCES `journastage_classe` (`id_classe`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
