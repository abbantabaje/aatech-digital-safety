<?php
/**
 * Google Gemini provider (generateContent contract).
 *
 * @package AATech\AI
 * @license MIT
 */

declare(strict_types=1);

namespace AATech\AI;

final class GeminiProvider implements AiProviderInterface
{
    /** @param array<string,mixed> $config */
    public function __construct(private array $config)
    {
    }

    public function name(): string
    {
        return 'gemini';
    }

    public function model(): string
    {
        return (string) $this->config['model'];
    }

    public function isConfigured(): bool
    {
        return !empty($this->config['api_key']) && !empty($this->config['base_url']);
    }

    public function analyze(string $message, string $lang): AiResult
    {
        if (!$this->isConfigured()) {
            return AiResult::unavailable('AI provider is not fully configured (missing API key).', $this->name(), $this->model());
        }

        $url = sprintf(
            '%s/models/%s:generateContent?key=%s',
            $this->config['base_url'],
            rawurlencode((string) $this->config['model']),
            rawurlencode((string) $this->config['api_key'])
        );

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => Prompt::system($lang)]],
            ],
            'contents' => [
                ['role' => 'user', 'parts' => [['text' => Prompt::user($message, $lang)]]],
            ],
            'generationConfig' => [
                'temperature'      => (float) ($this->config['temperature'] ?? 0.2),
                'maxOutputTokens'  => (int) ($this->config['max_tokens'] ?? 900),
                'responseMimeType' => 'application/json',
            ],
        ];

        $response = Http::postJson($url, [], $payload, (int) ($this->config['timeout'] ?? 25));

        if ($response['error'] !== null) {
            return AiResult::unavailable('AI request failed: ' . $response['error'], $this->name(), $this->model());
        }

        $decoded = json_decode($response['body'], true);
        if (!is_array($decoded)) {
            return AiResult::unavailable(
                'AI returned a non-JSON response (HTTP ' . $response['status'] . '): ' . Http::snippet($response['body']),
                $this->name(),
                $this->model()
            );
        }

        if ($response['status'] >= 400) {
            $apiMessage = $decoded['error']['message'] ?? Http::snippet($response['body']);
            return AiResult::unavailable(
                'AI provider error (HTTP ' . $response['status'] . '): ' . $apiMessage,
                $this->name(),
                $this->model()
            );
        }

        $content = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if (!is_string($content) || trim($content) === '') {
            return AiResult::unavailable('AI returned an empty response.', $this->name(), $this->model());
        }

        $json = Prompt::extractJson($content);
        if ($json === null) {
            return AiResult::unavailable('AI response could not be parsed as JSON.', $this->name(), $this->model());
        }

        return AiResponseMapper::map($json, $this->name(), $this->model(), $response['latency_ms'], $content);
    }
}
