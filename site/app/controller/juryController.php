<?php
require_once __DIR__ .'/../service/juryService.php';
require_once __DIR__ .'/../security/auth.php';

class juryController {
    private juryService $service;
    public function __construct() {
        $this->service =  new juryService();
    }
}
