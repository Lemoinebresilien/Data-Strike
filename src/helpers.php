<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

//fonction qui retourn la qualité en fonction du float
function usure(float $float): string
{
    if ($float < 0.07) return 'Factory New';
    if ($float < 0.15) return 'Minimal Wear';
    if ($float < 0.38) return 'Field-Tested';
    if ($float < 0.45) return 'Well-Worn';
    return 'Battle-Scarred';
}