-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : dim. 10 mars 2024 à 16:06
-- Version du serveur : 8.0.33-cll-lve
-- Version de PHP : 8.1.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `sishs_rta`
--
CREATE DATABASE IF NOT EXISTS `sishs_rta` DEFAULT CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci;
USE `sishs_rta`;

-- --------------------------------------------------------

--
-- Structure de la table `tb_acces`
--

CREATE TABLE `tb_acces` (
  `ID_acces` int NOT NULL COMMENT 'Clé primaire',
  `nom_acces` varchar(25) NOT NULL COMMENT 'nom de personne qui a accès',
  `prenom_acces` varchar(25) NOT NULL COMMENT 'prenom de personne qui a accès',
  `utilisateur_acces` varchar(50) NOT NULL,
  `password_acces` varchar(50) NOT NULL COMMENT 'Mot de passe pour l''accès',
  `mail_acces` varchar(50) NOT NULL COMMENT 'adresse mail pour l''accès',
  `categorie_acces` enum('Responsable SIS','Bureau RTA','Administrateur','') NOT NULL COMMENT 'fonction de l''accès',
  `remarque_acces` varchar(100) DEFAULT NULL COMMENT 'champs remarque pour les accès',
  `FK_ID_org_acces` int NOT NULL COMMENT 'clé étrangère organisation'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_assigner`
--

CREATE TABLE `tb_assigner` (
  `FK_ID_sp_assigner` int NOT NULL COMMENT 'Clé étrangère sapeur concerné',
  `FK_ID_groupe_assigner` int NOT NULL COMMENT 'clé étrangère groupe'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_demande`
--

CREATE TABLE `tb_demande` (
  `ID_dem` int NOT NULL COMMENT 'Clé primaire',
  `date_dem` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'date de la demande',
  `date_activation_dem` date DEFAULT NULL COMMENT 'date d''activation de la demande de modifications',
  `date_envoi_dem` datetime DEFAULT NULL,
  `date_traitement_dem` datetime DEFAULT NULL,
  `date_liquidation_dem` datetime DEFAULT NULL COMMENT 'Date de liquidation de la demande',
  `statut_dem` enum('1','2','3','4') NOT NULL COMMENT 'Etat de la demande',
  `remarque_dem` varchar(500) DEFAULT NULL,
  `FK_ID_genre_dem` int NOT NULL COMMENT 'Clé étrangère genre_demande',
  `FK_ID_org_dem` int NOT NULL COMMENT 'Clé étrangère organisation',
  `FK_ID_loc_dem` int NOT NULL COMMENT 'Clé étrangère localité'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='Table pour les demandes des organisations';

-- --------------------------------------------------------

--
-- Structure de la table `tb_district`
--

CREATE TABLE `tb_district` (
  `ID_district` int NOT NULL COMMENT 'Clé primaire',
  `nom_district` varchar(25) NOT NULL COMMENT 'nom du district'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_fichier`
--

CREATE TABLE `tb_fichier` (
  `ID_fichier` int NOT NULL,
  `date_fichier` datetime NOT NULL,
  `url_fichier` varchar(250) NOT NULL,
  `type_fichier` varchar(50) DEFAULT NULL,
  `FK_ID_org_fichier` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_fonction`
--

CREATE TABLE `tb_fonction` (
  `ID_fonction` int NOT NULL COMMENT 'Clé primaire',
  `nom_fonction` varchar(25) DEFAULT NULL COMMENT 'nom de la fonction'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_genre_demande`
--

CREATE TABLE `tb_genre_demande` (
  `ID_genre` int NOT NULL COMMENT 'Clé primaire',
  `nom_genre` varchar(50) NOT NULL COMMENT 'Genre de la demande'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='Table pour qualifier le genre de demandes';

-- --------------------------------------------------------

--
-- Structure de la table `tb_groupe`
--

CREATE TABLE `tb_groupe` (
  `ID_groupe` int NOT NULL COMMENT 'Clé primaire',
  `nom_groupe` varchar(40) NOT NULL COMMENT 'nom du groupe',
  `etat_groupe` enum('Actif','Proposition','','') NOT NULL COMMENT 'état du groupe'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_localite`
--

CREATE TABLE `tb_localite` (
  `ID_loc` int NOT NULL COMMENT 'Clé primaire',
  `npa_loc` varchar(5) DEFAULT NULL COMMENT 'NPA localité',
  `nom_loc` varchar(25) DEFAULT NULL COMMENT 'nom de la localité',
  `FK_ID_district_loc` int NOT NULL COMMENT 'clé étrangère district',
  `FK_ID_org_loc` int NOT NULL COMMENT 'clé étrangère organisation'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_moyen_alarme`
--

CREATE TABLE `tb_moyen_alarme` (
  `ID_moyen` int NOT NULL COMMENT 'Clé primaire',
  `type_moyen` enum('Mobile','Privé','Prof.','Aucun') DEFAULT NULL COMMENT 'type de moyen d''alarme',
  `numero_moyen` varchar(50) DEFAULT NULL COMMENT 'numéro du moyen d''alarme',
  `FK_ID_sap_moyen` int NOT NULL COMMENT 'clé étrangère sapeur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_organisation`
--

CREATE TABLE `tb_organisation` (
  `ID_org` int NOT NULL COMMENT 'Clé primaire',
  `nom_org` varchar(50) NOT NULL COMMENT 'nom de l''organisation',
  `type_org` enum('SIS','SIS Entreprise','Centre de renfort','Autre') NOT NULL COMMENT 'Type d''organisation'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='Table des organisations';

-- --------------------------------------------------------

--
-- Structure de la table `tb_posseder`
--

CREATE TABLE `tb_posseder` (
  `FK_ID_groupe_posseder` int NOT NULL COMMENT 'Clé étrangère groupe',
  `FK_ID_org_posseder` int NOT NULL COMMENT 'clé étrangère organisation'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Structure de la table `tb_sapeur_concerne`
--

CREATE TABLE `tb_sapeur_concerne` (
  `ID_sap` int NOT NULL COMMENT 'Clé primaire',
  `nom_sap` varchar(25) NOT NULL COMMENT 'Nom du sapeur',
  `prenom_sap` varchar(25) NOT NULL COMMENT 'Prénom du sapeur',
  `datenaissance_sap` date DEFAULT NULL COMMENT 'Date de naissance du sapeur',
  `motif_dem_sap` enum('A','M','S','') NOT NULL COMMENT 'Motif de la demande : Ajouter, Modifier, Supprimer',
  `adresse_sap` varchar(50) DEFAULT NULL,
  `FK_ID_dem_sap` int NOT NULL COMMENT 'clé étrangère demande',
  `FK_ID_loc_sap` int DEFAULT NULL COMMENT 'clé étrangère localité',
  `FK_ID_fonction_sap` int DEFAULT NULL COMMENT 'clé étrangère fonction'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `tb_acces`
--
ALTER TABLE `tb_acces`
  ADD PRIMARY KEY (`ID_acces`),
  ADD UNIQUE KEY `password_acces` (`password_acces`),
  ADD KEY `nom_acces` (`nom_acces`),
  ADD KEY `fonction_acces` (`categorie_acces`),
  ADD KEY `FK_ID_org_acces` (`FK_ID_org_acces`);

--
-- Index pour la table `tb_assigner`
--
ALTER TABLE `tb_assigner`
  ADD KEY `FK_ID_sp_assigner` (`FK_ID_sp_assigner`),
  ADD KEY `FK_ID_groupe_assigner` (`FK_ID_groupe_assigner`);

--
-- Index pour la table `tb_demande`
--
ALTER TABLE `tb_demande`
  ADD PRIMARY KEY (`ID_dem`),
  ADD KEY `date_activation_dem` (`date_activation_dem`),
  ADD KEY `date_liquidation_dem` (`date_liquidation_dem`),
  ADD KEY `statut_dem` (`statut_dem`),
  ADD KEY `FK_ID_genre_dem` (`FK_ID_genre_dem`),
  ADD KEY `FK_ID_org_dem` (`FK_ID_org_dem`),
  ADD KEY `date_envoi_dem` (`date_envoi_dem`),
  ADD KEY `date_traitement_dem` (`date_traitement_dem`),
  ADD KEY `date_dem` (`date_dem`);

--
-- Index pour la table `tb_district`
--
ALTER TABLE `tb_district`
  ADD PRIMARY KEY (`ID_district`),
  ADD UNIQUE KEY `nom_district` (`nom_district`);

--
-- Index pour la table `tb_fichier`
--
ALTER TABLE `tb_fichier`
  ADD PRIMARY KEY (`ID_fichier`),
  ADD UNIQUE KEY `url_fichier` (`url_fichier`),
  ADD KEY `FK_ID_org_fichier` (`FK_ID_org_fichier`),
  ADD KEY `date_fichier` (`date_fichier`),
  ADD KEY `type_fichier` (`type_fichier`);

--
-- Index pour la table `tb_fonction`
--
ALTER TABLE `tb_fonction`
  ADD PRIMARY KEY (`ID_fonction`),
  ADD UNIQUE KEY `nom_fonction` (`nom_fonction`);

--
-- Index pour la table `tb_genre_demande`
--
ALTER TABLE `tb_genre_demande`
  ADD PRIMARY KEY (`ID_genre`),
  ADD UNIQUE KEY `nom_genre` (`nom_genre`);

--
-- Index pour la table `tb_groupe`
--
ALTER TABLE `tb_groupe`
  ADD PRIMARY KEY (`ID_groupe`),
  ADD UNIQUE KEY `nom_groupe` (`nom_groupe`),
  ADD KEY `etat_groupe` (`etat_groupe`);

--
-- Index pour la table `tb_localite`
--
ALTER TABLE `tb_localite`
  ADD PRIMARY KEY (`ID_loc`),
  ADD UNIQUE KEY `nom_loc` (`nom_loc`),
  ADD KEY `npa_loc` (`npa_loc`),
  ADD KEY `FK_ID_district_loc` (`FK_ID_district_loc`),
  ADD KEY `FK_ID_org_loc` (`FK_ID_org_loc`);

--
-- Index pour la table `tb_moyen_alarme`
--
ALTER TABLE `tb_moyen_alarme`
  ADD PRIMARY KEY (`ID_moyen`),
  ADD KEY `type_moyen` (`type_moyen`),
  ADD KEY `numero_moyen` (`numero_moyen`),
  ADD KEY `FK_ID_sap_moyen` (`FK_ID_sap_moyen`);

--
-- Index pour la table `tb_organisation`
--
ALTER TABLE `tb_organisation`
  ADD PRIMARY KEY (`ID_org`),
  ADD UNIQUE KEY `nom_org` (`nom_org`),
  ADD KEY `type_org` (`type_org`);

--
-- Index pour la table `tb_posseder`
--
ALTER TABLE `tb_posseder`
  ADD KEY `FK_ID_groupe_posseder` (`FK_ID_groupe_posseder`),
  ADD KEY `FK_ID_org_posseder` (`FK_ID_org_posseder`);

--
-- Index pour la table `tb_sapeur_concerne`
--
ALTER TABLE `tb_sapeur_concerne`
  ADD PRIMARY KEY (`ID_sap`),
  ADD KEY `nom_sap` (`nom_sap`),
  ADD KEY `motif_dem_sap` (`motif_dem_sap`),
  ADD KEY `FK_ID_dem_sap` (`FK_ID_dem_sap`),
  ADD KEY `FK_ID_loc_sap` (`FK_ID_loc_sap`),
  ADD KEY `FK_ID_fonction_sap` (`FK_ID_fonction_sap`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `tb_acces`
--
ALTER TABLE `tb_acces`
  MODIFY `ID_acces` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_demande`
--
ALTER TABLE `tb_demande`
  MODIFY `ID_dem` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_district`
--
ALTER TABLE `tb_district`
  MODIFY `ID_district` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_fichier`
--
ALTER TABLE `tb_fichier`
  MODIFY `ID_fichier` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `tb_fonction`
--
ALTER TABLE `tb_fonction`
  MODIFY `ID_fonction` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_genre_demande`
--
ALTER TABLE `tb_genre_demande`
  MODIFY `ID_genre` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_groupe`
--
ALTER TABLE `tb_groupe`
  MODIFY `ID_groupe` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_localite`
--
ALTER TABLE `tb_localite`
  MODIFY `ID_loc` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_moyen_alarme`
--
ALTER TABLE `tb_moyen_alarme`
  MODIFY `ID_moyen` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_organisation`
--
ALTER TABLE `tb_organisation`
  MODIFY `ID_org` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- AUTO_INCREMENT pour la table `tb_sapeur_concerne`
--
ALTER TABLE `tb_sapeur_concerne`
  MODIFY `ID_sap` int NOT NULL AUTO_INCREMENT COMMENT 'Clé primaire';

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `tb_acces`
--
ALTER TABLE `tb_acces`
  ADD CONSTRAINT `tb_acces_ibfk_1` FOREIGN KEY (`FK_ID_org_acces`) REFERENCES `tb_organisation` (`ID_org`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tb_assigner`
--
ALTER TABLE `tb_assigner`
  ADD CONSTRAINT `tb_assigner_ibfk_1` FOREIGN KEY (`FK_ID_sp_assigner`) REFERENCES `tb_sapeur_concerne` (`ID_sap`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_assigner_ibfk_2` FOREIGN KEY (`FK_ID_groupe_assigner`) REFERENCES `tb_groupe` (`ID_groupe`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tb_demande`
--
ALTER TABLE `tb_demande`
  ADD CONSTRAINT `tb_demande_ibfk_1` FOREIGN KEY (`FK_ID_genre_dem`) REFERENCES `tb_genre_demande` (`ID_genre`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_demande_ibfk_2` FOREIGN KEY (`FK_ID_org_dem`) REFERENCES `tb_organisation` (`ID_org`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tb_fichier`
--
ALTER TABLE `tb_fichier`
  ADD CONSTRAINT `tb_fichier_ibfk1` FOREIGN KEY (`FK_ID_org_fichier`) REFERENCES `tb_organisation` (`ID_org`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tb_localite`
--
ALTER TABLE `tb_localite`
  ADD CONSTRAINT `tb_localite_ibfk_1` FOREIGN KEY (`FK_ID_district_loc`) REFERENCES `tb_district` (`ID_district`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_localite_ibfk_2` FOREIGN KEY (`FK_ID_org_loc`) REFERENCES `tb_organisation` (`ID_org`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tb_moyen_alarme`
--
ALTER TABLE `tb_moyen_alarme`
  ADD CONSTRAINT `tb_moyen_alarme_ibfk_1` FOREIGN KEY (`FK_ID_sap_moyen`) REFERENCES `tb_sapeur_concerne` (`ID_sap`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tb_posseder`
--
ALTER TABLE `tb_posseder`
  ADD CONSTRAINT `tb_posseder_ibfk_1` FOREIGN KEY (`FK_ID_groupe_posseder`) REFERENCES `tb_groupe` (`ID_groupe`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_posseder_ibfk_2` FOREIGN KEY (`FK_ID_org_posseder`) REFERENCES `tb_organisation` (`ID_org`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `tb_sapeur_concerne`
--
ALTER TABLE `tb_sapeur_concerne`
  ADD CONSTRAINT `tb_sapeur_concerne_ibfk_1` FOREIGN KEY (`FK_ID_dem_sap`) REFERENCES `tb_demande` (`ID_dem`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
