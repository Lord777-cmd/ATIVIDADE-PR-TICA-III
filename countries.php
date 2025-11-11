<?php
function fetchCountryInfo(string $countryName): array {
    $endpoint = "https://restcountries.com/v3.1/name/" . urlencode($countryName);

    $json = @file_get_contents($endpoint);

    if (!$json) {
        return [null, "❌ País não encontrado ou erro na conexão."];
    }

    $parsed = json_decode($json, true);

    if (isset($parsed[0])) {
        return [$parsed[0], null];
    }

    return [null, "⚠️ Nenhum resultado encontrado para este nome."];
}
?>
