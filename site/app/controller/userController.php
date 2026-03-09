<?php
require_once __DIR__ .'/../service/userService.php';
require_once __DIR__ .'/../security/auth.php';
require_once __DIR__ . '/../security/PasswordManager.php';

class userController {
    private userService $service;
    private array $requiredFieldsUpdate = ['nom', 'prenom','adresse', 'login'];
    private array $requiredFieldsCreate;
    public function __construct() {
     $this->requiredFieldsCreate = array_merge($this->requiredFieldsUpdate, ['password']);
        $this->service =  new userService();
    }
 
    public function login(array $post): bool {
        $user = $this->service->login($post['login'], $post['password']);
        if (!$user) return false;
            $_SESSION['userId'] = $user['numUtilisateur'];
            $_SESSION['role']   = $user['role'];
        return true;
    }

    public function verifyDataCreate(array $dataRole): bool
    {
        foreach ($this->requiredFieldsCreate as $field) {
            if (empty($dataRole[$field])) {
                return false;
            }
        }
        return true;
    }

    public function loginExist(string $login) : bool{
        return  $this->service->loginExist($login);
    }

    public function createUser(array $data): bool|string {
        if($this->loginExist($data['login'])){return "Ce nom d'utilisateur existe déja";}
        if(!$this->verifyDataCreate($data)){return false;}

        $validation = PasswordManager::validate($data['password'] ?? '');
        if (!$validation['valid']) {
            return implode('; ', $validation['errors']);
        }

        $hash = PasswordManager::hash($data['password']);
        $data['password'] = $hash;
        $result = $this->service->createUser($data);
        return $result;
    }  

    public function getDataUser(string $role, int $userId): array {
        requireLogin();
        return  $this->service->getDataUser($role,$userId);
    }

    public function verifyDataProfil(string $role,int $userId, array $data): bool
    {
        if(empty($userId)){return false;}
        foreach ($this->requiredFieldsUpdate as $field) {
            if (empty($data[$field])) {
                return false;
            }
        }
        return true;
    }

    public function verifyDataProfilRole(string $role, array $dataRole): bool
    {
        $userRole = UserRole::fromString($role);

        if ($userRole === null) return false;

        $requiredFields = $userRole->getRequiredFieldsCreate();
        if (empty($requiredFields)) return true;
        
        foreach ($requiredFields as $field => $config) {
            if (empty($dataRole[$field])) return false;
        }
        return true;
    }

    public function updateUserProfil(string $role,int $userId, array $data, array $dataRole): bool|string {
        requireLogin();
        if ($this->verifyDataProfil($role, $userId, $data)) {
            $result = $this->service->updateUserProfil($role,$userId,$data,$dataRole);
            return $result;
        }
        return 'Une erreur est survenu (Données manquante)';
    }

    public function getListUser(): array {
        requireLogin();
        return $this->service->getListUser();
    }

    public function getListUserByRole(string $role): array {
        requireLogin();
        return $this->service->getListUserByRole($role);
    }
}
