SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `ID_Admin` int NOT NULL AUTO_INCREMENT,
  `Identifiant` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Mot_de_Passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nom_Admin` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`ID_Admin`),
  UNIQUE KEY `Identifiant` (`Identifiant`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `etudiant`;
CREATE TABLE IF NOT EXISTS `etudiant` (
  `Matricule` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Prenom` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Sexe` enum('M','F') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Filiere` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'IGL',
  `Niveau` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Date_Inscription` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Matricule`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `matiere`;
CREATE TABLE IF NOT EXISTS `matiere` (
  `Code_UE` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Intitule_UE` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Credits` int DEFAULT '0',
  `Semestre` int DEFAULT NULL,
  PRIMARY KEY (`Code_UE`)
) ;


DROP TABLE IF EXISTS `note`;
CREATE TABLE IF NOT EXISTS `note` (
  `ID_Note` int NOT NULL AUTO_INCREMENT,
  `Matricule_Etudiant` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Code_UE` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Note_Valeur` decimal(4,2) NOT NULL DEFAULT '0.00',
  `Type_Eval` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Examen',
  `Date_Saisie` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID_Note`),
  KEY `FK_Etudiant` (`Matricule_Etudiant`),
  KEY `FK_Matiere` (`Code_UE`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


ALTER TABLE `note`
  ADD CONSTRAINT `FK_Etudiant` FOREIGN KEY (`Matricule_Etudiant`) REFERENCES `etudiant` (`Matricule`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_Matiere` FOREIGN KEY (`Code_UE`) REFERENCES `matiere` (`Code_UE`) ON DELETE CASCADE;
COMMIT;
