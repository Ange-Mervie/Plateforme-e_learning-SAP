<?php
/**
 * ELEVATE By IBN - Anthropic LLM provider.
 * Uses file_get_contents with stream context (no curl dependency).
 */

if (!class_exists('ElevateLlmAnthropic')) {
    class ElevateLlmAnthropic implements ElevateLlmProviderInterface
    {
        private array $config;

        public function __construct(array $config)
        {
            $this->config = $config;
        }

        public function isAvailable(): bool
        {
            return !empty($this->config['api_key']);
        }

        public function getName(): string
        {
            return 'Anthropic';
        }

        public function chat(array $messages, array $options = []): array
        {
            $startTime = microtime(true);

            if (!$this->isAvailable()) {
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'anthropic',
                    'model' => $this->config['model'],
                    'error' => 'Anthropic API key not configured. Set ANTHROPIC_API_KEY environment variable.',
                    'tokensUsed' => 0,
                    'responseTimeMs' => 0,
                ];
            }

            // Separate system message from conversation messages
            $systemMessage = '';
            $conversationMessages = [];
            foreach ($messages as $msg) {
                if ($msg['role'] === 'system') {
                    $systemMessage = $msg['content'] ?? '';
                } else {
                    $conversationMessages[] = $msg;
                }
            }

            $apiUrl = rtrim($this->config['api_base'], '/') . '/messages';
            $payload = [
                'model' => $this->config['model'],
                'max_tokens' => $options['max_tokens'] ?? $this->config['max_tokens'],
                'temperature' => $options['temperature'] ?? $this->config['temperature'],
                'system' => $systemMessage,
                'messages' => $conversationMessages,
            ];

            $jsonPayload = json_encode($payload);
            if ($jsonPayload === false) {
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'anthropic',
                    'model' => $this->config['model'],
                    'error' => 'Failed to encode request payload.',
                    'tokensUsed' => 0,
                    'responseTimeMs' => (int) ((microtime(true) - $startTime) * 1000),
                ];
            }

            $opts = [
                'http' => [
                    'method' => 'POST',
                    'header' => [
                        'Content-Type: application/json',
                        'x-api-key: ' . $this->config['api_key'],
                        'anthropic-version: 2023-06-01',
                    ],
                    'content' => $jsonPayload,
                    'timeout' => 30,
                ],
                'ssl' => [
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                ],
            ];

            $context = stream_context_create($opts);
            $response = @file_get_contents($apiUrl, false, $context);
            $responseTimeMs = (microtime(true) - $startTime) * 1000;

            $httpCode = 0;
            foreach ($http_response_header ?? [] as $header) {
                if (stripos($header, 'HTTP/') === 0) {
                    preg_match('/HTTP\/[\d.]+ (\d+)/', $header, $matches);
                    if (isset($matches[1])) {
                        $httpCode = (int) $matches[1];
                    }
                }
            }

            if ($response === false) {
                $error = error_get_last();
                $errorMsg = $error['message'] ?? 'Unknown error';
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'anthropic',
                    'model' => $this->config['model'],
                    'error' => 'Anthropic request failed: ' . $errorMsg,
                    'tokensUsed' => 0,
                    'responseTimeMs' => (int) $responseTimeMs,
                ];
            }

            if ($httpCode !== 200) {
                $decoded = json_decode($response, true);
                $errorMsg = $decoded['error']['message'] ?? 'HTTP ' . $httpCode;
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'anthropic',
                    'model' => $this->config['model'],
                    'error' => 'Anthropic error: ' . $errorMsg,
                    'tokensUsed' => 0,
                    'responseTimeMs' => (int) $responseTimeMs,
                ];
            }

            $data = json_decode($response, true);
            if (!$data || !isset($data['content'][0]['text'])) {
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'anthropic',
                    'model' => $this->config['model'],
                    'error' => 'Invalid Anthropic response format.',
                    'tokensUsed' => 0,
                    'responseTimeMs' => (int) $responseTimeMs,
                ];
            }

            $text = '';
            foreach ($data['content'] as $block) {
                if ($block['type'] === 'text') {
                    $text .= $block['text'];
                }
            }

            return [
                'success' => true,
                'content' => $text,
                'provider' => 'anthropic',
                'model' => $data['model'] ?? $this->config['model'],
                'tokensUsed' => ($data['usage']['input_tokens'] ?? 0) + ($data['usage']['output_tokens'] ?? 0),
                'error' => null,
                'responseTimeMs' => (int) $responseTimeMs,
            ];
        }
    }
}
