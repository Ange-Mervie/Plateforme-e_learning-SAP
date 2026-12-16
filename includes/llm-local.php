<?php
/**
 * ELEVATE By IBN - Local LLM provider (Ollama-compatible API).
 * Uses file_get_contents with stream context (no curl dependency).
 */

if (!class_exists('ElevateLlmLocal')) {
    class ElevateLlmLocal implements ElevateLlmProviderInterface
    {
        private array $config;

        public function __construct(array $config)
        {
            $this->config = $config;
        }

        public function isAvailable(): bool
        {
            return !empty($this->config['api_base']);
        }

        public function getName(): string
        {
            return 'Local LLM';
        }

        public function chat(array $messages, array $options = []): array
        {
            $startTime = microtime(true);

            if (!$this->isAvailable()) {
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'local',
                    'model' => $this->config['model'],
                    'error' => 'Local LLM endpoint not configured. Set LOCAL_LLM_API_BASE environment variable.',
                    'tokensUsed' => 0,
                    'responseTimeMs' => 0,
                ];
            }

            $apiUrl = rtrim($this->config['api_base'], '/') . '/chat/completions';
            $payload = [
                'model' => $this->config['model'],
                'messages' => $messages,
                'max_tokens' => $options['max_tokens'] ?? $this->config['max_tokens'],
                'temperature' => $options['temperature'] ?? $this->config['temperature'],
                'stream' => false,
            ];

            $jsonPayload = json_encode($payload);
            if ($jsonPayload === false) {
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'local',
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
                    ],
                    'content' => $jsonPayload,
                    'timeout' => 60,
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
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
                    'provider' => 'local',
                    'model' => $this->config['model'],
                    'error' => 'Local LLM error: ' . $errorMsg . '. Ensure Ollama or compatible server is running at ' . $this->config['api_base'],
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
                    'provider' => 'local',
                    'model' => $this->config['model'],
                    'error' => 'Local LLM error: ' . $errorMsg,
                    'tokensUsed' => 0,
                    'responseTimeMs' => (int) $responseTimeMs,
                ];
            }

            $data = json_decode($response, true);
            if (!$data || !isset($data['choices'][0]['message']['content'])) {
                return [
                    'success' => false,
                    'content' => '',
                    'provider' => 'local',
                    'model' => $this->config['model'],
                    'error' => 'Invalid local LLM response format.',
                    'tokensUsed' => 0,
                    'responseTimeMs' => (int) $responseTimeMs,
                ];
            }

            return [
                'success' => true,
                'content' => $data['choices'][0]['message']['content'] ?? '',
                'provider' => 'local',
                'model' => $data['model'] ?? $this->config['model'],
                'tokensUsed' => $data['usage']['total_tokens'] ?? 0,
                'error' => null,
                'responseTimeMs' => (int) $responseTimeMs,
            ];
        }
    }
}
