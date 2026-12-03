<?php
function e(string $valeur): string {
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

function appelerApi(string $methode, string $url, ?array $donnees = null, array $entetes = []): array {
    $curl = curl_init();
    $options = [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $methode,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => array_merge(['Content-Type: application/json'], $entetes),
    ];

    if ($donnees !== null) {
        $options[CURLOPT_POSTFIELDS] = json_encode($donnees, JSON_UNESCAPED_UNICODE);
    }

    curl_setopt_array($curl, $options);
    $reponse = curl_exec($curl);

    if ($reponse === false) {
        return ['code' => 0, 'donnees' => null, 'erreur' => curl_error($curl)];
    }

    return [
        'code' => curl_getinfo($curl, CURLINFO_HTTP_CODE),
        'donnees' => json_decode($reponse, true),
        'erreur' => null,
    ];
}