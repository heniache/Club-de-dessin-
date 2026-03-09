<?php
require_once __DIR__ .'/../enum/UserRole.php';
require_once __DIR__ . '/../database/databaseConnection.php';

class dessinService {
    private PDO $pdo;
    public function __construct() {
        $this->pdo = databaseConnection::getConnection();;
    }

    /**
     * Insert a new dessin record.
     * @return int|false Inserted id on success, false on failure
     */
    public function createDessin(int $numConcours, int $numCompetiteur, ?string $commentaire, string $leDessin)
    {
        $stmt = $this->pdo->prepare("INSERT INTO Dessin (numConcours, numCompetiteur, commentaire, leDessin) VALUES (?, ?, ?, ?)");
        $ok = $stmt->execute([$numConcours, $numCompetiteur, $commentaire, $leDessin]);
        if ($ok) {
            return (int)$this->pdo->lastInsertId();
        }
        return false;
    }
}
