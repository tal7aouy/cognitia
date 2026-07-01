<?php

namespace App\DTOs;

use App\Models\DocumentChunk;

/**
 * One retrieved source: chunkId, documentId, documentTitle, chunkIndex, excerpt, score.
 * Built via Citation::fromChunk() where score = 1 - neighbor_distance.
 */
readonly class Citation
{
    public function __construct(
        public int $chunkId,
        public int $documentId,
        public string $documentTitle,
        public int $chunkIndex,
        public string $excerpt,
        public float $score,
    ) {}

    public function toArray(): array
    {
        return [
            'chunk_id' => $this->chunkId,
            'document_id' => $this->documentId,
            'document_title' => $this->documentTitle,
            'chunk_index' => $this->chunkIndex,
            'excerpt' => $this->excerpt,
            'score' => $this->score,
        ];
    }

    public static function fromChunk(DocumentChunk $chunk, float $score): self
    {
        $chunk->loadMissing('document');

        return new self(
            chunkId: $chunk->id,
            documentId: $chunk->document_id,
            documentTitle: $chunk->document->title,
            chunkIndex: $chunk->chunk_index,
            excerpt: str($chunk->content)->limit(280)->value(),
            score: $score,
        );
    }
}
