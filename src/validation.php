<?php
function ValiderExemplaire(
    string $idArme,
    string $idFinition,
    string $floatValeur,
    string $patternSeed,
    string $nametag
): array {
    $erreurs = [];

    if (!ctype_digit($idArme)) {
        $erreurs[] = "Choisis une arme.";
    }
    if (!ctype_digit($idFinition)) {
        $erreurs[] = "Choisis une finition.";
    }
    if (!is_numeric($floatValeur) || $floatValeur < 0 || $floatValeur > 1) {
        $erreurs[] = "Le float doit être entre 0 et 1.";
    }
    if (!ctype_digit($patternSeed) || $patternSeed > 1000) {
        $erreurs[] = "Le pattern seed doit être un nombre entre 0 et 1000.";
    }
    if (mb_strlen($nametag) > 30) {
        $erreurs[] = "Le nametag est trop long (30 caractères max).";
    }

    return $erreurs;
}
