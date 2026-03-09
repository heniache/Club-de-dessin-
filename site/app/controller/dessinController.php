<?php
require_once __DIR__ .'/../service/dessinService.php';
require_once __DIR__ .'/../security/auth.php';

class dessinController {
    private dessinService $service;
    public function __construct() {
        $this->service =  new dessinService();
    }

    /**
     * Create a dessin entry by delegating to service.
     * @return int|false inserted id or false
     */
    public function createDessin(int $numConcours, int $numCompetiteur, ?string $commentaire, string $leDessin)
    {
        return $this->service->createDessin($numConcours, $numCompetiteur, $commentaire, $leDessin);
    }
}
