<?php

namespace App\Services\Ai;

use App\DTOs\Citation;
use App\DTOs\RagContext;
use App\Repositories\DocumentChunkRepository;

/**
 * Embeds a question, finds the most similar chunks via pgvector similarity search,
 * and builds the RagContext DTO (formatted context string + Citation[]).
 */
class RetrievalService
{
    public function __construct(
        protected EmbeddingService $embeddings,
        protected DocumentChunkRepository $chunks,
    ) {}

    public function buildContext(string $query, ?int $documentId = null, ?int $userId = null): RagContext
    {
        $embedding = $this->embeddings->embed($query);

        $results = $this->chunks->findSimilar(
            $embedding,
            documentId: $documentId,
            userId: $userId,
            limit: config('cognitia.retrieval_limit'),
        );

        if ($results->isEmpty()) {
            return new RagContext(
                context: 'No relevant document excerpts were found.',
                citations: [],
            );
        }

        $citations = [];
        $sections = [];

        foreach ($results as $index => $chunk) {
            $score = 1 - (float) ($chunk->neighbor_distance ?? 0);
            $citations[] = Citation::fromChunk($chunk, round($score, 4));
            $sections[] = sprintf(
                "[Source %d | %s | chunk %d]\n%s",
                $index + 1,
                $chunk->document->title,
                $chunk->chunk_index + 1,
                $chunk->content,
            );
        }

        return new RagContext(
            context: implode("\n\n---\n\n", $sections),
            citations: $citations,
        );
    }
}
