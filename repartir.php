<?php

declare(strict_types=1);

/**
 * Reparteix una quantitat entera entre clients segons uns pesos
 * (mètode del residu més gran).
 *
 * @param array<string, float> $pesos client => pes
 * @return array<string, int> client => unitats
 * @throws InvalidArgumentException si la suma dels pesos no és positiva
 */
function repartir(int $total, array $pesos): array
{
    if (empty($pesos) || $total <= 0) {
        return array_fill_keys(array_keys($pesos), 0);
    }

    $suma = array_sum($pesos); // normalitzar (0.33 * 3 = 0.99)

    if ($suma <= 0) {
        throw new InvalidArgumentException('La suma dels pesos ha de ser positiva');
    }

    $resultat = [];
    $decimals = [];

    foreach ($pesos as $client => $pes) {
        $exacte = $total * $pes / $suma;
        $resultat[$client] = (int) floor($exacte);
        $decimals[$client] = $exacte - $resultat[$client];
    }

    // les unitats que sobren van als clients amb la part decimal més gran
    $sobra = $total - array_sum($resultat);
    arsort($decimals); // ordenació estable a PHP 8+: en cas d'empat, es manté l'ordre original

    foreach (array_slice(array_keys($decimals), 0, $sobra) as $client) {
        $resultat[$client]++;
    }

    return $resultat;
}
