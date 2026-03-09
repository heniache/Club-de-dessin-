<?php
enum saison: string {
    case PRINTEMPS = 'Printemps';
    case ETE = 'Ete';
    case AUTOMNE = 'Automne';
    case HIVER = 'Hiver';

    public function getSaison(string $lastSaison): string
    {
        return match($this) {
            self::PRINTEMPS   => 'Ete',
            self::ETE    => 'Automne',
            self::AUTOMNE => 'Hiver',
            self::HIVER => 'Printemps',
        };
    }

}