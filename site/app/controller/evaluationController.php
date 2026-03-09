<?php
require_once __DIR__ .'/../service/dessinService.php';
require_once __DIR__ .'/../security/auth.php';

class evaluationController {
    private evaluationService $service;
    public function __construct() {
        $this->service =  new evaluationService();
    }
}