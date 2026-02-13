CREATE DATABASE IF NOT EXISTS exchange;
USE exchange;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des objets
CREATE TABLE IF NOT EXISTS objects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    estimated_price DECIMAL(10, 2),
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Table des photos d'objets
CREATE TABLE IF NOT EXISTS object_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    object_id INT NOT NULL,
    photo_path VARCHAR(500) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (object_id) REFERENCES objects(id) ON DELETE CASCADE
);

-- Table des propositions d'échange
CREATE TABLE IF NOT EXISTS exchange_proposals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    object_owner_id INT NOT NULL,
    object_id INT NOT NULL,
    proposer_id INT NOT NULL,
    proposed_object_id INT NOT NULL,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (object_owner_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (object_id) REFERENCES objects(id) ON DELETE CASCADE,
    FOREIGN KEY (proposer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (proposed_object_id) REFERENCES objects(id) ON DELETE CASCADE
);

-- Table d'historique des échanges
CREATE TABLE IF NOT EXISTS exchange_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    object_id INT NOT NULL,
    from_user_id INT NOT NULL,
    to_user_id INT NOT NULL,
    exchange_proposal_id INT NOT NULL,
    exchange_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (object_id) REFERENCES objects(id) ON DELETE CASCADE,
    FOREIGN KEY (from_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (to_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (exchange_proposal_id) REFERENCES exchange_proposals(id) ON DELETE CASCADE
);

-- Données de test : catégories
INSERT INTO categories (name, description) VALUES
('Vêtements', 'Habits, chaussures, accessoires'),
('Livres', 'Romans, manuels, revues'),
('DVD/Films', 'Films, séries, documentaires'),
('Électronique', 'Téléphones, tablettes, accessoires'),
('Sports', 'Équipements de sport et loisirs'),
('Meubles', 'Mobilier et décoration'),
('Jeux', 'Jeux de société, jouets'),
('Autre', 'Autres articles');

-- Données de test : utilisateurs
INSERT INTO users (username, email, password) VALUES
('alice', 'alice@example.com', SHA2('password123', 256)),
('bob', 'bob@example.com', SHA2('password123', 256)),
('charlie', 'charlie@example.com', SHA2('password123', 256)),
('diana', 'diana@example.com', SHA2('password123', 256));

-- Données de test : objets
INSERT INTO objects (user_id, title, description, estimated_price, category_id) VALUES
(1, 'Pull bleu marine', 'Pull en excellent état, taille M', 25.00, 1),
(1, 'Harry Potter tome 1', 'Édition française, couverture rigide', 15.00, 2),
(2, 'DVD - The Matrix', 'Film en DVD, bon état', 8.00, 3),
(2, 'Livre - Clean Code', 'Guide de programmation, très utile', 35.00, 2),
(3, 'Raquette de tennis', 'Raquette en bon état avec sa housse', 45.00, 5),
(3, 'iPhone 11', 'Téléphone en bon état, écran intact', 350.00, 4),
(4, 'Chaise de bureau', 'Chaise ergonomique noire', 80.00, 6);
