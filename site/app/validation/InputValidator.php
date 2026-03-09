<?php
class InputValidator {
    public static function sanitizeString(string $input, int $maxLength = 255): string {
        return substr(trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8')), 0, $maxLength);
    }

    public static function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validateDate(string $date): bool {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    public static function sanitizeInt($input): ?int {
        $filtered = filter_var($input, FILTER_VALIDATE_INT);
        return $filtered !== false ? $filtered : null;
    }

    public static function validateData(array $data, array $rules): array {
        $errors = [];
        foreach ($rules as $field => $rule) {
            if (!empty($rule['required']) && (!isset($data[$field]) || trim((string)$data[$field]) === '')) {
                $errors[$field] = ucfirst($field) . ' est requis';
                continue;
            }
            if (!isset($data[$field])) continue;
            switch ($rule['type'] ?? 'string') {
                case 'email':
                    if (!self::validateEmail($data[$field])) $errors[$field] = 'Email invalide';
                    break;
                case 'date':
                    if (!self::validateDate($data[$field])) $errors[$field] = 'Date invalide (YYYY-MM-DD)';
                    break;
                case 'int':
                    if (self::sanitizeInt($data[$field]) === null) $errors[$field] = 'Doit être un entier';
                    break;
            }
        }
        return $errors;
    }
}
