<?php

namespace App\Repositories;

use App\Models\DocumentChunk;
use App\Support\VectorMath;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Pgvector\Laravel\Distance;

/**
 * Runs the pgvector similarity search (chunks closest to the question vector),
 * with an in-application cosine-distance fallback for non-pgsql drivers.
 */
class DocumentChunkRepository
{
    /**
     * @return Collection<int, DocumentChunk>
     */
    public function findSimilar(
        array $embedding,
        ?int $documentId = null,
        ?int $userId = null,
        int $limit = 8,
    ): Collection {
        if (DB::connection()->getDriverName() === 'pgsql') {
            return $this->findSimilarWithPgVector($embedding, $documentId, $userId, $limit);
        }

        return $this->findSimilarInApplication($embedding, $documentId, $userId, $limit);
    }

    /**
     * @return Collection<int, DocumentChunk>
     */
    protected function findSimilarWithPgVector(
        array $embedding,
        ?int $documentId,
        ?int $userId,
        int $limit,
    ): Collection {
        return DocumentChunk::query()
            ->with('document')
            ->when($documentId, fn ($builder) => $builder->where('document_id', $documentId))
            ->when($userId, function ($builder) use ($userId) {
                $builder->whereHas('document', fn ($document) => $document->where('user_id', $userId));
            })
            ->nearestNeighbors('embedding', $embedding, Distance::Cosine)
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, DocumentChunk>
     */
    protected function findSimilarInApplication(
        array $embedding,
        ?int $documentId,
        ?int $userId,
        int $limit,
    ): Collection {
        $chunks = DocumentChunk::query()
            ->with('document')
            ->when($documentId, fn ($builder) => $builder->where('document_id', $documentId))
            ->when($userId, function ($builder) use ($userId) {
                $builder->whereHas('document', fn ($document) => $document->where('user_id', $userId));
            })
            ->get();

        return $chunks
            ->map(function (DocumentChunk $chunk) use ($embedding) {
                $chunk->neighbor_distance = VectorMath::cosineDistance(
                    $embedding,
                    $chunk->embeddingVector(),
                );

                return $chunk;
            })
            ->sortBy('neighbor_distance')
            ->take($limit)
            ->values();
    }
}
