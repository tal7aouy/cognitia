<?php

namespace App\Jobs;

use App\Enums\ProcessingStatus;
use App\Models\Document;
use App\Services\Documents\DocumentProcessingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

/**
 * Queued job that runs DocumentProcessingService on an uploaded document.
 * Dispatched sync in local (per cognitia.process_documents_sync) and queued in production.
 */
class ProcessDocumentJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 600;

    public function __construct(
        public Document $document,
    ) {}

    public static function dispatchFor(Document $document): void
    {
        if (config('cognitia.process_documents_sync')) {
            static::dispatchSync($document);
        } else {
            static::dispatch($document);
        }
    }

    public function handle(DocumentProcessingService $processor): void
    {
        $processor->process($this->document);
    }

    public function failed(Throwable $exception): void
    {
        $this->document->update([
            'processing_status' => ProcessingStatus::Failed,
            'processing_error' => $exception->getMessage(),
        ]);
    }
}
