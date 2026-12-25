<?php

namespace App\Services;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;

class GoogleIndexingService
{
    protected string $accessToken;

    public function __construct()
    {
        $this->accessToken = $this->fetchAccessToken();
    }

    protected function fetchAccessToken(): string
    {
        $keyPath = storage_path('app/google/service-account.json');
        $key     = json_decode(file_get_contents($keyPath), true);

        $now = time();
        $header  = base64url_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $payload = base64url_encode(json_encode([
            'iss'   => $key['client_email'],
            'scope' => 'https://www.googleapis.com/auth/indexing',
            'aud'   => 'https://oauth2.googleapis.com/token',
            'exp'   => $now + 3600,
            'iat'   => $now,
        ]));

        $signingInput = $header . '.' . $payload;
        openssl_sign($signingInput, $signature, $key['private_key'], 'SHA256');
        $jwt = $signingInput . '.' . base64url_encode($signature);

        $http = new GuzzleClient();
        $resp = $http->post('https://oauth2.googleapis.com/token', [
            'form_params' => [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion'  => $jwt,
            ],
        ]);

        $data = json_decode($resp->getBody()->getContents(), true);
        return $data['access_token'];
    }

    /**
     * @param  string  $url   Full public URL of the job posting page
     * @param  string  $type  URL_UPDATED | URL_DELETED
     * @return array          Raw response from Google
     */
    public function notify(string $url, string $type = 'URL_UPDATED'): array
    {
        try {
            $http = new GuzzleClient();
            $resp = $http->post(
                'https://indexing.googleapis.com/v3/urlNotifications:publish',
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $this->accessToken,
                        'Content-Type'  => 'application/json',
                    ],
                    'json' => [
                        'url'  => $url,
                        'type' => $type,
                    ],
                ]
            );

            return [
                'success'      => true,
                'status_code'  => $resp->getStatusCode(),
                'body'         => json_decode($resp->getBody()->getContents(), true),
            ];
        } catch (GuzzleException $e) {
            return [
                'success'     => false,
                'status_code' => $e->getCode(),
                'body'        => ['error' => $e->getMessage()],
            ];
        }
    }
}

// ---------------------------------------------------------------------------
// Helper — base64url encode (needed for JWT, not in PHP stdlib)
// Put this in a helpers.php or directly here as a global function
// ---------------------------------------------------------------------------
if (!function_exists('base64url_encode')) {
    function base64url_encode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
