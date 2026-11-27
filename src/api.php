<?php

function trouverSkinApi(string $nomArme, string $nomFinition): ?array
{
    $json = file_get_contents(BASE_PATH . '/data/skins.json');
    $skinsApi = json_decode($json, true);

    foreach ($skinsApi as $skin) {
        if ($skin['weapon']['name'] === $nomArme && $skin['pattern']['name'] === $nomFinition) {
            return $skin;
        }
    }

    return null;
}
