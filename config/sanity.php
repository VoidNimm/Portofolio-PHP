<?php
// config/sanity.php

// --- Sanity.io API Configuration ---
$sanity_project_id = getenv('SANITY_PROJECT_ID') ?: 'your_project_id';
$sanity_dataset = getenv('SANITY_DATASET') ?: 'production';
$sanity_api_version = getenv('SANITY_API_VERSION') ?: 'v2021-10-21';
$sanity_use_cdn = getenv('SANITY_USE_CDN') ? (bool)getenv('SANITY_USE_CDN') : true;

/**
 * Constructs the Sanity API URL.
 * @return string The full URL to the Sanity query endpoint.
 */
function getSanityApiUrl() {
    global $sanity_project_id, $sanity_dataset, $sanity_api_version, $sanity_use_cdn;
    $subdomain = $sanity_use_cdn ? 'apicdn' : 'api';
    return "https://{$sanity_project_id}.{$subdomain}.sanity.io/{$sanity_api_version}/data/query/{$sanity_dataset}";
}

/**
 * Fetches data from the Sanity API using a GROQ query.
 *
 * @param string $query The GROQ query to execute.
 * @return array|null The decoded JSON response as an associative array, or null on failure.
 */
function fetchFromSanity(string $query): ?array {
    $url = getSanityApiUrl() . '?query=' . urlencode($query);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // 5 second timeout

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        // In production, you should log this error.
        // error_log('Sanity cURL Error: ' . curl_error($ch));
        curl_close($ch);
        return null;
    }

    curl_close($ch);

    if ($http_code !== 200) {
        // In production, log the status code and response.
        // error_log("Sanity API returned status code: {$http_code}. Response: {$response}");
        return null;
    }

    $data = json_decode($response, true);

    // The actual results are usually in a 'result' key
    return isset($data['result']) ? $data['result'] : null;
}

/**
 * A simple helper to get the URL for a Sanity image asset.
 *
 * @param array|null $imageAsset The image asset object from Sanity.
 * @return string|null The full image URL or null if asset is invalid.
 */
function getSanityImageUrl(?array $imageAsset): ?string {
    if (empty($imageAsset['asset']['_ref'])) {
        return null;
    }
    // _ref format: 'image-d1a3e6f-1200x800-jpg'
    $ref = $imageAsset['asset']['_ref'];
    $parts = explode('-', $ref);
    if (count($parts) !== 4) {
        return null;
    }
    $asset_id = $parts[1];
    $dimensions = $parts[2];
    $format = $parts[3];

    global $sanity_project_id, $sanity_dataset;
    return "https://cdn.sanity.io/images/{$sanity_project_id}/{$sanity_dataset}/{$asset_id}-{$dimensions}.{$format}";
}
