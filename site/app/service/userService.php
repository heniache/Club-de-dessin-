<?php
require_once __DIR__ .'/../enum/UserRole.php';
require_once __DIR__ . '/../database/databaseConnection.php';

class userService {
    private PDO $pdo;
    public function __construct() {
        $this->pdo = databaseConnection::getConnection();;
    }

    public function createUser(array $data): bool|string {
        $stmt = $this->pdo->prepare("INSERT INTO Utilisateur (nom, prenom, dateNaissance,adresse, login, password) VALUES (?,?,?,?,?,?)");
        return $stmt->execute([$data['nom'], $data['prenom'], $data['dateNaissance'], $data['adresse'], $data['login'],$data['password'] ]);
    }

    public function login(string $login, string $password): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE login = ?");
        $stmt->execute([$login]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) return false;

        require_once __DIR__ . '/../security/PasswordManager.php';
        if (!PasswordManager::verify($password, $data['password'])) return false;

        if (PasswordManager::needsRehash($data['password'])) {
            $newHash = PasswordManager::hash($password);
            $uStmt = $this->pdo->prepare("UPDATE Utilisateur SET password = ? WHERE numUtilisateur = ?");
            $uStmt->execute([$newHash, $data['numUtilisateur']]);
        }

        $data['role'] = $this->getUserRole($data['numUtilisateur']);
        if (!$data['role']) {
            $data['role'] = UserRole::SANS_ROLE->value;
        }
        return [
            'numUtilisateur' => $data['numUtilisateur'],
            'role'    => $data['role']
        ];
    }

    public function loginExist(string $login) : bool{
        $stmt = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE login = ?");
        $stmt->execute([$login]);
        return $stmt->rowCount() > 0;
    }

    private function getUserRole(int $userId): ?string {
        foreach (UserRole::cases() as $role) {
            if($role !== UserRole::SANS_ROLE){
                $tableName = $role->getTableName();
                $column = 'num' . $tableName;
                $stmt = $this->pdo->prepare("SELECT role FROM {$tableName} WHERE {$column} = ?");
                $stmt->execute([$userId]);
                if ($stmt->fetch()) {
                    return $role->value; 
                }
            }
        }
        return null;
    }

    private function userExist(int $userId, string $role): bool{
        $column = 'num' . $role;
        $sqlUser = "SELECT COUNT(*) AS cnt FROM {$role} WHERE {$column} = ?";
        $stmt = $this->pdo->prepare($sqlUser);
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    private function getDataUserRole(string $role, int $userId): array {
        if($role !== UserRole::SANS_ROLE->value ){
            $column = 'num' . $role;
            $sql = "SELECT * FROM {$role} WHERE {$column} = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return [];
    }

    public function updateUserProfil(string $role, int $userId, array $data,array $dataRole): bool|string {
        $stmt = $this->pdo->prepare("Update Utilisateur SET nom = ?, prenom = ?,  adresse = ?, login = ? where numUtilisateur = ?");
        $repUpdate = $stmt->execute([$data['nom'], $data['prenom'], $data['adresse'], $data['login'], $userId]);
        $repUpdateRole = true;
        if (!empty($dataRole)) {
            $repUpdateRole = $this->updateUserRole($role, $userId, $dataRole);
        }
        return ($repUpdate && $repUpdateRole);
        
    }

    public function updateUserRole(string $role, int $userId, array $data): bool
    {
        $primaryKey = 'num' . $role;
        $setParts = [];
        $values = [];
        foreach ($data as $column => $value) {
            $setParts[] = "{$column} = ?";
            $values[] = $value;
        }

        $values[] = $userId;
        $setClause = implode(', ', $setParts);
        $sql = "UPDATE {$role} SET {$setClause} WHERE {$primaryKey} = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }

    public function getDataUser(string $role,int $userId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM Utilisateur WHERE numUtilisateur = ?");
        $stmt->execute([$userId]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        return array_merge($userData,$this->getDataUserRole($role, $userId));
    }

    public function getListUser(){
        $stmt = $this->pdo->prepare("SELECT
                                        u.nom,
                                        u.prenom,
                                        u.dateNaissance,
                                        u.adresse,
                                        u.numClub,
                                        cl.nomClub,
                                        a.role       AS role,
                                        a.dateDebut  AS dateDebut,
                                        NULL         AS specialite,
                                        NULL         AS prime
                                    FROM Utilisateur u
                                    JOIN Club cl            ON cl.numClub = u.numClub
                                    JOIN Administrateur a   ON a.numAdministrateur = u.numUtilisateur

                                    UNION ALL
                                    SELECT
                                        u.nom,
                                        u.prenom,
                                        u.dateNaissance,
                                        u.adresse,
                                        u.numClub,
                                        cl.nomClub,
                                        d.role,
                                        d.dateDebut,
                                        NULL,
                                        NULL
                                    FROM Utilisateur u
                                    JOIN Club cl         ON cl.numClub = u.numClub
                                    JOIN Directeur d     ON d.numDirecteur = u.numUtilisateur

                                    UNION ALL
                                    SELECT
                                        u.nom,
                                        u.prenom,
                                        u.dateNaissance,
                                        u.adresse,
                                        u.numClub,
                                        cl.nomClub,
                                        e.role,
                                        NULL,
                                        e.specialite,
                                        NULL
                                    FROM Utilisateur u
                                    JOIN Club cl       ON cl.numClub = u.numClub
                                    JOIN Evaluateur e  ON e.numEvaluateur = u.numUtilisateur

                                    UNION ALL
                                    SELECT
                                        u.nom,
                                        u.prenom,
                                        u.dateNaissance,
                                        u.adresse,
                                        u.numClub,
                                        cl.nomClub,
                                        c.role,
                                        NULL,
                                        NULL,
                                        NULL
                                    FROM Utilisateur u
                                    JOIN Club cl        ON cl.numClub = u.numClub
                                    JOIN Competiteur c  ON c.numCompetiteur = u.numUtilisateur

                                    UNION ALL
                                    SELECT
                                        u.nom,
                                        u.prenom,
                                        u.dateNaissance,
                                        u.adresse,
                                        u.numClub,
                                        cl.nomClub,
                                        p.role,
                                        NULL,
                                        NULL,
                                        p.prime
                                    FROM Utilisateur u
                                    JOIN Club cl       ON cl.numClub = u.numClub
                                    JOIN President p   ON p.numPresident = u.numUtilisateur;
                                    ");
        $stmt->execute();
        $userData = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        return $userData;
    }

     public function getListUserByRole(string $role){
        $primaryKey = 'num' . $role;
        $stmt = $this->pdo->prepare("SELECT numUtilisateur, nom, prenom  FROM Utilisateur u inner join {$role} r on u.numUtilisateur = r.{$primaryKey}");
        $stmt->execute();
        $userData = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        return $userData;
    }
}

