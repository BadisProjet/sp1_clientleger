-- =============================================================================
-- TOTO ÉCOLE — Installation SQL complète (plug & play)
-- =============================================================================
-- Base : totoecole (identique à modele/modele.class.php)
-- Import :
--   mysql -u root -p < sql/install_complet.sql
--   ou phpMyAdmin > Importer > install_complet.sql
--
-- Comptes (mot de passe en clair) : voir FICHE_UTILISATEURS.md
--   responsable@totoecole.com / resp123
--   eleve@totoecole.com / eleve123
--   moniteur1@totoecole.com / moniteur123
--   a@gmail.com / admin123
-- =============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

DROP DATABASE IF EXISTS `totoecole`;
CREATE DATABASE `totoecole` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `totoecole`;

--

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `candidat`
--

DROP TABLE IF EXISTS `candidat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `candidat` (
  `idcandidat` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(32) DEFAULT NULL,
  `prenom` varchar(32) DEFAULT NULL,
  `age` int(3) NOT NULL,
  `email` varchar(32) DEFAULT NULL,
  `mdp` varchar(64) DEFAULT NULL,
  `type_user` enum('CANDIDAT') DEFAULT NULL,
  `numero_telephone` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`idcandidat`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `candidat`
--

LOCK TABLES `candidat` WRITE;
/*!40000 ALTER TABLE `candidat` DISABLE KEYS */;
INSERT INTO `candidat` VALUES (1,'Eleve','Test',25,'eleve@totoecole.com','d45e4f5649840270619aa6b2b2d23c8dfc7f5a7182c861ac1af6713ee90a8429','CANDIDAT','0123456783'),(3,'Mazout','Pierre',42,'pmazout@hotmail.fr','40bd001563085fc35165329ea1ff5c5ecbdbbeef','CANDIDAT','0607070707'),(4,'Gourmand','Bruno',40,'brugour@yahoo.fr','40bd001563085fc35165329ea1ff5c5ecbdbbeef','CANDIDAT','0605050505');
/*!40000 ALTER TABLE `candidat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `examen`
--

DROP TABLE IF EXISTS `examen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `examen` (
  `idexamen` int(11) NOT NULL AUTO_INCREMENT,
  `date_et_heure_examen` varchar(32) DEFAULT NULL,
  `vehicule` varchar(32) DEFAULT NULL,
  `type_de_permis` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`idexamen`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `examen`
--

LOCK TABLES `examen` WRITE;
/*!40000 ALTER TABLE `examen` DISABLE KEYS */;
INSERT INTO `examen` VALUES (2,'2026-04-13 18:00','EE-981-PA','B'),(3,'2026-06-26 13:00','EE-981-PA','B');
/*!40000 ALTER TABLE `examen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `formule`
--

DROP TABLE IF EXISTS `formule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `formule` (
  `num_formule` int(11) NOT NULL AUTO_INCREMENT,
  `description` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`num_formule`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `formule`
--

LOCK TABLES `formule` WRITE;
/*!40000 ALTER TABLE `formule` DISABLE KEYS */;
/*!40000 ALTER TABLE `formule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `km_effectuer`
--

DROP TABLE IF EXISTS `km_effectuer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `km_effectuer` (
  `idkm_effectuer` int(11) NOT NULL AUTO_INCREMENT,
  `idvehicule` int(3) NOT NULL,
  `idannee_mois` varchar(7) NOT NULL,
  `kilometrage` int(3) NOT NULL,
  PRIMARY KEY (`idkm_effectuer`),
  KEY `fk_vehicule` (`idvehicule`),
  KEY `fk_anneemois` (`idannee_mois`),
  CONSTRAINT `fk_anneemois` FOREIGN KEY (`idannee_mois`) REFERENCES `mois` (`idannee_mois`),
  CONSTRAINT `fk_vehicule` FOREIGN KEY (`idvehicule`) REFERENCES `vehicule` (`idvehicule`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `km_effectuer`
--

LOCK TABLES `km_effectuer` WRITE;
/*!40000 ALTER TABLE `km_effectuer` DISABLE KEYS */;
/*!40000 ALTER TABLE `km_effectuer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lecon`
--

DROP TABLE IF EXISTS `lecon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lecon` (
  `idlecon` int(3) NOT NULL AUTO_INCREMENT,
  `type_de_lecon` varchar(32) DEFAULT NULL,
  `description` varchar(32) DEFAULT NULL,
  `titre` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`idlecon`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lecon`
--

LOCK TABLES `lecon` WRITE;
/*!40000 ALTER TABLE `lecon` DISABLE KEYS */;
INSERT INTO `lecon` VALUES (3,'Conduite','','Heure de conduite'),(4,'Code','','Code en ligne'),(5,'Simulation','','Simulation AC'),(6,'Révision','','Examen Blanc');
/*!40000 ALTER TABLE `lecon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mois`
--

DROP TABLE IF EXISTS `mois`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mois` (
  `idannee_mois` varchar(7) NOT NULL,
  `mois` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`idannee_mois`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mois`
--

LOCK TABLES `mois` WRITE;
/*!40000 ALTER TABLE `mois` DISABLE KEYS */;
/*!40000 ALTER TABLE `mois` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `moniteur`
--

DROP TABLE IF EXISTS `moniteur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `moniteur` (
  `idmoniteur` int(3) NOT NULL AUTO_INCREMENT,
  `nom` varchar(32) DEFAULT NULL,
  `prenom` varchar(32) DEFAULT NULL,
  `email` varchar(32) DEFAULT NULL,
  `mdp` varchar(64) DEFAULT NULL,
  `type_user` enum('MONITEUR') DEFAULT NULL,
  `numero_telephone` varchar(32) DEFAULT NULL,
  `idresponsable` int(2) NOT NULL,
  PRIMARY KEY (`idmoniteur`),
  KEY `fk_responsable` (`idresponsable`),
  CONSTRAINT `fk_responsable` FOREIGN KEY (`idresponsable`) REFERENCES `responsable` (`idresponsable`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `moniteur`
--

LOCK TABLES `moniteur` WRITE;
/*!40000 ALTER TABLE `moniteur` DISABLE KEYS */;
INSERT INTO `moniteur` VALUES (1,'Martin','Paul','moniteur1@totoecole.com','e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2','MONITEUR','0123456780',1),(2,'Durand','Marie','moniteur2@totoecole.com','e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2','MONITEUR','0123456781',1),(3,'Leroy','Pierre','moniteur3@totoecole.com','e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2','MONITEUR','0123456782',1),(4,'Saint Pierre','Louis','nestpier@totoecole.com','40bd001563085fc35165329ea1ff5c5ecbdbbeef','MONITEUR','0101010101',1);
/*!40000 ALTER TABLE `moniteur` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `passage_examen`
--

DROP TABLE IF EXISTS `passage_examen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `passage_examen` (
  `idpassage_examen` int(11) NOT NULL AUTO_INCREMENT,
  `idexamen` int(11) NOT NULL,
  `idcandidat` int(1) NOT NULL,
  `idmoniteur` int(3) NOT NULL,
  `date_et_heure_examen` datetime NOT NULL,
  PRIMARY KEY (`idpassage_examen`),
  KEY `fkr_examen` (`idexamen`),
  KEY `fkt_candidat` (`idcandidat`),
  CONSTRAINT `fkr_examen` FOREIGN KEY (`idexamen`) REFERENCES `examen` (`idexamen`),
  CONSTRAINT `fkt_candidat` FOREIGN KEY (`idcandidat`) REFERENCES `candidat` (`idcandidat`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `passage_examen`
--

LOCK TABLES `passage_examen` WRITE;
/*!40000 ALTER TABLE `passage_examen` DISABLE KEYS */;
INSERT INTO `passage_examen` VALUES (1,2,1,1,'2026-04-13 18:00:00'),(2,3,3,2,'2026-06-26 13:00:00');
/*!40000 ALTER TABLE `passage_examen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plannings`
--

DROP TABLE IF EXISTS `plannings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `plannings` (
  `idplanning` int(11) NOT NULL AUTO_INCREMENT,
  `idlecon` int(3) NOT NULL,
  `idcandidat` int(3) NOT NULL,
  `dateheuredebut` datetime NOT NULL,
  `idmoniteur` int(3) NOT NULL,
  `dateheuref` datetime DEFAULT NULL,
  `etat` enum('annule','valide','en attente') DEFAULT NULL,
  PRIMARY KEY (`idplanning`),
  KEY `fk_lecon` (`idlecon`),
  KEY `fk_candidat` (`idcandidat`),
  KEY `fk_moniteur` (`idmoniteur`),
  CONSTRAINT `fk_candidat` FOREIGN KEY (`idcandidat`) REFERENCES `candidat` (`idcandidat`),
  CONSTRAINT `fk_lecon` FOREIGN KEY (`idlecon`) REFERENCES `lecon` (`idlecon`),
  CONSTRAINT `fk_moniteur` FOREIGN KEY (`idmoniteur`) REFERENCES `moniteur` (`idmoniteur`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plannings`
--

LOCK TABLES `plannings` WRITE;
/*!40000 ALTER TABLE `plannings` DISABLE KEYS */;
INSERT INTO `plannings` VALUES (2,3,3,'2026-06-23 16:50:00',2,'2026-06-23 18:50:00','valide'),(3,3,3,'2026-04-13 15:15:00',4,'2026-04-13 16:15:00','valide');
/*!40000 ALTER TABLE `plannings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `responsable`
--

DROP TABLE IF EXISTS `responsable`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `responsable` (
  `idresponsable` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(30) DEFAULT NULL,
  `prenom` varchar(30) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `mdp` varchar(64) DEFAULT NULL,
  `type_user` enum('responsable') DEFAULT NULL,
  `numero_telephone` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`idresponsable`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `responsable`
--

LOCK TABLES `responsable` WRITE;
/*!40000 ALTER TABLE `responsable` DISABLE KEYS */;
INSERT INTO `responsable` VALUES (1,'Dupont','Jean','responsable@totoecole.com','afd0e9a8d38c91001f886173713d4f245fb15dda2057e80bcae5779dbf0ae43e','responsable','0123456789');
/*!40000 ALTER TABLE `responsable` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `iduser` int(5) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `mdp` varchar(255) DEFAULT NULL,
  `role` enum('admin','user','responsable','MONITEUR','CANDIDAT') NOT NULL,
  PRIMARY KEY (`iduser`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Youcef','Gedeon','a@gmail.com','240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9','admin'),(2,'Allan','Nicolas','b@gmail.com','e606e38b0d8c19b24cf0ee3808183162ea7cd63ff7912dbb22b5e803286b4446','user'),(3,'Eleve','Test','eleve@totoecole.com','d45e4f5649840270619aa6b2b2d23c8dfc7f5a7182c861ac1af6713ee90a8429','CANDIDAT'),(4,'Jean','Dupont','responsable@totoecole.com','afd0e9a8d38c91001f886173713d4f245fb15dda2057e80bcae5779dbf0ae43e','responsable'),(5,'Paul','Martin','moniteur1@totoecole.com','e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2','MONITEUR'),(6,'Marie','Durand','moniteur2@totoecole.com','e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2','MONITEUR'),(7,'Pierre','Leroy','moniteur3@totoecole.com','e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2','MONITEUR');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicule`
--

DROP TABLE IF EXISTS `vehicule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vehicule` (
  `idvehicule` int(3) NOT NULL AUTO_INCREMENT,
  `marque` varchar(32) DEFAULT NULL,
  `modele` varchar(32) DEFAULT NULL,
  `immatriculation` varchar(32) DEFAULT NULL,
  PRIMARY KEY (`idvehicule`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicule`
--

LOCK TABLES `vehicule` WRITE;
/*!40000 ALTER TABLE `vehicule` DISABLE KEYS */;
INSERT INTO `vehicule` VALUES (1,'Renault','Clio 4','DE-393-AC'),(2,'Toyota','Yaris','EE-981-PA');
/*!40000 ALTER TABLE `vehicule` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


-- -----------------------------------------------------------------------------
-- Harmonisation mots de passe SHA-256 (comptes de démo)
-- -----------------------------------------------------------------------------
UPDATE `user` SET `mdp` = '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9' WHERE `iduser` = 1;
UPDATE `user` SET `mdp` = 'e606e38b0d8c19b24cf0ee3808183162ea7cd63ff7912dbb22b5e803286b4446' WHERE `iduser` = 2;
UPDATE `user` SET `mdp` = 'd45e4f5649840270619aa6b2b2d23c8dfc7f5a7182c861ac1af6713ee90a8429' WHERE `iduser` = 3;
UPDATE `user` SET `mdp` = 'afd0e9a8d38c91001f886173713d4f245fb15dda2057e80bcae5779dbf0ae43e' WHERE `iduser` = 4;
UPDATE `user` SET `mdp` = 'e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2' WHERE `iduser` IN (5, 6, 7);

UPDATE `candidat` SET `mdp` = 'd45e4f5649840270619aa6b2b2d23c8dfc7f5a7182c861ac1af6713ee90a8429' WHERE `email` = 'eleve@totoecole.com';
UPDATE `candidat` SET `mdp` = 'd45e4f5649840270619aa6b2b2d23c8dfc7f5a7182c861ac1af6713ee90a8429' WHERE `idcandidat` IN (3, 4);

UPDATE `responsable` SET `mdp` = 'afd0e9a8d38c91001f886173713d4f245fb15dda2057e80bcae5779dbf0ae43e' WHERE `idresponsable` = 1;

UPDATE `moniteur` SET `mdp` = 'e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2' WHERE `idmoniteur` IN (1, 2, 3, 4);

-- Comptes user pour candidats / moniteurs supplémentaires (connexion centralisée)
INSERT IGNORE INTO `user` (`iduser`, `nom`, `prenom`, `email`, `mdp`, `role`) VALUES
(8, 'Mazout', 'Pierre', 'pmazout@hotmail.fr', 'd45e4f5649840270619aa6b2b2d23c8dfc7f5a7182c861ac1af6713ee90a8429', 'CANDIDAT'),
(9, 'Gourmand', 'Bruno', 'brugour@yahoo.fr', 'd45e4f5649840270619aa6b2b2d23c8dfc7f5a7182c861ac1af6713ee90a8429', 'CANDIDAT'),
(10, 'Saint Pierre', 'Louis', 'nestpier@totoecole.com', 'e97e2f7e93954fdd329526546689adcb74159029ab3a1f7661341f8fb46cf8e2', 'MONITEUR');

-- Triggers : cours vs examen élève + disponibilité moniteur
-- Prérequis : sql/add_moniteur_passage_examen.sql
-- mysql -u root totoecole < sql/triggers_regles_metier.sql


DROP TRIGGER IF EXISTS tr_plannings_before_insert;
DROP TRIGGER IF EXISTS tr_plannings_before_update;
DROP TRIGGER IF EXISTS tr_passage_examen_before_insert;
DROP TRIGGER IF EXISTS tr_passage_examen_before_update;

DELIMITER $$

CREATE TRIGGER tr_plannings_before_insert
BEFORE INSERT ON plannings
FOR EACH ROW
BEGIN
    DECLARE v_fin_eff DATETIME;
    DECLARE v_conflict INT DEFAULT 0;

    IF NEW.etat IS NULL OR NEW.etat <> 'annule' THEN
        SET v_fin_eff = COALESCE(NEW.dateheuref, DATE_ADD(NEW.dateheuredebut, INTERVAL 1 HOUR));

        IF v_fin_eff <= NEW.dateheuredebut THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'La date de fin du cours doit être postérieure au début.';
        END IF;

        SELECT COUNT(*) INTO v_conflict
        FROM passage_examen pe
        INNER JOIN examen e ON e.idexamen = pe.idexamen
        WHERE pe.idcandidat = NEW.idcandidat
          AND (
            (NEW.dateheuredebut < DATE_ADD(COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)), INTERVAL 1 HOUR)
             AND v_fin_eff > COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)))
            OR (COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)) <= NOW()
                AND NEW.dateheuredebut >= COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)))
          );
        IF v_conflict > 0 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Cours refusé : examen de l\'élève sur ce créneau ou après examen passé.';
        END IF;

        SELECT COUNT(*) INTO v_conflict
        FROM plannings p
        WHERE p.idmoniteur = NEW.idmoniteur
          AND (p.etat IS NULL OR p.etat <> 'annule')
          AND NEW.dateheuredebut < COALESCE(p.dateheuref, DATE_ADD(p.dateheuredebut, INTERVAL 1 HOUR))
          AND v_fin_eff > p.dateheuredebut;
        IF v_conflict > 0 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Moniteur indisponible : cours déjà planifié sur ce créneau.';
        END IF;

        SELECT COUNT(*) INTO v_conflict
        FROM passage_examen pe
        INNER JOIN examen e ON e.idexamen = pe.idexamen
        WHERE pe.idmoniteur = NEW.idmoniteur
          AND NEW.dateheuredebut < DATE_ADD(COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)), INTERVAL 1 HOUR)
          AND v_fin_eff > COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME));
        IF v_conflict > 0 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Moniteur indisponible : examen déjà planifié sur ce créneau.';
        END IF;
    END IF;
END$$

CREATE TRIGGER tr_plannings_before_update
BEFORE UPDATE ON plannings
FOR EACH ROW
BEGIN
    DECLARE v_fin_eff DATETIME;
    DECLARE v_conflict INT DEFAULT 0;

    IF NEW.etat IS NULL OR NEW.etat <> 'annule' THEN
        SET v_fin_eff = COALESCE(NEW.dateheuref, DATE_ADD(NEW.dateheuredebut, INTERVAL 1 HOUR));

        IF v_fin_eff <= NEW.dateheuredebut THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'La date de fin du cours doit être postérieure au début.';
        END IF;

        SELECT COUNT(*) INTO v_conflict
        FROM passage_examen pe
        INNER JOIN examen e ON e.idexamen = pe.idexamen
        WHERE pe.idcandidat = NEW.idcandidat
          AND (
            (NEW.dateheuredebut < DATE_ADD(COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)), INTERVAL 1 HOUR)
             AND v_fin_eff > COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)))
            OR (COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)) <= NOW()
                AND NEW.dateheuredebut >= COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)))
          );
        IF v_conflict > 0 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Cours refusé : examen de l\'élève sur ce créneau ou après examen passé.';
        END IF;

        SELECT COUNT(*) INTO v_conflict
        FROM plannings p
        WHERE p.idmoniteur = NEW.idmoniteur
          AND (p.etat IS NULL OR p.etat <> 'annule')
          AND p.idplanning <> NEW.idplanning
          AND NEW.dateheuredebut < COALESCE(p.dateheuref, DATE_ADD(p.dateheuredebut, INTERVAL 1 HOUR))
          AND v_fin_eff > p.dateheuredebut;
        IF v_conflict > 0 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Moniteur indisponible : cours déjà planifié sur ce créneau.';
        END IF;

        SELECT COUNT(*) INTO v_conflict
        FROM passage_examen pe
        INNER JOIN examen e ON e.idexamen = pe.idexamen
        WHERE pe.idmoniteur = NEW.idmoniteur
          AND NEW.dateheuredebut < DATE_ADD(COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)), INTERVAL 1 HOUR)
          AND v_fin_eff > COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME));
        IF v_conflict > 0 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Moniteur indisponible : examen déjà planifié sur ce créneau.';
        END IF;
    END IF;
END$$

CREATE TRIGGER tr_passage_examen_before_insert
BEFORE INSERT ON passage_examen
FOR EACH ROW
BEGIN
    DECLARE v_fin_eff DATETIME;
    DECLARE v_conflict INT DEFAULT 0;

    SET v_fin_eff = DATE_ADD(NEW.date_et_heure_examen, INTERVAL 1 HOUR);

    SELECT COUNT(*) INTO v_conflict
    FROM plannings p
    WHERE p.idmoniteur = NEW.idmoniteur
      AND (p.etat IS NULL OR p.etat <> 'annule')
      AND NEW.date_et_heure_examen < COALESCE(p.dateheuref, DATE_ADD(p.dateheuredebut, INTERVAL 1 HOUR))
      AND v_fin_eff > p.dateheuredebut;
    IF v_conflict > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Moniteur indisponible : cours sur ce créneau.';
    END IF;

    SELECT COUNT(*) INTO v_conflict
    FROM passage_examen pe
    WHERE pe.idmoniteur = NEW.idmoniteur
      AND NEW.date_et_heure_examen < DATE_ADD(pe.date_et_heure_examen, INTERVAL 1 HOUR)
      AND v_fin_eff > pe.date_et_heure_examen;
    IF v_conflict > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Moniteur indisponible : autre examen sur ce créneau.';
    END IF;

    SELECT COUNT(*) INTO v_conflict
    FROM plannings p
    WHERE p.idcandidat = NEW.idcandidat
      AND (p.etat IS NULL OR p.etat <> 'annule')
      AND NEW.date_et_heure_examen < COALESCE(p.dateheuref, DATE_ADD(p.dateheuredebut, INTERVAL 1 HOUR))
      AND v_fin_eff > p.dateheuredebut;
    IF v_conflict > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Élève indisponible : cours sur ce créneau.';
    END IF;
END$$

CREATE TRIGGER tr_passage_examen_before_update
BEFORE UPDATE ON passage_examen
FOR EACH ROW
BEGIN
    DECLARE v_fin_eff DATETIME;
    DECLARE v_conflict INT DEFAULT 0;

    SET v_fin_eff = DATE_ADD(NEW.date_et_heure_examen, INTERVAL 1 HOUR);

    SELECT COUNT(*) INTO v_conflict
    FROM plannings p
    WHERE p.idmoniteur = NEW.idmoniteur
      AND (p.etat IS NULL OR p.etat <> 'annule')
      AND NEW.date_et_heure_examen < COALESCE(p.dateheuref, DATE_ADD(p.dateheuredebut, INTERVAL 1 HOUR))
      AND v_fin_eff > p.dateheuredebut;
    IF v_conflict > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Moniteur indisponible : cours sur ce créneau.';
    END IF;

    SELECT COUNT(*) INTO v_conflict
    FROM passage_examen pe
    WHERE pe.idmoniteur = NEW.idmoniteur
      AND pe.idpassage_examen <> NEW.idpassage_examen
      AND NEW.date_et_heure_examen < DATE_ADD(pe.date_et_heure_examen, INTERVAL 1 HOUR)
      AND v_fin_eff > pe.date_et_heure_examen;
    IF v_conflict > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Moniteur indisponible : autre examen sur ce créneau.';
    END IF;

    SELECT COUNT(*) INTO v_conflict
    FROM plannings p
    WHERE p.idcandidat = NEW.idcandidat
      AND (p.etat IS NULL OR p.etat <> 'annule')
      AND NEW.date_et_heure_examen < COALESCE(p.dateheuref, DATE_ADD(p.dateheuredebut, INTERVAL 1 HOUR))
      AND v_fin_eff > p.dateheuredebut;
    IF v_conflict > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Élève indisponible : cours sur ce créneau.';
    END IF;
END$$

DELIMITER ;

SET FOREIGN_KEY_CHECKS = 1;
-- Installation terminée.
