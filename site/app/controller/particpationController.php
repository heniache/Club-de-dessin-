<?php
require_once __DIR__ .'/../service/participationService.php';
require_once __DIR__ .'/../security/auth.php';

class participtionController {
    private particpationService $service;
    public function __construct() {
        $this->service =  new particpationService();
    }
}
