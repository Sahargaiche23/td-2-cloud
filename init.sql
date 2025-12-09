-- Script d'initialisation de la base de données Blog
-- Ce fichier est exécuté automatiquement au premier démarrage de MySQL

USE blogdb;

-- Création de la table articles
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    date_publication DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Création de la table commentaires (optionnelle)
CREATE TABLE IF NOT EXISTS commentaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    contenu TEXT NOT NULL,
    date_commentaire DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
);

-- Insertion de données de démonstration
INSERT INTO articles (titre, contenu, date_publication) VALUES
('Premier article', 'Bienvenue sur mon blog PHP conteneurisé avec Docker! Ceci est le premier article de démonstration.', NOW()),
('Docker et PHP', 'Docker permet de conteneuriser facilement des applications PHP avec Apache et MySQL.', NOW()),
('Déploiement Cloud', 'Ce blog est déployé sur Microsoft Azure en utilisant une VM avec Docker.', NOW());

-- Afficher un message de confirmation
SELECT 'Base de données initialisée avec succès!' AS message;
