<?php
/**
 * ELEVATE By IBN - LLM configuration.
 *
 * API keys are read from environment variables. Never hardcode secrets.
 * Copy .env.example to .env and fill in your values.
 */

if (!function_exists('llm_config')) {
    function llm_config(): array
    {
        return [
            'provider' => getenv('ELEVATE_LLM_PROVIDER') ?: 'local',
            'openai' => [
                'api_key' => getenv('OPENAI_API_KEY') ?: '',
                'api_base' => getenv('OPENAI_API_BASE') ?: 'https://api.openai.com/v1',
                'model' => getenv('OPENAI_MODEL') ?: 'gpt-4o-mini',
                'max_tokens' => (int) (getenv('OPENAI_MAX_TOKENS') ?: 1000),
                'temperature' => (float) (getenv('OPENAI_TEMPERATURE') ?: 0.7),
            ],
            'anthropic' => [
                'api_key' => getenv('ANTHROPIC_API_KEY') ?: '',
                'api_base' => getenv('ANTHROPIC_API_BASE') ?: 'https://api.anthropic.com/v1',
                'model' => getenv('ANTHROPIC_MODEL') ?: 'claude-3-haiku-20240307',
                'max_tokens' => (int) (getenv('ANTHROPIC_MAX_TOKENS') ?: 1000),
                'temperature' => (float) (getenv('ANTHROPIC_TEMPERATURE') ?: 0.7),
            ],
            'local' => [
                'api_base' => getenv('LOCAL_LLM_API_BASE') ?: 'http://localhost:11434/v1',
                'model' => getenv('LOCAL_LLM_MODEL') ?: 'llama3.2',
                'max_tokens' => (int) (getenv('LOCAL_LLM_MAX_TOKENS') ?: 1000),
                'temperature' => (float) (getenv('LOCAL_LLM_TEMPERATURE') ?: 0.7),
            ],
            'context' => [
                'max_messages' => (int) (getenv('ELEVATE_CHAT_MAX_MESSAGES') ?: 20),
                'system_prompt_fr' => null,
                'system_prompt_en' => null,
            ],
        ];
    }
}
