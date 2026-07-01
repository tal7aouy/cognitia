<?php

namespace App\DTOs;

/**
 * Holds the formatted context string (fed to the LLM) and an array of Citation objects.
 * Provides citationsArray() to serialize citations for storage on the assistant Message.
 */
readonly class RagContext
{
    /**
     * @param  Citation[]  $citations
     */
    public function __construct(
        public string $context,
        public array $citations,
    ) {}

    public function citationsArray(): array
    {
        return array_map(fn (Citation $citation) => $citation->toArray(), $this->citations);
    }
}
