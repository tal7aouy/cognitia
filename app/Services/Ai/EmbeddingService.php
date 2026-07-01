<?php

namespace App\Services\Ai;

use App\Support\AiProviders;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Exceptions\RateLimitedException;

/**
 * Sends text to the embedding provider (OpenAI/Gemini) and returns vectors,
 * with batched retry and exponential backoff for rate-limit handling.
 */
class EmbeddingService
{
    /**
     * @return array<float>
     */
    public function embed(string $text): array
    {
        return $this->embedMany([$text])[0];
    }

    /**
     * @param  string[]  $texts
     * @return array<int, array<float>>
     */
    public function embedMany(array $texts): array
    {
        if ($texts === []) {
            return [];
        }

        $maxAttempts = (int) config('cognitia.embedding_max_retries', 5) + 1;
        $baseDelayMs = (int) config('cognitia.embedding_retry_delay_ms', 2000);

        return retry(
            times: $maxAttempts,
            callback: function () use ($texts) {
                $response = Embeddings::for($texts)
                    ->dimensions(config('cognitia.embedding_dimensions'))
                    ->generate(
                        AiProviders::embeddingLab(),
                        AiProviders::embeddingModel(),
                    );

                return $response->embeddings;
            },
            sleepMilliseconds: function (int $attempt) use ($baseDelayMs) {
                // Exponential backoff: 2s, 4s, 8s, 16s, 32s ...
                return $baseDelayMs * (2 ** ($attempt - 1));
            },
            when: fn (\Throwable $e) => $e instanceof RateLimitedException,
        );
    }
}
