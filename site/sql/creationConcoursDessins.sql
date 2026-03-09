USE app_db;

DROP TABLE IF EXISTS ParticipationClub, ParticipationCompetiteur, Jury, Evaluation, Dessin, Concours,
Dirige, Evaluateur, Competiteur, President, Directeur, Administrateur, Utilisateur, Club;

CREATE TABLE Club (
    numClub INTEGER AUTO_INCREMENT,
    nomClub VARCHAR(40) NOT NULL,
    adresse VARCHAR(255),
    numTelephone CHAR(10),
    nombreAdherents SMALLINT UNSIGNED,
    ville VARCHAR(40),
    departement VARCHAR(40),
    region VARCHAR(40),
    PRIMARY KEY (numClub)
);

CREATE TABLE Utilisateur (
    numUtilisateur INTEGER NOT NULL AUTO_INCREMENT,
    numClub INTEGER,
    nom VARCHAR(40) NOT NULL,
    prenom VARCHAR(40) NOT NULL,
    dateNaissance DATE,
    adresse VARCHAR(255),
    login VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (numUtilisateur),
    FOREIGN KEY(numClub) REFERENCES Club(numClub)
);

CREATE TABLE Administrateur (
    numAdministrateur INTEGER,
    dateDebut DATE,
    role CHAR(14) DEFAULT 'Administrateur',
    PRIMARY KEY (numAdministrateur),
    FOREIGN KEY (numAdministrateur) REFERENCES Utilisateur(numUtilisateur)
);

CREATE TABLE Directeur(
    numDirecteur INTEGER NOT NULL,
    dateDebut DATE,
    role CHAR(9) DEFAULT 'Directeur',
    PRIMARY KEY(numDirecteur),
    FOREIGN KEY (numDirecteur) REFERENCES Utilisateur(numUtilisateur)
);

CREATE TABLE President (
    numPresident INTEGER,
    prime FLOAT NOT NULL DEFAULT 0.00,
    role CHAR(9) DEFAULT 'President',
    PRIMARY KEY (numPresident),
    FOREIGN KEY (numPresident) REFERENCES Utilisateur(numUtilisateur)
);

CREATE TABLE Competiteur (
    numCompetiteur INTEGER,
    datePremiereParticipation DATE,
    role CHAR(11) DEFAULT 'Competiteur',
    PRIMARY KEY (numCompetiteur),
    FOREIGN KEY (numCompetiteur) REFERENCES Utilisateur(numUtilisateur)
);

CREATE TABLE Evaluateur (
    numEvaluateur INTEGER,
    specialite VARCHAR(40),
    role CHAR(10) DEFAULT 'Evaluateur',
    PRIMARY KEY (numEvaluateur),
    FOREIGN KEY (numEvaluateur) REFERENCES Utilisateur(numUtilisateur)
);

CREATE TABLE Dirige(
    numDirecteur INTEGER NOT NULL, 
    numClub INTEGER NOT NULL,
    CONSTRAINT dirige_directeur UNIQUE (numDirecteur),
    PRIMARY KEY (numClub, numDirecteur),
    FOREIGN KEY (numDirecteur) REFERENCES Directeur(numDirecteur),
    FOREIGN KEY (numClub) REFERENCES Club(numClub)
);

CREATE TABLE Concours (
    numConcours INTEGER AUTO_INCREMENT,
    numPresident INTEGER NOT NULL,
    theme VARCHAR(40) NOT NULL,
    saison ENUM('Hiver','Printemps','Ete','Automne') NOT NULL,
    annee SMALLINT UNSIGNED NOT NULL,
    dateDebut DATE NOT NULL,
    dateFin DATE NOT NULL,
    etat ENUM('pas commence', 'en cours', 'attente', 'resultat', 'evalue') NOT NULL DEFAULT 'pas commence',
    CONSTRAINT check_dates CHECK (dateFin >= dateDebut),
    CONSTRAINT concours_saison UNIQUE (annee, saison),
    PRIMARY KEY (numConcours),
    FOREIGN KEY (numPresident) REFERENCES President(numPresident)
);

CREATE TABLE Dessin(
    numDessin INTEGER AUTO_INCREMENT,
    numConcours INTEGER NOT NULL,
    numCompetiteur INTEGER NOT NULL,
    commentaire VARCHAR(1550),
    classement SMALLINT UNSIGNED,
    dateRemise DATE NOT NULL DEFAULT CURRENT_DATE,
    leDessin VARCHAR(255),
    PRIMARY KEY(numDessin),
    FOREIGN KEY(numConcours) REFERENCES Concours(numConcours),
    FOREIGN KEY(numCompetiteur) REFERENCES Competiteur(numCompetiteur)
);

CREATE TABLE Evaluation(
    numDessin INTEGER,
    numEvaluateurs INTEGER,
    dateEvaluation DATE NOT NULL DEFAULT CURRENT_DATE,
    note TINYINT UNSIGNED,
    commentaire VARCHAR(1550),
    CONSTRAINT check_note CHECK (note BETWEEN 0 AND 20),
    PRIMARY KEY(numDessin,numEvaluateurs),
    FOREIGN KEY(numDessin) REFERENCES Dessin(numDessin),
    FOREIGN KEY(numEvaluateurs) REFERENCES Evaluateur(numEvaluateur)
);

CREATE TABLE Jury(
    numConcours INTEGER,
    numEvaluateurs INTEGER NOT NULL,
    PRIMARY KEY(numConcours, numEvaluateurs),
    FOREIGN KEY(numConcours) REFERENCES Concours(numConcours),
    FOREIGN KEY(numEvaluateurs) REFERENCES Evaluateur(numEvaluateur)
);

CREATE TABLE ParticipationCompetiteur(
    numCompetiteur INTEGER,
    numConcours INTEGER,
    PRIMARY KEY(numCompetiteur,numConcours),
    FOREIGN KEY(numCompetiteur) REFERENCES Competiteur(numCompetiteur),
    FOREIGN KEY(numConcours) REFERENCES Concours(numConcours)
);

CREATE TABLE ParticipationClub(
    numClub INTEGER,
    numConcours INTEGER,
    PRIMARY KEY(numClub,numConcours),
    FOREIGN KEY(numClub) REFERENCES Club(numClub),
    FOREIGN KEY(numConcours) REFERENCES Concours(numConcours)
);