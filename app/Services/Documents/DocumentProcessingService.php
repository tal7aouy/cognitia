<?php

namespace App\Services\Documents;

use App\Agents\DocumentSummaryAgent;
use App\Enums\ProcessingStatus;
use App\Models\Document;
use App\Models\DocumentChunk;
use App\Services\Ai\EmbeddingService;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Orchestrates the upload pipeline: extract → chunk → embed → store → summarize,
 * tracking processing status (pending → processing → completed/failed) on the Document.
 */
class DocumentProcessingService
{
    public function __construct(
        protected PdfExtractionService $pdf,
        protected TextChunkingService $chunker,
        protected EmbeddingService $embeddings,
    ) {}

    public function process(Document $document): void
    {
        $document->update([
            'processing_status' => ProcessingStatus::Processing,
            'processing_error' => null,
        ]);

        try {
            $text = $this->pdf->extract($document->path);
            $chunks = $this->chunker->chunk($text);

            if ($chunks === []) {
                throw new \RuntimeException('Document did not produce any chunks.');
            }

            $batchSize = (int) config('cognitia.embedding_batch_size', 20);
            $batchDelayMs = (int) config('cognitia.embedding_batch_delay_ms', 0);

            DB::transaction(function () use ($document, $chunks, $batchSize, $batchDelayMs) {
                $document->chunks()->delete();

                foreach (array_chunk($chunks, $batchSize) as $batchIndex => $batch) {
                    if ($batchIndex > 0 && $batchDelayMs > 0) {
                        usleep($batchDelayMs * 1000);
                    }

                    $vectors = $this->embeddings->embedMany($batch);

                    foreach ($batch as $index => $content) {
                        DocumentChunk::create([
                            'document_id' => $document->id,
                            'content' => $content,
                            'chunk_index' => ($batchIndex * 20) + $index,
                            'embedding' => $vectors[$index],
                            'metadata' => [
                                'length' => mb_strlen($content),
                            ],
                        ]);
                    }
                }
            });

            $summary = $this->generateSummary($text);

            $document->update([
                'processing_status' => ProcessingStatus::Completed,
                'processed_at' => now(),
                'summary' => $summary,
                'tags' => $summary ? $this->generateTags($summary) : ['document'],
                'processing_error' => null,
            ]);
        } catch (Throwable $exception) {
            $document->update([
                'processing_status' => ProcessingStatus::Failed,
                'processing_error' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }

    protected function generateSummary(string $text): ?string
    {
        try {
            return (new DocumentSummaryAgent)
                ->prompt('Summarize this document in 2-3 concise sentences:'."\n\n".mb_substr($text, 0, 6000))
                ->text;
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    /**
     * @return string[]
     */
    protected function generateTags(string $summary): array
    {
        $words = collect(str($summary)->lower()->explode(' '))
            ->filter(fn (string $word) => mb_strlen($word) > 4)
            ->unique()
            ->take(5)
            ->values()
            ->all();

        return $words ?: ['document'];
    }
}
