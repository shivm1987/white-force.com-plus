<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * White Force Manager WhatsApp API (v1) client.
 * Returns ['ok' => bool, 'http' => int, 'data' => array] from every call.
 */
class WfWhatsapp
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $apiSecret;
    protected ?string $configId;
    protected string $sourceApp;
    protected int $timeout;

    public function __construct(array $config = [])
    {
        $config = array_merge(config('services.wf_whatsapp', []), $config);

        $this->baseUrl   = rtrim($config['base_url'] ?? 'https://wfadmanager.astro-buddy.in/api/v1', '/');
        $this->apiKey    = (string) ($config['api_key'] ?? '');
        $this->apiSecret = (string) ($config['api_secret'] ?? '');
        $this->configId  = !empty($config['config_id']) ? (string) $config['config_id'] : null;
        $this->sourceApp = 'franchise-onrole';
        $this->timeout   = (int) ($config['timeout'] ?? 30);
    }

    /* ---------------- Sending ---------------- */

    /**
     * Send a template message.
     * $body: ['name' => 'Amit', 'phone' => '98...'] for a NAMED template ({{ name }}),
     *        ['Amit', 'Sales Executive'] for a POSITIONAL template ({{ 1 }}, {{ 2 }}), in order.
     */
    public function sendTemplate(
        string $to,
        string $template,
        string $language = 'en',
        array $body = [],
        ?string $headerImage = null,
        array $tracking = [],
        array $extraComponents = []
    ): array {
        $components = [];

        if ($headerImage) {
            $components[] = ['type' => 'header', 'parameters' => [
                ['type' => 'image', 'image' => ['link' => $headerImage]],
            ]];
        }

        if ($body) {
            $named = array_keys($body) !== range(0, count($body) - 1);
            $params = [];
            foreach ($body as $key => $value) {
                $param = ['type' => 'text', 'text' => self::cleanParam($value)];
                if ($named) {
                    $param['parameter_name'] = (string) $key;
                }
                $params[] = $param;
            }
            $components[] = ['type' => 'body', 'parameters' => $params];
        }

        $components = array_merge($components, $extraComponents);
        $tpl = ['name' => $template, 'language' => ['code' => $language]];
        if ($components) {
            $tpl['components'] = $components;
        }

        return $this->sendMessage(['to' => self::number($to), 'type' => 'template', 'template' => $tpl], $tracking);
    }

    /** Free-form text. Meta delivers it only within 24 hours of the customer's last message. */
    public function sendText(string $to, string $text, array $tracking = []): array
    {
        return $this->sendMessage([
            'to'   => self::number($to),
            'type' => 'text',
            'text' => ['preview_url' => false, 'body' => $text],
        ], $tracking);
    }

    /** Send any WhatsApp Cloud API message body. */
    public function sendMessage(array $payload, array $tracking = []): array
    {
        try {
            return $this->dispatch($this->messageRequest($payload, $tracking));
        } catch (Throwable $e) {
            Log::error('WF WhatsApp send failed: ' . $e->getMessage(), [
                'to' => $payload['to'] ?? null,
                'template' => $payload['template']['name'] ?? null,
            ]);
            return $this->parse($e);
        }
    }

    /**
     * Send many messages concurrently.
     * $messages = [key => ['payload' => [...Cloud API body...], 'tracking' => [...]]]
     * Returns [key => result]. The key allows 120 requests per minute.
     */
    public function sendBulk(array $messages, int $concurrency = 10): array
    {
        $results = [];

        foreach (array_chunk($messages, max(1, $concurrency), true) as $chunk) {
            $prepared = [];
            foreach ($chunk as $key => $msg) {
                try {
                    // Each request is signed separately: own timestamp and nonce
                    $prepared[$key] = $this->messageRequest($msg['payload'], $msg['tracking'] ?? []);
                } catch (Throwable $e) {
                    $results[$key] = $this->parse($e);
                }
            }
            if (!$prepared) {
                continue;
            }

            $responses = Http::pool(function (Pool $pool) use ($prepared) {
                foreach ($prepared as $key => $req) {
                    $pool->as((string) $key)
                        ->withHeaders($req['headers'])
                        ->timeout($this->timeout)
                        ->withBody($req['body'], 'application/json')
                        ->post($req['url']);
                }
            });

            foreach ($prepared as $key => $req) {
                $results[$key] = $this->parse($responses[(string) $key] ?? null);
            }
        }

        return $results;
    }

    /* ---------------- Reading ---------------- */

    /** WhatsApp numbers this key may use. */
    public function numbers(): array
    {
        return $this->get('whatsapp/numbers');
    }

    /** Templates of the configured number, e.g. ['fields' => 'name,status,language', 'limit' => 100]. */
    public function templates(array $query = ['limit' => 100]): array
    {
        return $this->get('whatsapp/' . rawurlencode($this->requireConfigId()) . '/graph/waba/message_templates', $query);
    }

    public function get(string $path, array $query = []): array
    {
        if ($query) {
            $path .= '?' . str_replace('%2C', ',', http_build_query($query, '', '&', PHP_QUERY_RFC3986));
        }
        return $this->call('GET', $path);
    }

    public function post(string $path, array $payload): array
    {
        return $this->call('POST', $path, $payload);
    }

    public function call(string $method, string $path, ?array $payload = null): array
    {
        try {
            return $this->dispatch($this->prepare($method, $path, $payload));
        } catch (Throwable $e) {
            Log::error('WF WhatsApp call failed: ' . $e->getMessage(), ['path' => $path]);
            return $this->parse($e);
        }
    }

    /* ---------------- Signing ---------------- */

    /** Signed request for POST .../graph/phone/messages. */
    public function messageRequest(array $payload, array $tracking = []): array
    {
        $payload['messaging_product'] = 'whatsapp';
        $payload['wf_tracking'] = $this->tracking($tracking);

        return $this->prepare('POST', 'whatsapp/' . rawurlencode($this->requireConfigId()) . '/graph/phone/messages', $payload);
    }

    /**
     * stringToSign = TIMESTAMP \n NONCE \n METHOD \n PATH_WITH_QUERY \n SHA256_HEX(BODY)
     * $path is relative to the base URL, e.g. 'whatsapp/numbers'.
     */
    public function prepare(string $method, string $path, ?array $payload = null): array
    {
        if ($this->apiKey === '' || $this->apiSecret === '') {
            throw new RuntimeException('WF WhatsApp: set WF_WHATSAPP_API_KEY and WF_WHATSAPP_API_SECRET');
        }

        $method = strtoupper($method);
        $path = ltrim($path, '/');
        $pathWithQuery = rtrim((string) parse_url($this->baseUrl, PHP_URL_PATH), '/') . '/' . $path;

        $body = $payload === null ? '' : json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
        );

        $timestamp = (string) time();
        $nonce = bin2hex(random_bytes(16));
        $signature = hash_hmac(
            'sha256',
            $timestamp . "\n" . $nonce . "\n" . $method . "\n" . $pathWithQuery . "\n" . hash('sha256', $body),
            $this->apiSecret
        );

        $headers = [
            'X-WF-Key'       => $this->apiKey,
            'X-WF-Timestamp' => $timestamp,
            'X-WF-Nonce'     => $nonce,
            'X-WF-Signature' => $signature,
            'Accept'         => 'application/json',
        ];

        return ['method' => $method, 'url' => $this->baseUrl . '/' . $path, 'headers' => $headers, 'body' => $body];
    }

    protected function dispatch(array $req): array
    {
        $http = Http::withHeaders($req['headers'])->timeout($this->timeout);

        // withBody() sends the exact bytes that were signed. post($url, $array) would re-encode them.
        $response = $req['method'] === 'GET'
            ? $http->get($req['url'])
            : $http->withBody($req['body'], 'application/json')->post($req['url']);

        return $this->parse($response);
    }

    /* ---------------- Helpers ---------------- */

    public function parse($response): array
    {
        if (!$response instanceof Response) {
            $message = $response instanceof Throwable ? $response->getMessage() : 'No response from WF WhatsApp API';
            return ['ok' => false, 'http' => 0, 'data' => ['error' => ['code' => 'client_error', 'message' => $message]]];
        }

        $json = $response->json();
        if ($response->successful() && is_array($json) && ($json['success'] ?? false) === true) {
            return ['ok' => true, 'http' => $response->status(), 'data' => $json['data'] ?? []];
        }

        $error = (is_array($json) && is_array($json['error'] ?? null))
            ? $json['error']
            : ['code' => 'http_' . $response->status(), 'message' => mb_substr((string) $response->body(), 0, 500)];

        Log::warning('WF WhatsApp API error', ['http' => $response->status(), 'error' => $error]);

        return ['ok' => false, 'http' => $response->status(), 'data' => ['error' => $error]];
    }

    /** Clean wf_tracking: known keys only, strings, valid source_app. */
    protected function tracking(array $tracking): array
    {
        $out = [];
        foreach (['source_app', 'source_user_id', 'source_user_name', 'reference_id', 'recipient_name'] as $key) {
            if (isset($tracking[$key]) && trim((string) $tracking[$key]) !== '') {
                $out[$key] = mb_substr(trim((string) $tracking[$key]), 0, 191);
            }
        }
        $app = preg_replace('/[^A-Za-z0-9_.\-]/', '_', $out['source_app'] ?? $this->sourceApp);
        $out['source_app'] = substr($app, 0, 50) ?: 'laravel_app';

        return $out;
    }

    protected function requireConfigId(): string
    {
        if (!$this->configId) {
            throw new RuntimeException('WF WhatsApp: set WF_WHATSAPP_CONFIG_ID (php artisan wf-whatsapp:check)');
        }
        return $this->configId;
    }

    /** Indian mobile to 91XXXXXXXXXX. Change the country code for other countries. */
    public static function number($mobile, string $countryCode = '91'): string
    {
        $digits = preg_replace('/\D/', '', (string) $mobile);
        return strlen($digits) >= 10 ? $countryCode . substr($digits, -10) : $digits;
    }

    /** Meta rejects empty parameters and parameters with new lines, tabs or 4+ spaces in a row. */
    public static function cleanParam($value): string
    {
        $text = preg_replace('/[\r\n\t]+/', ' ', (string) $value);
        $text = trim(preg_replace('/ {4,}/', '   ', $text));
        return $text === '' ? '-' : $text;
    }
}
