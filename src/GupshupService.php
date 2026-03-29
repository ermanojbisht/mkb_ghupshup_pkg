<?php

namespace Mkb\Ghupshup;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GupshupService
{
    protected string $baseUrl;
    protected string $userId;
    protected string $password;
    protected string $driver;
    protected ?string $logChannel;

    public function __construct()
    {
        $this->baseUrl    = config('gupshup.base_url', '');
        $this->userId     = config('gupshup.userid', '');
        $this->password   = config('gupshup.password', '');
        $this->driver     = config('gupshup.driver', 'gupshup');
        $this->logChannel = config('gupshup.log_channel');

        Log::info('[Gupshup] Service initialized', ['driver' => $this->driver]);
    }

    /**
     * Send a raw text message.
     *
     * @param  string $recipient Mobile number (with country code)
     * @param  string $message   The raw text message.
     * @return bool
     */
    public function send(string $recipient, string $message): bool
    {
        if ($this->driver === 'log') {
            $logMessage = "[Gupshup-LOG] To: {$recipient}, Message: {$message}";
            if ($this->logChannel) {
                Log::channel($this->logChannel)->info($logMessage);
            } else {
                Log::info($logMessage);
            }
            return true;
        }

        if (empty($this->baseUrl) || empty($this->userId) || empty($this->password)) {
            Log::error('[Gupshup] Service not configured properly. Check your config/gupshup.php file and .env variables.');
            return false;
        }

        $payload = [
            'method'   => 'SendMessage',
            'send_to'  => $recipient,
            'v'        => '1.1',
            'format'   => 'json',
            'msg_type' => 'TEXT',
        ];

        $url = $this->buildRequestUrl($payload, $message);

        return $this->executeRequest($url, $recipient);
    }

    /**
     * Send a message using a template.
     *
     * @param  string $recipient Mobile number (with country code)
     * @param  string $template  Message template with placeholders like {{1}}, {{2}}
     * @param  array  $variables Array of values to replace in the template.
     * @return bool
     */
    public function sendTemplate(string $recipient, string $template, array $variables = []): bool
    {
        $message = $this->replaceTemplateVariables($template, $variables);
        return $this->send($recipient, $message);
    }

    /**
     * Replace template placeholders with actual values.
     */
    protected function replaceTemplateVariables(string $template, array $variables): string
    {
        foreach ($variables as $index => $value) {
            $template = str_replace('{{' . ($index + 1) . '}}', $value, $template);
        }
        return $template;
    }

    /**
     * Build the final request URL.
     */
    protected function buildRequestUrl(array $payload, string $msg): string
    {
        $query = http_build_query($payload, '', '&', PHP_QUERY_RFC3986);
        return $this->baseUrl
            . '?userid=' . $this->userId
            . '&password=' . $this->password
            . '&msg=' . rawurlencode($msg)
            . '&' . $query;
    }

    /**
     * Execute the GET request and handle logging.
     */
    protected function executeRequest(string $url, string $recipient): bool
    {
        try {
            $response = Http::withHeaders(['Content-Type' => 'application/json'])->get($url);

            if ($response->successful() && str_contains(strtolower($response->body()), 'success')) {
                Log::info("[Gupshup] Message sent successfully to {$recipient}");
                return true;
            }

            Log::error("[Gupshup] Failed to send message to {$recipient}", [
                'status'   => $response->status(),
                'response' => $response->body(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('[Gupshup] Exception while sending message', [
                'recipient' => $recipient,
                'error'     => $e->getMessage(),
            ]);
            return false;
        }
    }
}
