-- Touche pas au klaxon - jeu d'essai
-- Donnees des annexes : 12 agences, 20 utilisateurs.
-- Comptes et trajets : donnees de demonstration ajoutees pour les tests.
-- IMPORTANT : jeu de donnees local uniquement ; ne pas utiliser ces mots de passe en production.
-- A executer UNE FOIS apres database/schema.sql dans une base vide.
USE touche_pas_au_klaxon;

START TRANSACTION;

-- Agences fournies en annexe
INSERT INTO agences (ville) VALUES
    ('Paris'),
    ('Lyon'),
    ('Marseille'),
    ('Toulouse'),
    ('Nice'),
    ('Nantes'),
    ('Strasbourg'),
    ('Montpellier'),
    ('Bordeaux'),
    ('Lille'),
    ('Rennes'),
    ('Reims');

-- Employes fournis en annexe, enrichis de mots de passe hashes et de roles de demonstration.
-- Alexandre Martin est administrateur ; Sophie Dubois est utilisatrice standard.
INSERT INTO utilisateurs (nom, prenom, telephone, email, mot_de_passe, role) VALUES
    ('Martin', 'Alexandre', '0612345678', 'alexandre.martin@email.fr', '$2y$12$ZAOcQhUKrfDkMhyAwSjSiOEB3REif4wFPR/otAq6GU1RW69PLubcu', 'admin'),
    ('Dubois', 'Sophie', '0698765432', 'sophie.dubois@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Bernard', 'Julien', '0622446688', 'julien.bernard@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Moreau', 'Camille', '0611223344', 'camille.moreau@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Lefèvre', 'Lucie', '0777889900', 'lucie.lefevre@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Leroy', 'Thomas', '0655443322', 'thomas.leroy@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Roux', 'Chloé', '0633221199', 'chloe.roux@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Petit', 'Maxime', '0766778899', 'maxime.petit@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Garnier', 'Laura', '0688776655', 'laura.garnier@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Dupuis', 'Antoine', '0744556677', 'antoine.dupuis@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Lefebvre', 'Emma', '0699887766', 'emma.lefebvre@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Fontaine', 'Louis', '0655667788', 'louis.fontaine@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Chevalier', 'Clara', '0788990011', 'clara.chevalier@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Robin', 'Nicolas', '0644332211', 'nicolas.robin@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Gauthier', 'Marine', '0677889922', 'marine.gauthier@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Fournier', 'Pierre', '0722334455', 'pierre.fournier@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Girard', 'Sarah', '0688665544', 'sarah.girard@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Lambert', 'Hugo', '0611223366', 'hugo.lambert@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Masson', 'Julie', '0733445566', 'julie.masson@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur'),
    ('Henry', 'Arthur', '0666554433', 'arthur.henry@email.fr', '$2y$12$v8eCcSrpUj3N9ZRgantGXudJ9p4Nb5LswcZ4pJUiev8vUODjDdCLy', 'utilisateur');

-- Trajets fictifs : cas disponibles, complets et passes.
-- Les dates sont relatives a NOW() pour rester utiles lors des tests.
INSERT INTO trajets (places_total, places_disponibles, depart_at, arrivee_at, id_agence_depart, id_agence_arrivee, id_utilisateur) VALUES
    (3, 2, DATE_ADD(NOW(), INTERVAL 24 HOUR), DATE_ADD(NOW(), INTERVAL 27 HOUR), (SELECT id_agence FROM agences WHERE ville = 'Paris'), (SELECT id_agence FROM agences WHERE ville = 'Lyon'), (SELECT id_utilisateur FROM utilisateurs WHERE email = 'alexandre.martin@email.fr')),
    (4, 4, DATE_ADD(NOW(), INTERVAL 48 HOUR), DATE_ADD(NOW(), INTERVAL 51 HOUR), (SELECT id_agence FROM agences WHERE ville = 'Lyon'), (SELECT id_agence FROM agences WHERE ville = 'Marseille'), (SELECT id_utilisateur FROM utilisateurs WHERE email = 'sophie.dubois@email.fr')),
    (2, 0, DATE_ADD(NOW(), INTERVAL 72 HOUR), DATE_ADD(NOW(), INTERVAL 75 HOUR), (SELECT id_agence FROM agences WHERE ville = 'Nantes'), (SELECT id_agence FROM agences WHERE ville = 'Rennes'), (SELECT id_utilisateur FROM utilisateurs WHERE email = 'julien.bernard@email.fr')),
    (3, 2, DATE_ADD(NOW(), INTERVAL -48 HOUR), DATE_ADD(NOW(), INTERVAL -45 HOUR), (SELECT id_agence FROM agences WHERE ville = 'Bordeaux'), (SELECT id_agence FROM agences WHERE ville = 'Lille'), (SELECT id_utilisateur FROM utilisateurs WHERE email = 'camille.moreau@email.fr')),
    (3, 1, DATE_ADD(NOW(), INTERVAL 96 HOUR), DATE_ADD(NOW(), INTERVAL 99 HOUR), (SELECT id_agence FROM agences WHERE ville = 'Nice'), (SELECT id_agence FROM agences WHERE ville = 'Toulouse'), (SELECT id_utilisateur FROM utilisateurs WHERE email = 'lucie.lefevre@email.fr'));

COMMIT;

-- Verification des effectifs :
SELECT (SELECT COUNT(*) FROM agences) AS agences,
       (SELECT COUNT(*) FROM utilisateurs) AS utilisateurs,
       (SELECT COUNT(*) FROM trajets) AS trajets;
