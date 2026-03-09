<?php
function convertirFormatDate(string $date, string $formatEntree, string $formatSortie): ?string
{
    $dateObj = DateTime::createFromFormat($formatEntree, $date);
    if (!$dateObj || $dateObj->format($formatEntree) !== $date) {
        return null;
    }
    return $dateObj->format($formatSortie);
}

function verifierFormatDate(string $date, string $format = 'Y-m-d'): bool
{
    $dateObj = DateTime::createFromFormat($format, $date);
    return $dateObj && $dateObj->format($format) === $date;
}

function verifierDeuxDates(string $date1, string $date2, string $format = 'Y-m-d'): bool
{
    if (!verifierFormatDate($date1, $format) || !verifierFormatDate($date2, $format)) {
        return false;
    }

    $d1 = new DateTime($date1);
    $d2 = new DateTime($date2);
    $dateActuelle = new DateTime('today');

    if ($d1 <= $dateActuelle || $d2 <= $dateActuelle) {
        return false;
    }

    if ($d1 >= $d2) {
        return false;
    }

    return true;
}
