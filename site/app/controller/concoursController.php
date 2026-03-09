<?php
require_once __DIR__ .'/../service/concoursService.php';
require_once __DIR__ .'/../service/userService.php';
require_once __DIR__ .'/../security/auth.php';

class concoursController {
    private concoursService $concoursService;
    private userService $userService;
    public function __construct() {
        $this->concoursService =  new concoursService();
        $this->userService = new userService();
    }

    public function createConcours(array $data): bool|string {
        requireLogin();
        if ($this->verifyDataConcours($data)) {
            return  $this->concoursService->createConcours($data);
        }
        return false;
    }

    public function getDataConcours(int $concoursId): array {
        requireLogin();
        return  $this->concoursService->getDataConcours($concoursId);
    }

    public function getDataConcoursInformationsGenerales(int $concoursId): array {
        requireLogin();
        return  $this->concoursService->getDataConcoursInformationsGenerales($concoursId);
    }

    public function getDataConcoursCompetiteurs(int $concoursId): array {
        requireLogin();
        return  $this->concoursService->getDataConcoursCompetiteurs($concoursId);
    }

    public function getDataConcoursClassement(int $concoursId): array {
        requireLogin();
        return  $this->concoursService->getDataConcoursClassement($concoursId);
    }

    public function getListeConcours(): array {
        requireLogin();
        return  $this->concoursService->getListeConcours();
    }

    public function verifyDataConcours(array $data,string $role = null ,int $concoursId = null): bool
    {
        $requiredFields = ['numPresident', 'theme', 'saison','dateDebut', 'dateFin','etat'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }

        $dateDebut = new DateTime($data['dateDebut']);
        $dateFin   = new DateTime($data['dateFin']);
        $today     = new DateTime('today');
    
        if ($dateDebut <= $today || $dateFin <= $today) {return false;}
        
        if ($dateDebut >= $dateFin) {return false;}

        return true;
    }

    public function updateConcours(string $role,int $userId, array $data): bool|string {
        requireLogin();
        if ($this->verifyDataConcours($data, true, $role, $userId)) {
            $result = $this->service->updateConcours($role,$userId,$data);
            return $result;
        }
        return 'Une erreur est survenu (Données manquante)';
    }
}

