-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 28 nov. 2025 à 12:02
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
-- Base de données : `foods`
--

-- --------------------------------------------------------

--
-- Structure de la table `country`
--

CREATE TABLE `country` (
  `COUNTRY_ID` varchar(10) NOT NULL,
  `COUNTRY_NAME` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `country`
--

INSERT INTO `country` (`COUNTRY_ID`, `COUNTRY_NAME`) VALUES
('1', 'Européen');

-- --------------------------------------------------------

--
-- Structure de la table `dish`
--

CREATE TABLE `dish` (
  `DISH_ID` varchar(50) NOT NULL,
  `DISH_NAME` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `dish`
--

INSERT INTO `dish` (`DISH_ID`, `DISH_NAME`) VALUES
('1', 'Dessert');

-- --------------------------------------------------------

--
-- Structure de la table `foods`
--

CREATE TABLE `foods` (
  `FOODS_ID` varchar(50) NOT NULL,
  `FOODS_NAME` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `foods`
--

INSERT INTO `foods` (`FOODS_ID`, `FOODS_NAME`) VALUES
('1', 'Abricot'),
('2', 'Farine'),
('3', 'Œuf'),
('4', 'Sucre'),
('5', 'Ananas'),
('6', 'Beurre'),
('7', 'Pate feuilletée'),
('8', 'Fraises');

-- --------------------------------------------------------

--
-- Structure de la table `get_food`
--

CREATE TABLE `get_food` (
  `FOODS_ID` varchar(50) NOT NULL,
  `RECIPE_ID` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `get_food`
--

INSERT INTO `get_food` (`FOODS_ID`, `RECIPE_ID`) VALUES
('1', '1'),
('2', '1'),
('3', '1'),
('4', '1'),
('4', '2'),
('4', '3'),
('5', '2'),
('5', '3'),
('6', '2'),
('7', '2'),
('8', '3');

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `ORDER_ID` varchar(50) NOT NULL,
  `ORDER_NAME` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `orders`
--

INSERT INTO `orders` (`ORDER_ID`, `ORDER_NAME`) VALUES
('1', 'Root'),
('2', 'User');

-- --------------------------------------------------------

--
-- Structure de la table `recipe`
--

CREATE TABLE `recipe` (
  `RECIPE_ID` varchar(50) NOT NULL,
  `REGIME_ID` varchar(50) NOT NULL,
  `COUNTRY_ID` varchar(10) NOT NULL,
  `DISH_ID` varchar(50) NOT NULL,
  `RECIPE_NAME` text DEFAULT NULL,
  `RECIPE_PRICE` decimal(10,2) DEFAULT NULL,
  `RECIPE_WEIGHT` decimal(8,2) DEFAULT NULL,
  `RECIPE_QUANTITY_OF_PRODUCT` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `recipe`
--

INSERT INTO `recipe` (`RECIPE_ID`, `REGIME_ID`, `COUNTRY_ID`, `DISH_ID`, `RECIPE_NAME`, `RECIPE_PRICE`, `RECIPE_WEIGHT`, `RECIPE_QUANTITY_OF_PRODUCT`) VALUES
('1', '0', '1', '1', 'Clafoutis aux abricots', 4.00, 120.00, 15),
('2', '1', '1', '1', 'Tatin ananas', 5.00, 100.00, 15),
('3', '0', '1', '1', 'Tartelette Ananas', 4.00, 80.00, 15);

-- --------------------------------------------------------

--
-- Structure de la table `regime`
--

CREATE TABLE `regime` (
  `REGIME_ID` varchar(50) NOT NULL,
  `REGIME_NAME` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `regime`
--

INSERT INTO `regime` (`REGIME_ID`, `REGIME_NAME`) VALUES
('0', 'Végétarien'),
('1', 'Noraml');

-- --------------------------------------------------------

--
-- Structure de la table `user_list`
--

CREATE TABLE `user_list` (
  `USER_LIST_ID` varchar(50) NOT NULL,
  `ORDER_ID` varchar(50) NOT NULL,
  `USER_LIST_NAME` text DEFAULT NULL,
  `USER_LIST_PASS` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user_list`
--

INSERT INTO `user_list` (`USER_LIST_ID`, `ORDER_ID`, `USER_LIST_NAME`, `USER_LIST_PASS`) VALUES
('1', '1', 'root', 'MTU2ODc0MzU4OTQ1MzY5OFQ3dVJ2NEVvaGxDRHlFVkVyalM0Umc9PQ=='),
('69296fe3f0bb8', '2', 'ok', 'MTU2ODc0MzU4OTQ1MzY5ODNRSUoyUWM3NWlrMmJNR0dNUkRFN1E9PQ==');

-- --------------------------------------------------------

--
-- Structure de la table `user_shopping_cart`
--

CREATE TABLE `user_shopping_cart` (
  `RECIPE_ID` varchar(50) NOT NULL,
  `USER_LIST_ID` varchar(50) NOT NULL,
  `USER_SHOPPING_CART_QUANTITE_PANIER` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user_shopping_cart`
--

INSERT INTO `user_shopping_cart` (`RECIPE_ID`, `USER_LIST_ID`, `USER_SHOPPING_CART_QUANTITE_PANIER`) VALUES
('1', '1', 2147483647),
('2', '1', 2147483647);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`COUNTRY_ID`);

--
-- Index pour la table `dish`
--
ALTER TABLE `dish`
  ADD PRIMARY KEY (`DISH_ID`);

--
-- Index pour la table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`FOODS_ID`);

--
-- Index pour la table `get_food`
--
ALTER TABLE `get_food`
  ADD PRIMARY KEY (`FOODS_ID`,`RECIPE_ID`),
  ADD KEY `FK_GET_FOOD` (`RECIPE_ID`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ORDER_ID`);

--
-- Index pour la table `recipe`
--
ALTER TABLE `recipe`
  ADD PRIMARY KEY (`RECIPE_ID`),
  ADD KEY `FK_GET_COUNTRY` (`COUNTRY_ID`),
  ADD KEY `FK_GET_ORIGINE` (`DISH_ID`),
  ADD KEY `FK_GET_REGIME` (`REGIME_ID`);

--
-- Index pour la table `regime`
--
ALTER TABLE `regime`
  ADD PRIMARY KEY (`REGIME_ID`);

--
-- Index pour la table `user_list`
--
ALTER TABLE `user_list`
  ADD PRIMARY KEY (`USER_LIST_ID`),
  ADD KEY `FK_GET_ORDER` (`ORDER_ID`);

--
-- Index pour la table `user_shopping_cart`
--
ALTER TABLE `user_shopping_cart`
  ADD PRIMARY KEY (`RECIPE_ID`,`USER_LIST_ID`),
  ADD KEY `FK_USER_SHOPPING_CART` (`USER_LIST_ID`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `get_food`
--
ALTER TABLE `get_food`
  ADD CONSTRAINT `FK_GET_FOOD` FOREIGN KEY (`RECIPE_ID`) REFERENCES `recipe` (`RECIPE_ID`),
  ADD CONSTRAINT `FK_GET_FOOD2` FOREIGN KEY (`FOODS_ID`) REFERENCES `foods` (`FOODS_ID`);

--
-- Contraintes pour la table `recipe`
--
ALTER TABLE `recipe`
  ADD CONSTRAINT `FK_GET_COUNTRY` FOREIGN KEY (`COUNTRY_ID`) REFERENCES `country` (`COUNTRY_ID`),
  ADD CONSTRAINT `FK_GET_ORIGINE` FOREIGN KEY (`DISH_ID`) REFERENCES `dish` (`DISH_ID`),
  ADD CONSTRAINT `FK_GET_REGIME` FOREIGN KEY (`REGIME_ID`) REFERENCES `regime` (`REGIME_ID`);

--
-- Contraintes pour la table `user_list`
--
ALTER TABLE `user_list`
  ADD CONSTRAINT `FK_GET_ORDER` FOREIGN KEY (`ORDER_ID`) REFERENCES `orders` (`ORDER_ID`);

--
-- Contraintes pour la table `user_shopping_cart`
--
ALTER TABLE `user_shopping_cart`
  ADD CONSTRAINT `FK_USER_SHOPPING_CART` FOREIGN KEY (`USER_LIST_ID`) REFERENCES `user_list` (`USER_LIST_ID`),
  ADD CONSTRAINT `FK_USER_SHOPPING_CART2` FOREIGN KEY (`RECIPE_ID`) REFERENCES `recipe` (`RECIPE_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
