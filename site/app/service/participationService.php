<?php
require_once __DIR__ .'/../enum/UserRole.php';
require_once __DIR__ . '/../database/databaseConnection.php';

class participationService {
    private PDO $pdo;
    public function __construct() {
        $this->pdo = databaseConnection::getConnection();;
    }
}
