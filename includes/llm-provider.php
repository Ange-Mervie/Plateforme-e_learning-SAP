<?php
/**
 * ELEVATE By IBN - Abstract LLM provider.
 *
 * Defines the contract for all LLM providers (OpenAI, Anthropic, local).
 */

if (!interface_exists('ElevateLlmProviderInterface')) {
    interface ElevateLlmProviderInterface
    {
        public function isAvailable(): bool;
        public function chat(array $messages, array $options = []): array;
        public function getName(): string;
    }
}

if (!class_exists('ElevateLlmResponse')) {
    class ElevateLlmResponse
    {
        public string $content;
        public string $provider;
        public string $model;
        public int $tokensUsed = 0;
        public float $responseTimeMs = 0.0;
        public bool $success = true;
        public ?string $error = null;

        public function __construct(array $data = [])
        {
            $this->content = $data['content'] ?? '';
            $this->provider = $data['provider'] ?? '';
            $this->model = $data['model'] ?? '';
            $this->tokensUsed = $data['tokensUsed'] ?? 0;
            $this->responseTimeMs = $data['responseTimeMs'] ?? 0.0;
            $this->success = $data['success'] ?? true;
            $this->error = $data['error'] ?? null;
        }
    }
}

if (!class_exists('ElevateLlmError')) {
    class ElevateLlmError extends Exception {}
}
