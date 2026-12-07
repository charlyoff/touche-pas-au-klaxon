-- Script d'alimentation de la base (jeu d'essais)
-- Application : Touche pas au klaxon
-- Auteur : Charly OFFRY
--
-- Mot de passe de tous les comptes du jeu d'essais : Klaxon2026!
-- Compte administrateur : alexandre.martin@email.fr

USE klaxon;

SET NAMES utf8mb4;

-- Les 12 villes d'implantation (source : agences.txt)
INSERT INTO agence (id_agence, nom) VALUES
  (1, 'Paris'),
  (2, 'Lyon'),
  (3, 'Marseille'),
  (4, 'Toulouse'),
  (5, 'Nice'),
  (6, 'Nantes'),
  (7, 'Strasbourg'),
  (8, 'Montpellier'),
  (9, 'Bordeaux'),
  (10, 'Lille'),
  (11, 'Rennes'),
  (12, 'Reims');

-- Les 20 employes importes du systeme RH (source : users.txt)
INSERT INTO utilisateur (id_utilisateur, nom, prenom, telephone, email, mot_de_passe, role) VALUES
  (1, 'Martin', 'Alexandre', '0612345678', 'alexandre.martin@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'admin'),
  (2, 'Dubois', 'Sophie', '0698765432', 'sophie.dubois@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (3, 'Bernard', 'Julien', '0622446688', 'julien.bernard@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (4, 'Moreau', 'Camille', '0611223344', 'camille.moreau@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (5, 'Lefèvre', 'Lucie', '0777889900', 'lucie.lefevre@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (6, 'Leroy', 'Thomas', '0655443322', 'thomas.leroy@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (7, 'Roux', 'Chloé', '0633221199', 'chloe.roux@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (8, 'Petit', 'Maxime', '0766778899', 'maxime.petit@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (9, 'Garnier', 'Laura', '0688776655', 'laura.garnier@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (10, 'Dupuis', 'Antoine', '0744556677', 'antoine.dupuis@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (11, 'Lefebvre', 'Emma', '0699887766', 'emma.lefebvre@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (12, 'Fontaine', 'Louis', '0655667788', 'louis.fontaine@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (13, 'Chevalier', 'Clara', '0788990011', 'clara.chevalier@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (14, 'Robin', 'Nicolas', '0644332211', 'nicolas.robin@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (15, 'Gauthier', 'Marine', '0677889922', 'marine.gauthier@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (16, 'Fournier', 'Pierre', '0722334455', 'pierre.fournier@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (17, 'Girard', 'Sarah', '0688665544', 'sarah.girard@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (18, 'Lambert', 'Hugo', '0611223366', 'hugo.lambert@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (19, 'Masson', 'Julie', '0733445566', 'julie.masson@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur'),
  (20, 'Henry', 'Arthur', '0666554433', 'arthur.henry@email.fr', '$2y$10$KqmjvFhFcukHVSwm1W4FquPo7pgxPqqBoESLQV/PLh9LtLXLx8BEy', 'utilisateur');

-- Trajets du jeu d'essais : des trajets passes, des trajets complets
-- et des trajets a venir, pour pouvoir verifier les filtres de l'accueil.
INSERT INTO trajet (id_agence_depart, id_agence_arrivee, gdh_depart, gdh_arrivee, places_total, places_disponibles, id_utilisateur) VALUES
  (1, 2, '2026-12-01 07:30:00', '2026-12-01 11:30:00', 4, 2, 2),
  (3, 1, '2026-12-05 09:00:00', '2026-12-05 16:00:00', 3, 1, 5),
  (1, 3, '2026-12-08 06:45:00', '2026-12-08 13:45:00', 4, 3, 2),
  (2, 1, '2026-12-08 08:00:00', '2026-12-08 12:00:00', 3, 0, 7),
  (9, 4, '2026-12-09 07:15:00', '2026-12-09 09:15:00', 5, 4, 3),
  (1, 10, '2026-12-09 14:00:00', '2026-12-09 16:00:00', 4, 1, 11),
  (4, 5, '2026-12-10 08:30:00', '2026-12-10 12:30:00', 3, 2, 6),
  (6, 1, '2026-12-11 06:00:00', '2026-12-11 10:00:00', 4, 4, 9),
  (7, 2, '2026-12-12 07:45:00', '2026-12-12 12:45:00', 2, 1, 13),
  (1, 2, '2026-12-13 16:30:00', '2026-12-13 20:30:00', 5, 5, 4),
  (8, 3, '2026-12-14 09:15:00', '2026-12-14 12:15:00', 3, 0, 15),
  (10, 1, '2026-12-15 07:00:00', '2026-12-15 09:00:00', 4, 2, 8),
  (5, 9, '2026-12-17 10:30:00', '2026-12-17 19:30:00', 3, 3, 17),
  (2, 11, '2026-12-19 08:15:00', '2026-12-19 15:15:00', 4, 2, 10),
  (12, 1, '2026-12-21 06:30:00', '2026-12-21 08:30:00', 2, 1, 19);
