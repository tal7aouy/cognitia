<?php

namespace App\Support;

use Illuminate\Support\Str;
use InvalidArgumentException;
use Laravel\Ai\Enums\Lab;
use RuntimeException;

class AiProviders
{
    /** @var list<string> */
    protected const EMBEDDING_PROVIDER_ORDER = [
        'gemini',
        'openai',
        'mistral',
        'voyageai',
        'cohere',
        'jina',
        'openrouter',
    ];

    public static function chatLab(): Lab
    {
        $provider = config('cognitia.chat_provider', 'anthropic');

        if (! self::hasApiKey($provider)) {
            throw new RuntimeException(self::missingKeyMessage($provider, 'chat'));
        }

        return self::labFrom($provider);
    }

    public static function embeddingLab(): Lab
    {
        $configured = config('cognitia.embedding_provider');

        if ($configured) {
            if (self::hasApiKey($configured)) {
                return self::labFrom($configured);
            }

            throw new RuntimeException(self::missingKeyMessage($configured, 'embeddings'));
        }

        foreach (self::EMBEDDING_PROVIDER_ORDER as $provider) {
            if (self::hasApiKey($provider)) {
                return self::labFrom($provider);
            }
        }

        throw new RuntimeException(
            "Cognitia needs an embedding API key (Claude/Anthropic cannot embed PDFs).\n\n".
            "Add ONE of these to .env:\n".
            "  GEMINI_API_KEY=...     → https://aistudio.google.com/apikey (free tier)\n".
            "  OPENAI_API_KEY=...     → https://platform.openai.com/api-keys\n\n".
            "Then set e.g. COGNITIA_EMBEDDING_PROVIDER=gemini\n".
            'Run: php artisan cognitia:ai-check',
        );
    }

    public static function embeddingModel(): string
    {
        $configured = config('cognitia.embedding_model');

        if ($configured) {
            return $configured;
        }

        return match (self::embeddingLab()) {
            Lab::Gemini => 'gemini-embedding-001',
            Lab::OpenAI => 'text-embedding-3-small',
            Lab::Mistral => 'mistral-embed',
            Lab::VoyageAI => 'voyage-3-lite',
            Lab::Cohere => 'embed-english-v3.0',
            Lab::Jina => 'jina-embeddings-v3',
            Lab::OpenRouter => 'openai/text-embedding-3-small',
            default => throw new RuntimeException('Unsupported embedding provider.'),
        };
    }

    /**
     * @return array<string, array{configured: bool, env: string, status: string}>
     */
    public static function keyStatus(): array
    {
        $providers = [
            'anthropic' => 'Chat (Claude)',
            'gemini' => 'Embeddings',
            'openai' => 'Embeddings',
            'mistral' => 'Embeddings (alt)',
            'openrouter' => 'Chat + Embeddings (one key)',
        ];

        $out = [];

        foreach ($providers as $provider => $label) {
            $env = self::envHint($provider);
            $out[$provider] = [
                'label' => $label,
                'env' => $env,
                'configured' => self::hasApiKey($provider),
                'status' => self::hasApiKey($provider) ? 'OK' : 'missing',
            ];
        }

        return $out;
    }

    public static function hasApiKey(string $provider): bool
    {
        $key = trim((string) config("ai.providers.{$provider}.key"));

        if ($key === '' || Str::length($key) <= 10) {
            return false;
        }

        $invalid = ['paste', 'your_key', 'your-key', 'xxx', 'changeme', 'paste_your'];

        foreach ($invalid as $needle) {
            if (str_contains(strtolower($key), $needle)) {
                return false;
            }
        }

        return true;
    }

    protected static function missingKeyMessage(string $provider, string $purpose): string
    {
        $env = self::envHint($provider);
        $url = self::signupUrl($provider);

        return "COGNITIA_EMBEDDING_PROVIDER={$provider} is set for {$purpose}, but {$env} is empty in .env.\n".
            "Add your API key to {$env}".($url ? " — get one at {$url}" : '').'.';
    }

    protected static function signupUrl(string $provider): ?string
    {
        return match ($provider) {
            'gemini' => 'https://aistudio.google.com/apikey',
            'openai' => 'https://platform.openai.com/api-keys',
            'anthropic' => 'https://console.anthropic.com/',
            'mistral' => 'https://console.mistral.ai/',
            'openrouter' => 'https://openrouter.ai/keys',
            default => null,
        };
    }

    protected static function envHint(string $provider): string
    {
        return match ($provider) {
            'anthropic' => 'ANTHROPIC_API_KEY',
            'openai' => 'OPENAI_API_KEY',
            'gemini' => 'GEMINI_API_KEY',
            'mistral' => 'MISTRAL_API_KEY',
            'voyageai' => 'VOYAGEAI_API_KEY',
            'cohere' => 'COHERE_API_KEY',
            'jina' => 'JINA_API_KEY',
            'openrouter' => 'OPENROUTER_API_KEY',
            default => strtoupper($provider).'_API_KEY',
        };
    }

    protected static function labFrom(string $provider): Lab
    {
        $lab = Lab::tryFrom($provider);

        if ($lab === null) {
            throw new InvalidArgumentException("Unknown AI provider [{$provider}].");
        }

        return $lab;
    }
}
