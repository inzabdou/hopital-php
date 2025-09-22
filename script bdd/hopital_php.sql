SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

DROP TABLE IF EXISTS `fichiers`;
CREATE TABLE IF NOT EXISTS `fichiers` (
  `ID_FICHIER` int NOT NULL,
  `ID_PATIENT` int NOT NULL,
  `LB_NOM` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `DT_CHARGEMENT` varchar(250) NOT NULL,
  `DT_CREATION` varchar(250) NOT NULL,
  `LB_TYPE` enum('Media','Prescription') NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `fichiers` (`ID_FICHIER`, `ID_PATIENT`, `LB_NOM`, `DT_CHARGEMENT`, `DT_CREATION`, `LB_TYPE`) VALUES
(1, 8, 'Virginie-Efira-se-confie-pour-la-premiere-fois-sur-la-naissance-de-son-second-enfant.jpg', '19/12/2023 18:16:30', '19/12/2023 05:16:30', 'Media'),
(1, 7, '3a81336b31346ae81336b313492913v.jpg', '19/12/2023 18:16:26', '19/12/2023 05:16:26', 'Media'),
(1, 5, 'marion-cotillard.jpeg', '19/12/2023 18:16:11', '19/12/2023 05:16:11', 'Media'),
(1, 6, 'vincent-cassel.jpeg', '19/12/2023 18:16:19', '19/12/2023 05:16:19', 'Media'),
(1, 4, '448666.jpg', '19/12/2023 18:15:45', '19/12/2023 05:15:45', 'Media'),
(1, 1, 'ddd.jpg', '19/12/2023 18:13:29', '19/12/2023 05:13:29', 'Media'),
(1, 3, 'kk.jpg', '19/12/2023 18:14:20', '19/12/2023 05:14:20', 'Media'),
(1, 2, 'DEPARDIEU2.jpg', '19/12/2023 18:13:35', '19/12/2023 05:13:35', 'Media');


DROP TABLE IF EXISTS `motifs`;
CREATE TABLE IF NOT EXISTS `motifs` (
  `Code` int NOT NULL,
  `Libellé` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `motifs` (`Code`, `Libellé`) VALUES
(1, 'Consultation'),
(2, 'Urgence'),
(3, 'Prescription');


DROP TABLE IF EXISTS `patients`;
CREATE TABLE IF NOT EXISTS `patients` (
  `Code` varchar(20) NOT NULL,
  `Nom` varchar(250) NOT NULL,
  `Prénom` varchar(250) NOT NULL,
  `Sexe` varchar(1) NOT NULL,
  `Date_Naiss` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Numéro_SécSoc` bigint NOT NULL,
  `Code_Pays` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Date_1_entrée` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Code_Motif` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


INSERT INTO `patients` (`Code`, `Nom`, `Prénom`, `Sexe`, `Date_Naiss`, `Numéro_SécSoc`, `Code_Pays`, `Date_1_entrée`, `Code_Motif`) VALUES
('1', 'SY', 'Omar', 'M', '20/01/1978', 178017830240455, 'FR', '01/02/2023', 1),
('2', 'DEPARDIEU', 'Gérard', 'M', '27/12/1948', 148127504406759, 'FR', '05/04/2023', 2),
('3', 'DUJARDIN', 'Jean', 'M', '19/06/1972', 172065903800855, 'FR', '12/06/2023', 3),
('4', 'RENO', 'Jean', 'M', '30/07/1948', 0, 'MA', '18/08/2023', 1),
('5', 'COTILLARD', 'Marion', 'F', '30/09/1975', 275097503200542, 'FR', '26/09/2023', 1),
('6', 'CASSEL', 'Vincent', 'M', '23/11/1966', 166117500600711, 'FR', '01/01/2023', 3),
('7', 'GREEN', 'Eva', 'F', '17/06/1980', 280067500400733, 'FR', '15/11/2023', 2),
('8', 'EFIRA', 'Virginie', 'F', '05/05/1977', 0, 'BE', '30/10/2023', 2);

DROP TABLE IF EXISTS `pays`;
CREATE TABLE IF NOT EXISTS `pays` (
  `Code` varchar(20) NOT NULL,
  `Libellé` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `pays` (`Code`, `Libellé`) VALUES
('FR', 'France'),
('BE', 'Belgique'),
('MA', 'Maroc'),
('TN', 'Tunisie'),
('DZ', 'Algérie');

DROP TABLE IF EXISTS `sexe`;
CREATE TABLE IF NOT EXISTS `sexe` (
  `Code` varchar(20) NOT NULL,
  `Libellé` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `sexe` (`Code`, `Libellé`) VALUES
('F', 'Féminin'),
('M', 'Masculin'),
('N', 'Neutre');
COMMIT;
