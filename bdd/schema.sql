-- Avionix | MySQL 8 | Importer dans une base de test vide.
SET NAMES utf8mb4;

CREATE TABLE `aeroport` (
  `OACI` INT NOT NULL,              -- OACI = Organisation de l’aviation civile internationale.
  `IATA` VARCHAR(10) DEFAULT NULL,  -- IATA = Association du transport aérien international.
  `nom` VARCHAR(50) DEFAULT NULL,
  `latitude` DECIMAL(10,7) DEFAULT NULL,
  `longitude` DECIMAL(10,7) DEFAULT NULL
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

ALTER TABLE `aeroport`
  ADD PRIMARY KEY (`OACI`);

ALTER TABLE `aeroport`
  MODIFY `OACI` INT NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 7;

CREATE TABLE `modele` (
  `id_modele` INT NOT NULL,
  `libmodele` VARCHAR(50) DEFAULT NULL,
  `nbsiege` INT DEFAULT NULL
) DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

ALTER TABLE `modele`
  ADD PRIMARY KEY (`id_modele`);

ALTER TABLE `modele`
  MODIFY `id_modele` INT NOT NULL AUTO_INCREMENT;

CREATE TABLE `role` (
  `id_role` INT NOT NULL,
  `librole` VARCHAR(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`);

ALTER TABLE `role`
  MODIFY `id_role` INT NOT NULL AUTO_INCREMENT;

CREATE TABLE `langue` (
  `id_langue` INT NOT NULL,
  `liblangue` VARCHAR(50) COLLATE utf8mb4_general_ci DEFAULT NULL
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `langue`
  ADD PRIMARY KEY (`id_langue`);

ALTER TABLE `langue`
  MODIFY `id_langue` INT NOT NULL AUTO_INCREMENT;

CREATE TABLE `avion` (
  `id_avion` INT NOT NULL,
  `numeroserie` VARCHAR(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `codeinterne` VARCHAR(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_modele` INT NOT NULL
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `avion`
  ADD PRIMARY KEY (`id_avion`),
  ADD KEY `Id_modele` (`id_modele`);

ALTER TABLE `avion`
  MODIFY `id_avion` INT NOT NULL AUTO_INCREMENT;

ALTER TABLE `avion`
  ADD CONSTRAINT `avion_ibfk_1` FOREIGN KEY (`id_modele`) REFERENCES `modele` (`id_modele`);

CREATE TABLE `mouvement` (
  `id_mouvement` INT NOT NULL,
  `numerovol` INT DEFAULT NULL,
  `distance` DECIMAL(10,2) DEFAULT NULL,
  `nbpassagers` INT DEFAULT NULL,
  `dateHeuredepart` DATETIME DEFAULT NULL,
  `dateheurearrivee` DATETIME DEFAULT NULL,
  `dureevol` TIME DEFAULT NULL,
  `id_avion` INT NOT NULL,
  `oaci_arrivee` INT NOT NULL,
  `oaci_depart` INT NOT NULL
)  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `mouvement`
  ADD PRIMARY KEY (`id_mouvement`),
  ADD KEY `Id_Avion` (`id_avion`),
  ADD KEY `oaci_arrivee` (`oaci_arrivee`),
  ADD KEY `oaci_depart` (`oaci_depart`);

ALTER TABLE `mouvement`
  MODIFY `id_mouvement` INT NOT NULL AUTO_INCREMENT;

ALTER TABLE `mouvement`
  ADD CONSTRAINT `mouvement_ibfk_1` FOREIGN KEY (`id_avion`) REFERENCES `avion` (`id_avion`),
  ADD CONSTRAINT `mouvement_ibfk_2` FOREIGN KEY (`oaci_arrivee`) REFERENCES `aeroport` (`oaci`),
  ADD CONSTRAINT `mouvement_ibfk_3` FOREIGN KEY (`oaci_depart`) REFERENCES `aeroport` (`oaci`);

CREATE TABLE `retard` (
  `id_retard` INT NOT NULL,
  `raison` VARCHAR(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `duree` INT DEFAULT NULL,
  `id_mouvement` INT NOT NULL
)  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `retard`
  ADD PRIMARY KEY (`id_retard`),
  ADD KEY `Id_Mouvement` (`id_mouvement`);

ALTER TABLE `retard`
  MODIFY `id_retard` INT NOT NULL AUTO_INCREMENT;

ALTER TABLE `retard`
  ADD CONSTRAINT `retard_ibfk_1` FOREIGN KEY (`id_mouvement`) REFERENCES `mouvement` (`id_mouvement`);

CREATE TABLE `personnel` (
  `id_personnel` INT NOT NULL,
  `prenom` VARCHAR(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nom` VARCHAR(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `portable` VARCHAR(10) DEFAULT NULL
)  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `personnel`
  ADD PRIMARY KEY (`id_personnel`);

ALTER TABLE `personnel`
  MODIFY `id_personnel` INT NOT NULL AUTO_INCREMENT;

CREATE TABLE `technique` (
  `id_personnel` INT NOT NULL,
  `nbheurevol` INT DEFAULT NULL
)  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `technique`
  ADD PRIMARY KEY (`id_personnel`);

ALTER TABLE `technique`
  ADD CONSTRAINT `technique_ibfk_1` FOREIGN KEY (`id_personnel`) REFERENCES `personnel` (`id_personnel`);

CREATE TABLE `commercial` (
  `id_personnel` INT NOT NULL
)  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `commercial`
  ADD PRIMARY KEY (`id_personnel`);

ALTER TABLE `commercial`
  ADD CONSTRAINT `commercial_ibfk_1` FOREIGN KEY (`id_personnel`) REFERENCES `personnel` (`id_personnel`);

CREATE TABLE `parle` (
  `id_personnel` INT NOT NULL,
  `id_langue` INT NOT NULL
)  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `parle`
  ADD PRIMARY KEY (`id_personnel`,`id_langue`),
  ADD KEY `Id_Langue` (`id_langue`);

ALTER TABLE `parle`
  ADD CONSTRAINT `parle_ibfk_1` FOREIGN KEY (`id_personnel`) REFERENCES `commercial` (`id_personnel`),
  ADD CONSTRAINT `parle_ibfk_2` FOREIGN KEY (`id_langue`) REFERENCES `langue` (`id_langue`);

CREATE TABLE `exige` (
  `id_modele` INT NOT NULL,
  `id_role` INT NOT NULL,
  `nombremaximum` INT DEFAULT NULL
)  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `exige`
  ADD PRIMARY KEY (`id_modele`,`id_role`),
  ADD KEY `Id_Role` (`id_role`);

ALTER TABLE `exige`
  ADD CONSTRAINT `exige_ibfk_1` FOREIGN KEY (`id_modele`) REFERENCES `modele` (`id_modele`),
  ADD CONSTRAINT `exige_ibfk_2` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`);

CREATE TABLE `equipage` (
  `id_mouvement` INT NOT NULL,
  `id_personnel` INT NOT NULL,
  `id_role` INT NOT NULL,
  `present` TINYINT(1) DEFAULT NULL
)  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `equipage`
  ADD PRIMARY KEY (`id_mouvement`,`id_personnel`,`id_role`),
  ADD KEY `Id_Personnel` (`id_personnel`),
  ADD KEY `Id_Role` (`id_role`);

ALTER TABLE `equipage`
  ADD CONSTRAINT `equipage_ibfk_1` FOREIGN KEY (`id_mouvement`) REFERENCES `mouvement` (`id_mouvement`),
  ADD CONSTRAINT `equipage_ibfk_2` FOREIGN KEY (`id_personnel`) REFERENCES `personnel` (`id_personnel`),
  ADD CONSTRAINT `equipage_ibfk_3` FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`);

CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id_utilisateur` INT NOT NULL AUTO_INCREMENT,
  `nom`            VARCHAR(100) NOT NULL,
  `prenom`         VARCHAR(100) NOT NULL,
  `email`          VARCHAR(255) NOT NULL,
  `mot_de_passe`   VARCHAR(255) NOT NULL,
  `profil`         ENUM('admin', 'gestionnaire', 'consultation') NOT NULL DEFAULT 'gestionnaire',
  `date_creation`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `uq_utilisateur_email` (`email`)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;