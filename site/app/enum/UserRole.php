<?php
enum UserRole: string {
    case ADMIN = 'Administrateur';
    case COMPETITEUR = 'Competiteur';
    case DIRECTEUR = 'Directeur';
    case PRESIDENT = 'President';
    case EVALUATEUR = 'Evaluateur';
    case SANS_ROLE = 'Sans-role';

    public function getTableName(): string {
        return ucfirst($this->value);
    }

    public static function fromString(string $role): ?self
    {
        return self::tryFrom($role);
    }

    public function getRequiredFieldsCreate(): array
    {
        return match ($this) {
            self::ADMIN => [
                'dateDebut' => [
                    'type' => 'date',
                    'required' => true,
                ],
            ],

            self::DIRECTEUR => [
                'dateDebut' => [
                    'type' => 'date',
                    'required' => true,
                ],
            ],

            self::COMPETITEUR => [
                'datePremiereParticipation' => [
                    'type' => 'date',
                    'required' => true,
                ],
            ],

            self::EVALUATEUR => [
                'specialite' => [
                    'type' => 'text',
                    'required' => true,
                ],
            ],

            self::PRESIDENT => [
                'prime' => [
                    'type' => 'number',
                    'step' => '0.01',
                    'required' => true,
                ],
            ],
        };
    }

    public function getRequiredFieldsUpdateProfils(): array
    {
        return match ($this) {
            self::EVALUATEUR => [
                'specialite',
            ],
            default => [],
        };
    }

    public function getRequiredFieldsUpdateProfilAffichage(): array
    {
        return match ($this) {
              self::ADMIN => [
                'dateDebut' => [
                    'type' => 'date',
                    'required' => true,
                    'disabled' => true,
                ],
            ],

            self::DIRECTEUR => [
                'dateDebut' => [
                    'type' => 'date',
                    'required' => true,
                    'disabled' => true,
                ],
            ],

            self::COMPETITEUR => [
                'datePremiereParticipation' => [
                    'type' => 'date',
                    'required' => true,
                    'disabled' => true,
                ],
            ],

            self::EVALUATEUR => [
                'specialite' => [
                    'type' => 'text',
                    'required' => true,
                    'disabled' => false,
                ],
            ],

            self::PRESIDENT => [
                'prime' => [
                    'type' => 'number',
                    'step' => '0.01',
                    'required' => true,
                    'disabled' => true,
                ],
            ],
            default => []
        };
    }
}
