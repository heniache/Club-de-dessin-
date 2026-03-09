<?php
class PasswordManager {
    public static function hash(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verify(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    public static function needsRehash(string $hash): bool {
        return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function validate(string $password): array {
        $errors = [];
        if (strlen($password) < 8) $errors[] = 'Le mot de passe doit avoir au moins 8 caractères';
        if (!preg_match('/[A-Z]/', $password)) $errors[] = 'Doit contenir une majuscule';
        if (!preg_match('/[a-z]/', $password)) $errors[] = 'Doit contenir une minuscule';
        if (!preg_match('/[0-9]/', $password)) $errors[] = 'Doit contenir un chiffre';
        if (!preg_match('/[!@#$%^&*()_+\-=[\]{};:\'"\\|,.<>\/?`~]/', $password)) $errors[] = 'Doit contenir un caractère spécial';
        return ['valid' => empty($errors), 'errors' => $errors];
    }
}
