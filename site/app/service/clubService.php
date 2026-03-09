<?php
require_once __DIR__ . '/../database/databaseConnection.php';

class clubService {
    private PDO $pdo;
    public function __construct() {
        $this->pdo = databaseConnection::getConnection();;
    }

    public function createClub(array $data): bool|string {
        $stmt = $this->pdo->prepare("INSERT INTO Club (nomClub, adresse, numTelephone, nombreAdherents, ville, departement, region) VALUES(?,?,?,?,?,?,?)");
        return $stmt->execute([$data['nomClub'], $data['adresse'], $data['numTelephone'], $data['nombreAdherents'], $data['ville'], $data['departement'], $data['region']]);
    }

    public function updateClub(int $clubId, array $data): bool|string {
        $stmt = $this->pdo->prepare("Update Club SET nomClub = ?, numTelephone = ?, adresse = ?, nombreAdherents = ?, ville = ?, departement = ?, region = ? where numClub = ?");
        return $stmt->execute([$data['nomClub'], $data['numTelephone'], $data['adresse'], $data['nombreAdherents'], $data['ville'], $data['departement'], $data['region'], $clubId]);
    }

    public function getDataClub(int $clubId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM Club WHERE numClub = ?");
        $stmt->execute([$clubId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function getListeClubs(): array {
        $stmt = $this->pdo->query("SELECT * FROM Club ORDER BY nomClub");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}

