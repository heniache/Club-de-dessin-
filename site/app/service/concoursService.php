<?php
require_once __DIR__ .'/../enum/UserRole.php';
require_once __DIR__ . '/../database/databaseConnection.php';

class concoursService {
    private PDO $pdo;
    public function __construct() {
        $this->pdo = databaseConnection::getConnection();;
    }

    public function createConcours(array $data): bool|string {
        $annee = date('Y', strtotime($data['dateDebut']));
        $stmt = $this->pdo->prepare("INSERT INTO Concours (numPresident, theme, saison, annee, dateDebut, dateFin, etat) VALUES(?,?,?,?,?,?,?)");
        return $stmt->execute([$data['numPresident'], $data['theme'], $data['saison'], $annee, $data['dateDebut'],$data['dateFin'], $data['etat']]);
    }

    public function updateConcours(int $concoursId, array $data): bool|string {
        $annee = date('Y', strtotime($data['dateDebut']));
        $stmt = $this->pdo->prepare("Update Concours SET numPresident = ?, theme = ?, dateDebut= ?, dateFin = ?, etat = ? where numConcours = ?");
        return $stmt->execute([$data['numPresident'], $data['theme'], $data['dateDebut'], $annee, $data['dateFin'], $data['etat'], $concoursId]);
    }

    public function getDataConcours(int $concoursId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM Concours WHERE numConcours = ?");
        $stmt->execute([$concoursId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getDataConcoursInformationsGenerales(int $concoursId): array {
        $stmt = $this->pdo->prepare("SELECT C.theme, C.dateDebut, C.dateFin, C.etat, U.nom AS NomPresident, U.prenom AS PrenomPresident, COUNT(DISTINCT PC.numCompetiteur) AS NbCompetiteurs, COUNT(DISTINCT D.numDessin) AS NbDessinsPublies, COUNT(DISTINCT J.numEvaluateurs) AS NbEvaluateurs, ROUND(AVG(E.note), 2) AS MoyenneNotes, MIN(E.note) AS NoteMinimale
        FROM Concours C, President P, Utilisateur U, ParticipationCompetiteur PC, Dessin D, Jury J, Evaluation E
        WHERE C.numPresident = P.numPresident
        AND P.numPresident = U.numUtilisateur
        AND C.numConcours = PC.numConcours
        AND C.numConcours = D.numConcours
        AND C.numConcours = J.numConcours
        AND D.numDessin = E.numDessin
        AND C.numConcours = ?
        GROUP BY 
        C.numConcours, 
        C.theme, 
        C.dateDebut, 
        C.dateFin, 
        C.etat, 
        U.nom, 
        U.prenom;
    ");
        $stmt->execute([$concoursId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getDataConcoursCompetiteurs(int $concoursId): array {
        $stmt = $this->pdo->prepare("SELECT nom, prenom FROM Utilisateur U, Competiteur COM, ParticipationCompetiteur PC, Concours CON
        WHERE U.numUtilisateur = COM.numCompetiteur
        AND COM.numCompetiteur = PC.numCompetiteur
        AND PC.numConcours = CON.numConcours
        AND PC.numConcours = ?;
        ");
        $stmt->execute([$concoursId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function getDataConcoursClassement(int $concoursId): array {
        $stmt = $this->pdo->prepare("SELECT U.nom, U.prenom, C.datePremiereParticipation, U.dateNaissance, D.commentaire, D.classement, D.dateRemise, D.leDessin, ROUND(AVG(E.note), 2) AS NoteMoyenne
        FROM Dessin D, Competiteur C, Utilisateur U, Evaluation E
        WHERE D.numConcours = ?
        AND D.numCompetiteur = C.numCompetiteur
        AND C.numCompetiteur = U.numUtilisateur
        AND D.numDessin = E.numDessin
        GROUP BY D.numDessin
        ORDER BY D.classement ASC;
        ");
        $stmt->execute([$concoursId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
    
    public function getListeConcours () : array {
        $stmt = $this->pdo->prepare("SELECT * FROM Concours");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

}
