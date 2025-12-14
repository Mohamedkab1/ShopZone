CREATE DATABASE IF NOT EXISTS catalogue_produits CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE catalogue_produits;

-- Table UTILISATEUR
CREATE TABLE utilisateur (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('admin', 'user') DEFAULT 'user'
);

-- Table CATEGORIE
CREATE TABLE categorie (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL
);

-- Table PRODUIT
CREATE TABLE produit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(150) NOT NULL,
  description TEXT,
  prix DECIMAL(10,2) NOT NULL,
  image VARCHAR(255),
  id_categorie INT,
  FOREIGN KEY (id_categorie) REFERENCES categorie(id) ON DELETE SET NULL
);

-- Insertion de catégories exemple
INSERT INTO categorie (nom) VALUES
('Informatique'),
('Électroménager'),
('Vêtements');

-- Insertion de produits exemple
INSERT INTO produit (nom, description, prix, image, id_categorie) VALUES
('Ordinateur Portable', 'Un PC portable puissant pour le travail.', 799.99, 'pc.jpg', 1),
('Réfrigérateur', 'Grand réfrigérateur avec congélateur intégré.', 499.99, 'fridge.jpg', 2),
('T-shirt', 'T-shirt 100% coton, disponible en plusieurs tailles.', 19.99, 'tshirt.jpg', 3);

-- Insertion des users
INSERT INTO utilisateur (nom, email, mot_de_passe, role) VALUES
('Alice Martin', 'alice@example.com', 'motdepasse1', 'user'),
('Bob Dupont', 'bob@example.com', 'motdepasse2', 'admin'),
('Claire Lefevre', 'claire@example.com', 'motdepasse3', 'user'),
('David Morel', 'david@example.com', 'motdepasse4', 'user');
INSERT INTO categorie (nom) VALUES
('Accessoires'),
('Jardin'),
('Jeux vidéo'),
('Beauté'),
('Sport');
INSERT INTO produit (nom, description, prix, image, id_categorie) VALUES
('Casque Bluetooth', 'Casque sans fil avec réduction de bruit.', 59.99, 'casque.jpg', 1),
('Tondeuse à gazon', 'Tondeuse électrique pour jardin.', 149.99, 'tondeuse.jpg', 5),
('Crème Hydratante', 'Crème pour visage peau sensible.', 24.99, 'creme.jpg', 6),
('Ballon de foot', 'Ballon résistant pour les matchs.', 29.99, 'ballon.jpg', 7),
('Manette PS5', 'Manette sans fil pour PlayStation 5.', 69.99, 'manette.jpg', 4),
('Chaise Gaming', 'Chaise ergonomique pour gamers.', 189.99, 'chaise.jpg', 1);