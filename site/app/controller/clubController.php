<?php
require_once __DIR__ .'/../service/clubService.php';
require_once __DIR__ .'/../security/auth.php';

class clubController {
    private clubService $service;
    public function __construct() {
        $this->service =  new clubService();
    }

    public function createClub(array $data): bool|string {
        requireLogin();
        $result = $this->service->createClub($data);
        return $result;
    }

    public function getDataClub(int $clubId): array {
        requireLogin();
        return  $this->service->getDataClub($clubId);
    }

    public function getListeClubs(): array {
        requireLogin();
        return $this->service->getListeClubs();
    }

    public function verifyData(int $clubId, array $data): bool
    {
        if(empty($clubId)){return false;}
        $requiredFields = ['nomClub', 'adresse', 'numTelephone', 'nombreAdherents','ville','departement','region'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }
        return true;
    }

    public function updateClub(int $clubId, array $data): bool|string {
        requireLogin();
        if ($this->verifyDataUpdate($clubId, $data)) {
            $result = $this->service->updateUser($clubId,$data);
            return $result;
        }
        return 'Une erreur est survenu (Données manquante)';
    }
}
