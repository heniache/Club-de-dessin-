USE app_db;

-- ======================================================
-- 0) Séquences (temp)
-- ======================================================
DROP TEMPORARY TABLE IF EXISTS tmp_seq20;
CREATE TEMPORARY TABLE tmp_seq20 (n INT PRIMARY KEY);
INSERT INTO tmp_seq20 (n) VALUES
(1),(2),(3),(4),(5),(6),(7),(8),(9),(10),
(11),(12),(13),(14),(15),(16),(17),(18),(19),(20);

DROP TEMPORARY TABLE IF EXISTS tmp_seq3;
CREATE TEMPORARY TABLE tmp_seq3 (k INT PRIMARY KEY);
INSERT INTO tmp_seq3 (k) VALUES (1),(2),(3);

-- ======================================================
-- 1) Clubs
-- ======================================================
INSERT INTO Club
(nomClub, adresse, numTelephone, nombreAdherents, ville, departement, region)
VALUES
('Club Sportif Paris Centre', '12 rue de Rivoli', '0145123456', 320, 'Paris', 'Paris', 'Île-de-France'),
('Olympique Lyonnais Amateur', '45 avenue Jean Jaurès', '0478123456', 280, 'Lyon', 'Rhône', 'Auvergne-Rhône-Alpes'),
('Marseille Natation', '8 quai du Port', '0491123456', 210, 'Marseille', 'Bouches-du-Rhône', 'Provence-Alpes-Côte d''Azur'),
('Toulouse Rugby Loisirs', '22 boulevard Lazare Carnot', '0561123456', 350, 'Toulouse', 'Haute-Garonne', 'Occitanie'),
('Bordeaux Tennis Club', '5 rue Sainte-Catherine', '0556123456', 190, 'Bordeaux', 'Gironde', 'Nouvelle-Aquitaine'),
('Lille Athlétisme', '18 rue Nationale', '0320123456', 260, 'Lille', 'Nord', 'Hauts-de-France'),
('Nice Volley Club', '3 promenade des Anglais', '0493123456', 175, 'Nice', 'Alpes-Maritimes', 'Provence-Alpes-Côte d''Azur'),
('Nantes Basket Association', '10 rue de Strasbourg', '0240123456', 240, 'Nantes', 'Loire-Atlantique', 'Pays de la Loire'),
('Rennes Handball Club', '7 rue Saint-Malo', '0299123456', 215, 'Rennes', 'Ille-et-Vilaine', 'Bretagne'),
('Strasbourg Cyclisme', '14 place Kleber', '0388123456', 130, 'Strasbourg', 'Bas-Rhin', 'Grand Est'),
('Montpellier Fitness Club', '25 avenue du Piree', '0467123456', 400, 'Montpellier', 'Hérault', 'Occitanie'),
('Dijon Escrime', '9 rue de la Liberte', '0380123456', 95, 'Dijon', 'Côte-d''Or', 'Bourgogne-Franche-Comté'),
('Grenoble Escalade', '6 rue des Alpes', '0476423456', 160, 'Grenoble', 'Isère', 'Auvergne-Rhône-Alpes'),
('Angers Football Loisirs', '11 boulevard Foch', '0241432456', 220, 'Angers', 'Maine-et-Loire', 'Pays de la Loire'),
('Tours Badminton Club', '4 rue Nationale', '0247362456', 140, 'Tours', 'Indre-et-Loire', 'Centre-Val de Loire'),
('Clermont-Ferrand Judo', '17 avenue des Etats-Unis', '0473987654', 180, 'Clermont-Ferrand', 'Puy-de-Dôme', 'Auvergne-Rhône-Alpes'),
('Perpignan Karate', '2 rue de la Republique', '0468354123', 120, 'Perpignan', 'Pyrénées-Orientales', 'Occitanie'),
('Ajaccio Voile Club', 'Port Tino Rossi', '0495203456', 85, 'Ajaccio', 'Corse-du-Sud', 'Corse'),
('Metz Gymnastique', '13 rue Serpenoise', '0387554321', 155, 'Metz', 'Moselle', 'Grand Est'),
('La Rochelle Aviron', '1 quai Louis Prunier', '0546456789', 110, 'La Rochelle', 'Charente-Maritime', 'Nouvelle-Aquitaine');

-- ======================================================
-- 2) Hash par rôle (tes 5 spéciaux)
-- ======================================================
SET @PWD_ADMIN :=
'$2y$10$U/5UCMRJa.1nDxIWg0SqE.Ta4X8VaOD2ChOUW4wLGFUucd86VcNf2';
SET @PWD_DIRECTEUR :=
'$2y$10$UrU0BUBjse7wvURPPvdEbeWxe6MQ0T3Lq/rqlLeuU5uVcIhTC5gAy';
SET @PWD_PRESIDENT :=
'$2y$10$3NvFJFhHiL.iX8fyHwF.6uisQTsN300kfOL85xG.o3/8DUTeBeBuK';
SET @PWD_COMPETITEUR :=
'$2y$10$YU9XENkpILa6Qv6xL5r8pe.vFdSVBM2aBP6CBiRIV/Kxl/mOkGnt6';
SET @PWD_EVALUATEUR :=
'$2y$10$Cs8243wsXxaKODd0GBa7.OwrWGBvFpiHKWNg8i035weQPDTV.RFL6';
SET @PWD_SIMPLE := @PWD_ADMIN;

-- ======================================================
-- 3) Dictionnaires minimal (40/40/40) + 10 thèmes + 12 spécialités
-- (reprend tes dictionnaires, inchangés)
-- ======================================================
DROP TEMPORARY TABLE IF EXISTS tmp_prenoms;
CREATE TEMPORARY TABLE tmp_prenoms (id INT PRIMARY KEY, prenom VARCHAR(40));
INSERT INTO tmp_prenoms VALUES
(1,'Camille'),(2,'Lucas'),(3,'Emma'),(4,'Hugo'),(5,'Lea'),(6,'Nathan'),(7,'Chloe'),(8,'Louis'),
(9,'Manon'),(10,'Bastien'),(11,'Sarah'),(12,'Mickael'),(13,'Ines'),(14,'Ethan'),(15,'Zoe'),(16,'Tom'),
(17,'Jade'),(18,'Henia'),(19,'Louise'),(20,'Mathis'),(21,'Clara'),(22,'Enzo'),(23,'Gradie'),(24,'Gabriel'),
(25,'Anais'),(26,'Theo'),(27,'Mael'),(28,'Quentin'),(29,'Robin'),(30,'Alice'),(31,'Paul'),(32,'Nina'),
(33,'Xavier'),(34,'Arthur'),(35,'Yanis'),(36,'Imani'),(37,'Adem'),(38,'Oceane'),(39,'Remi'),(40,'Margaux');

DROP TEMPORARY TABLE IF EXISTS tmp_noms;
CREATE TEMPORARY TABLE tmp_noms (id INT PRIMARY KEY, nom VARCHAR(40));
INSERT INTO tmp_noms VALUES
(1,'Martin'),(2,'Bernard'),(3,'Thomas'),(4,'Petit'),(5,'Kimppienne'),(6,'Richard'),(7,'Durand'),(8,'Dubois'),
(9,'Moreau'),(10,'Laurent'),(11,'Simon'),(12,'Michel'),(13,'Lefevre'),(14,'Cherifi'),(15,'Roux'),(16,'Fournier'),
(17,'Girard'),(18,'Yambu'),(19,'Leroy'),(20,'Mercier'),(21,'Blanc'),(22,'Guerin'),(23,'Boyer'),(24,'Garnier'),
(25,'Chevalier'),(26,'Francois'),(27,'Blanchet'),(28,'Gauthier'),(29,'Perrin'),(30,'Morin'),(31,'Mathieu'),(32,'Clement'),
(33,'Nicolas'),(34,'Henry'),(35,'Roussel'),(36,'Briand'),(37,'Marchand'),(38,'Renard'),(39,'Nguyen'),(40,'Lopez');

DROP TEMPORARY TABLE IF EXISTS tmp_rues;
CREATE TEMPORARY TABLE tmp_rues (id INT PRIMARY KEY, rue VARCHAR(80));
INSERT INTO tmp_rues VALUES
(1,'rue de la Republique'),(2,'rue Nationale'),(3,'avenue Jean Jaures'),(4,'boulevard Victor Hugo'),
(5,'rue Pasteur'),(6,'rue Voltaire'),(7,'rue du General Leclerc'),(8,'rue des Ecoles'),
(9,'place de la Mairie'),(10,'rue de la Gare'),(11,'avenue de la Liberte'),(12,'rue Saint-Martin'),
(13,'rue de Bretagne'),(14,'rue des Lilas'),(15,'rue des Roses'),(16,'rue des Acacias'),
(17,'rue du RU d''Angers'),(18,'rue du Chateau'),(19,'rue de l''Eglise'),(20,'rue des Jardins'),
(21,'rue de Paris'),(22,'rue de Lyon'),(23,'rue de Marseille'),(24,'rue de Toulouse'),
(25,'boulevard de la Republique'),(26,'avenue de la Gare'),(27,'rue du Stade'),(28,'rue des Arts'),
(29,'rue du Theatre'),(30,'rue des Sports'),(31,'rue de Docker Compose'),(32,'avenue des Alpes'),
(33,'rue des Oliviers'),(34,'rue des Pins'),(35,'rue des Platanes'),(36,'rue des Peupliers'),
(37,'rue des Mimosas'),(38,'rue des Vignes'),(39,'rue des Pres'),(40,'rue des Tilleuls');

DROP TEMPORARY TABLE IF EXISTS tmp_themes;
CREATE TEMPORARY TABLE tmp_themes (id INT PRIMARY KEY, theme VARCHAR(40));
INSERT INTO tmp_themes VALUES
(1,'Nature'),(2,'Sport'),(3,'Ville'),(4,'Flemme'),
(5,'Animaux'),(6,'Ocean'),(7,'Technologie'),(8,'Calvitie'),
(9,'Histoire'),(10,'Imaginaire');

DROP TEMPORARY TABLE IF EXISTS tmp_specs;
CREATE TEMPORARY TABLE tmp_specs (id INT PRIMARY KEY, spec VARCHAR(40));
INSERT INTO tmp_specs VALUES
(1,'Portrait'),(2,'Paysage'),(3,'Aquarelle'),(4,'Surrealisme'),
(5,'Art abstrait'),(6,'BD/Manga'),(7,'Pixel art'),(8,'Illustration scientifique'),
(9,'Street art'),(10,'Minimalisme'),(11,'Art numerique'),(12,'Gravure');

-- ======================================================
-- 4) 5 utilisateurs spéciaux
-- ======================================================
INSERT INTO Utilisateur (numClub, nom, prenom, dateNaissance, adresse, login, password)
VALUES (NULL, 'admin', 'admin', '2007-12-25', '1 Rue Kimppienne', 'admin', @PWD_ADMIN);
INSERT INTO Administrateur (numAdministrateur, dateDebut) VALUES (1, '2024-01-03');

INSERT INTO Utilisateur (numClub, nom, prenom, dateNaissance, adresse, login, password)
VALUES (NULL, 'directeur', 'directeur', '2002-08-18', '2 Rue Cherifi', 'directeur', @PWD_DIRECTEUR);
INSERT INTO Directeur (numDirecteur, dateDebut) VALUES (2, '2024-06-12');

INSERT INTO Utilisateur (numClub, nom, prenom, dateNaissance, adresse, login, password)
VALUES (NULL, 'president', 'president', '1980-07-11', '3 Rue Blanchet', 'president', @PWD_PRESIDENT);
INSERT INTO President (numPresident, prime) VALUES (3, 20000);

INSERT INTO Utilisateur (numClub, nom, prenom, dateNaissance, adresse, login, password)
VALUES (NULL, 'competiteur', 'competiteur', '2008-04-16', '4 Rue Yambu', 'competiteur', @PWD_COMPETITEUR);
INSERT INTO Competiteur (numCompetiteur, datePremiereParticipation) VALUES (4, '2024-05-23');

INSERT INTO Utilisateur (numClub, nom, prenom, dateNaissance, adresse, login, password)
VALUES (NULL, 'evaluateur', 'evaluateur', '1994-03-02', '5 Rue de la Base de données', 'evaluateur', @PWD_EVALUATEUR);
INSERT INTO Evaluateur (numEvaluateur, specialite) VALUES (5, 'Art contemporain');

-- ======================================================
-- 5) 400 utilisateurs (20/club)
-- IMPORTANT : on force l’ordre => IDs cohérents par club
-- ======================================================
INSERT INTO Utilisateur (numClub, nom, prenom, dateNaissance, adresse, login, password)
SELECT
  x.numClub,
  n.nom,
  p.prenom,
  DATE_ADD('1965-01-01',
    INTERVAL MOD(CRC32(CONCAT('dob-', x.uid)),
                 DATEDIFF('2007-12-31','1965-01-01') + 1) DAY
  ),
  CONCAT(
    1 + MOD(CRC32(CONCAT('num-', x.uid)), 250), ' ',
    r.rue, ', ', c.ville
  ),
  CONCAT(LOWER(p.prenom), '.', LOWER(n.nom)),
  @PWD_SIMPLE
FROM (
  SELECT
    c.numClub,
    s.n,
    ((c.numClub-1)*20 + s.n) AS uid
  FROM Club c
  JOIN tmp_seq20 s
  ORDER BY c.numClub, s.n
) x
JOIN Club c ON c.numClub = x.numClub
JOIN tmp_prenoms p ON p.id = 1 + MOD(x.uid - 1, 40)
JOIN tmp_noms n ON n.id = 1 + MOD(FLOOR((x.uid - 1) / 40), 40)
JOIN tmp_rues r ON r.id = 1 + MOD(CRC32(CONCAT('r-', x.uid)), 40);

-- ======================================================
-- 6) Rôles PAR CLUB (ROBUSTE)
-- On ne suppose PAS les IDs : on ranke les utilisateurs par club
-- ======================================================

-- 6.0) Le directeur spécial (login='directeur') dirige le club 1
SET @SPECIAL_DIR := (SELECT numUtilisateur FROM Utilisateur WHERE login = 'directeur' LIMIT 1);
SET @SPECIAL_CLUB := 1;

-- On force son rattachement au club 1 (cohérence demandée)
UPDATE Utilisateur
SET numClub = @SPECIAL_CLUB
WHERE numUtilisateur = @SPECIAL_DIR;

-- Sécurité : si jamais il n'était pas déjà dans Directeur (ou si tu relances), on l'insère
INSERT IGNORE INTO Directeur (numDirecteur, dateDebut)
VALUES (
  @SPECIAL_DIR,
  DATE_ADD('2023-01-01',
    INTERVAL MOD(CRC32(CONCAT('dirdate-special-', @SPECIAL_DIR)),
                 DATEDIFF('2025-12-31','2023-01-01') + 1) DAY
  )
);

-- Il dirige le club 1 (et donc numClub NOT NULL => pas d'erreur)
INSERT IGNORE INTO Dirige (numDirecteur, numClub)
VALUES (@SPECIAL_DIR, @SPECIAL_CLUB);

-- ======================================================
-- Création tmp_users_ranked (OBLIGATOIRE)
-- Classe les utilisateurs 1..20 dans chaque club (rn)
-- ======================================================
DROP TEMPORARY TABLE IF EXISTS tmp_users_ranked;

SET @curClub := NULL;
SET @rn := 0;

CREATE TEMPORARY TABLE tmp_users_ranked AS
SELECT
  u.numUtilisateur,
  u.numClub,
  (@rn := IF(@curClub = u.numClub, @rn + 1, 1)) AS rn,
  (@curClub := u.numClub) AS _setClub
FROM Utilisateur u
WHERE u.numClub IS NOT NULL
ORDER BY u.numClub, u.numUtilisateur;


-- 6.1) Directeurs "locaux" : rn=1 MAIS pas pour le club du directeur spécial
-- => garantit 1 seul directeur par club (club 1 déjà pris)
INSERT INTO Directeur (numDirecteur, dateDebut)
SELECT
  t.numUtilisateur,
  DATE_ADD('2023-01-01',
    INTERVAL MOD(CRC32(CONCAT('dirdate-', t.numClub)),
                 DATEDIFF('2025-12-31','2023-01-01') + 1) DAY
  )
FROM tmp_users_ranked t
WHERE t.rn = 1
  AND t.numClub <> @SPECIAL_CLUB;

-- 6.2) Dirige : chaque directeur dirige SON club (cohérence stricte)
-- (exclut automatiquement les numClub NULL, mais il ne devrait plus y en avoir ici)
INSERT INTO Dirige (numDirecteur, numClub)
SELECT d.numDirecteur, u.numClub
FROM Directeur d
JOIN Utilisateur u ON u.numUtilisateur = d.numDirecteur
WHERE u.numClub IS NOT NULL
  AND NOT EXISTS (
    SELECT 1 FROM Dirige di WHERE di.numDirecteur = d.numDirecteur
  );


-- 6.3) Présidents = rn=2
INSERT INTO President (numPresident, prime)
SELECT
  t.numUtilisateur,
  ROUND(500 + (MOD(CRC32(CONCAT('prime-', t.numClub)), 200000) / 10), 2)
FROM tmp_users_ranked t
WHERE t.rn = 2;

-- 6.4) Compétiteurs = rn 3..12 (10)
INSERT INTO Competiteur (numCompetiteur, datePremiereParticipation)
SELECT
  t.numUtilisateur,
  DATE_ADD('2021-01-01',
    INTERVAL MOD(CRC32(CONCAT('first-', t.numClub, '-', t.rn)),
                 DATEDIFF('2025-12-31','2021-01-01') + 1) DAY
  )
FROM tmp_users_ranked t
WHERE t.rn BETWEEN 3 AND 12;

-- 6.5) Évaluateurs = rn 13..17 (5)
INSERT INTO Evaluateur (numEvaluateur, specialite)
SELECT t.numUtilisateur, 'Dessin'
FROM tmp_users_ranked t
WHERE t.rn BETWEEN 13 AND 17;

UPDATE Evaluateur e
JOIN tmp_specs s ON s.id = 1 + MOD(CRC32(CONCAT('spec-', e.numEvaluateur)), 12)
SET e.specialite = s.spec;

-- 6.6) Password par rôle
UPDATE Utilisateur u JOIN Directeur d ON d.numDirecteur = u.numUtilisateur
SET u.password = @PWD_DIRECTEUR;

UPDATE Utilisateur u JOIN President p ON p.numPresident = u.numUtilisateur
SET u.password = @PWD_PRESIDENT;

UPDATE Utilisateur u JOIN Competiteur c ON c.numCompetiteur = u.numUtilisateur
SET u.password = @PWD_COMPETITEUR;

UPDATE Utilisateur u JOIN Evaluateur e ON e.numEvaluateur = u.numUtilisateur
SET u.password = @PWD_EVALUATEUR;

UPDATE Utilisateur u JOIN Administrateur a ON a.numAdministrateur = u.numUtilisateur
SET u.password = @PWD_ADMIN;

-- ======================================================
-- 7) 8 concours : saisons uniques (contrainte concours_saison)
-- thèmes (10) + >= 3 états, présidents différents
-- ======================================================
DROP TEMPORARY TABLE IF EXISTS tmp_pres8;
CREATE TEMPORARY TABLE tmp_pres8 AS
SELECT numPresident
FROM President
ORDER BY numPresident
LIMIT 8;

SET @rp := 0;
DROP TEMPORARY TABLE IF EXISTS tmp_pres8_ranked;
CREATE TEMPORARY TABLE tmp_pres8_ranked AS
SELECT numPresident, (@rp := @rp + 1) AS rn
FROM tmp_pres8;

DROP TEMPORARY TABLE IF EXISTS tmp_concours_data;
CREATE TEMPORARY TABLE tmp_concours_data (
  rn INT PRIMARY KEY,
  theme_id INT,
  saison VARCHAR(20),
  annee INT,
  dateDebut DATE,
  dateFin DATE,
  etat VARCHAR(20)
);

INSERT INTO tmp_concours_data VALUES
(1, 1,'Hiver',    2024,'2024-01-10','2024-02-10','evalue'),
(2, 2,'Printemps',2024,'2024-04-01','2024-05-01','resultat'),
(3, 3,'Ete',      2024,'2024-07-01','2024-08-01','en cours'),
(4, 4,'Automne',  2024,'2024-10-01','2024-11-01','attente'),
(5, 5,'Hiver',    2025,'2025-01-10','2025-02-10','evalue'),
(6, 6,'Printemps',2025,'2025-04-01','2025-05-01','attente'),
(7, 7,'Ete',      2025,'2025-07-01','2025-08-01','pas commence'),
(8, 8,'Automne',  2025,'2025-10-01','2025-11-01','pas commence');

INSERT INTO Concours (numPresident, theme, saison, annee, dateDebut, dateFin, etat)
SELECT
  p.numPresident,
  t.theme,
  c.saison,
  c.annee,
  c.dateDebut,
  c.dateFin,
  c.etat
FROM tmp_concours_data c
JOIN tmp_pres8_ranked p ON p.rn = c.rn
JOIN tmp_themes t ON t.id = c.theme_id;

-- ======================================================
-- 8) ParticipationClub : tous les clubs x tous les concours
-- ======================================================
INSERT INTO ParticipationClub (numClub, numConcours)
SELECT c.numClub, co.numConcours
FROM Club c
JOIN Concours co;

-- ======================================================
-- 9) Concours évaluables (6 plus anciens)
-- ======================================================
DROP TEMPORARY TABLE IF EXISTS tmp_concours_eval;
CREATE TEMPORARY TABLE tmp_concours_eval AS
SELECT numConcours, dateDebut, dateFin
FROM Concours
ORDER BY dateDebut
LIMIT 6;

-- ======================================================
-- 10) ParticipationCompetiteur : tous les compétiteurs sur ces 6 concours
-- ======================================================
INSERT INTO ParticipationCompetiteur (numCompetiteur, numConcours)
SELECT comp.numCompetiteur, ce.numConcours
FROM Competiteur comp
JOIN tmp_concours_eval ce;

-- ======================================================
-- 11) Dessins : 0..3 par (competiteur,concours) + SVG
-- ======================================================
SET @MAX_ICON := 14006;

DROP TEMPORARY TABLE IF EXISTS tmp_pc_submit;
CREATE TEMPORARY TABLE tmp_pc_submit (
  numConcours INT NOT NULL,
  numCompetiteur INT NOT NULL,
  nb_draws TINYINT NOT NULL,
  PRIMARY KEY (numConcours, numCompetiteur)
);

INSERT INTO tmp_pc_submit (numConcours, numCompetiteur, nb_draws)
SELECT
  pc.numConcours,
  pc.numCompetiteur,
  CASE
    WHEN MOD(CRC32(CONCAT('nbd-', pc.numConcours, '-', pc.numCompetiteur)), 100) < 55 THEN 1
    WHEN MOD(CRC32(CONCAT('nbd-', pc.numConcours, '-', pc.numCompetiteur)), 100) < 85 THEN 2
    ELSE 3
  END
FROM ParticipationCompetiteur pc
WHERE MOD(CRC32(CONCAT('submit-', pc.numConcours, '-', pc.numCompetiteur)), 100) < 75;

INSERT INTO Dessin (numConcours, numCompetiteur, commentaire, classement, dateRemise, leDessin)
SELECT
  t.numConcours,
  t.numCompetiteur,
  CONCAT('Dessin ', s.k, ' de ', t.numCompetiteur, ' pour concours ', t.numConcours),
  NULL,
  DATE_ADD(ce.dateDebut,
           INTERVAL MOD(CRC32(CONCAT('remise-', t.numConcours, '-', t.numCompetiteur, '-', s.k)),
                        DATEDIFF(ce.dateFin, ce.dateDebut) + 1) DAY
  ),
  CONCAT('drawings/icons/icons_',
         LPAD(1 + MOD(CRC32(CONCAT('icon-', t.numConcours, '-', t.numCompetiteur, '-', s.k)), @MAX_ICON), 6, '0'),
         '.svg')
FROM tmp_pc_submit t
JOIN tmp_concours_eval ce ON ce.numConcours = t.numConcours
JOIN tmp_seq3 s
WHERE s.k <= t.nb_draws;

-- ======================================================
-- 12) Jury (par concours) : 2 évaluateurs par concours évalué
-- ======================================================
DROP TEMPORARY TABLE IF EXISTS tmp_eval_rank;
SET @re := 0;
CREATE TEMPORARY TABLE tmp_eval_rank AS
SELECT numEvaluateur, (@re := @re + 1) AS r
FROM (SELECT numEvaluateur FROM Evaluateur ORDER BY numEvaluateur) e;

SET @nbE := (SELECT COUNT(*) FROM tmp_eval_rank);

DROP TEMPORARY TABLE IF EXISTS tmp_concours_jury;
CREATE TEMPORARY TABLE tmp_concours_jury AS
SELECT
  ce.numConcours,
  (1 + MOD(CRC32(CONCAT('cj1-', ce.numConcours)), @nbE)) AS i1,
  (1 + MOD(CRC32(CONCAT('cj2-', ce.numConcours)), @nbE)) AS i2raw
FROM tmp_concours_eval ce;

INSERT INTO Jury (numConcours, numEvaluateurs)
SELECT cj.numConcours, er.numEvaluateur
FROM tmp_concours_jury cj
JOIN tmp_eval_rank er ON er.r = cj.i1;

INSERT INTO Jury (numConcours, numEvaluateurs)
SELECT cj.numConcours, er.numEvaluateur
FROM tmp_concours_jury cj
JOIN tmp_eval_rank er ON er.r = (
  CASE
    WHEN cj.i2raw = cj.i1 THEN (1 + MOD(cj.i2raw, @nbE))
    ELSE cj.i2raw
  END
);

-- ======================================================
-- 13) Evaluations : chaque dessin évalué par les 2 jurés du concours
-- ======================================================
INSERT INTO Evaluation (numDessin, numEvaluateurs, dateEvaluation, note, commentaire)
SELECT
  d.numDessin,
  j.numEvaluateurs,
  DATE_ADD(d.dateRemise,
           INTERVAL MOD(CRC32(CONCAT('evaldate-', d.numDessin, '-', j.numEvaluateurs)),
                        DATEDIFF(c.dateFin, d.dateRemise) + 1) DAY
  ),
  MOD(CRC32(CONCAT('note-', d.numDessin, '-', j.numEvaluateurs)), 21),
  CONCAT('Evaluation de ', j.numEvaluateurs, ' pour dessin ', d.numDessin, ' (concours ', d.numConcours, ')')
FROM Dessin d
JOIN Concours c ON c.numConcours = d.numConcours
JOIN Jury j ON j.numConcours = d.numConcours
WHERE d.numConcours IN (SELECT numConcours FROM tmp_concours_eval);

-- ======================================================
-- 14) Classement par concours (meilleure moyenne = rang 1)
-- ======================================================
UPDATE Dessin d
JOIN (
  SELECT
    d1.numDessin,
    1 + (
      SELECT COUNT(*)
      FROM Dessin d2
      WHERE d2.numConcours = d1.numConcours
        AND (
          (SELECT AVG(e2.note) FROM Evaluation e2 WHERE e2.numDessin = d2.numDessin)
            >
          (SELECT AVG(e1.note) FROM Evaluation e1 WHERE e1.numDessin = d1.numDessin)
          OR
          (
            (SELECT AVG(e2.note) FROM Evaluation e2 WHERE e2.numDessin = d2.numDessin)
              =
            (SELECT AVG(e1.note) FROM Evaluation e1 WHERE e1.numDessin = d1.numDessin)
            AND d2.numDessin < d1.numDessin
          )
        )
    ) AS newRank
  FROM Dessin d1
  WHERE d1.numConcours IN (SELECT numConcours FROM tmp_concours_eval)
) r ON r.numDessin = d.numDessin
SET d.classement = r.newRank
WHERE d.numConcours IN (SELECT numConcours FROM tmp_concours_eval);
