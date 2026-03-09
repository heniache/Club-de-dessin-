<?php
enum etatConcours: string {
    case PASCOMMENCE = 'pas commence';
    case ENCOURS = 'en cours';
    case ATTENTE = 'attente';
    case RESULTAT = 'resultat';
    case EVALUE = 'evalue';

    public function label(): string
    {
        return match($this) {
            self::PASCOMMENCE   => 'Pas commencé',
            self::ATTENTE    => 'En attente',
            self::ENCOURS => 'En cours',
            self::RESULTAT => 'Résultat',
            self::EVALUE => 'Evalue', 
        };
    }

    public function jsValue(): string
    {
        return strtolower(str_replace('_', ' ', $this->value));
    }
}