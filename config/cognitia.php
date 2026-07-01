<?php

return [

    /*
    | Chat (RAG answers, summaries, titles) — Anthropic Claude has no embedding API.
    */
    'chat_provider' => env('COGNITIA_CHAT_PROVIDER', 'anthropic'),

    'chat_model' => env('COGNITIA_CHAT_MODEL', 'claude-haiku-4-5-20251001'),

    /*
    | Embeddings (semantic search) — separate provider required (e.g. OpenAI, Mistral).
    */
    'embedding_provider' => env('COGNITIA_EMBEDDING_PROVIDER', 'openai'),

    'embedding_model' => env('COGNITIA_EMBEDDING_MODEL', 'text-embedding-3-small'),

    'embedding_dimensions' => (int) env('COGNITIA_EMBEDDING_DIMENSIONS', 1536),

    /*
    | Embedding batch tunables — important when using a free-tier provider
    | (e.g. Gemini) that enforces tight RPM limits.
    | - batch_size:  chunks sent per API call (lower = more calls, smaller payloads)
    | - batch_delay: ms to wait between consecutive batches (0 disables)
    | - max_retries: retry attempts on RateLimitedException (429) before giving up
    | - retry_delay: base ms for exponential backoff (doubles each attempt)
    */
    'embedding_batch_size' => (int) env('COGNITIA_EMBEDDING_BATCH_SIZE', 5),

    'embedding_batch_delay_ms' => (int) env('COGNITIA_EMBEDDING_BATCH_DELAY_MS', 1000),

    'embedding_max_retries' => (int) env('COGNITIA_EMBEDDING_MAX_RETRIES', 5),

    'embedding_retry_delay_ms' => (int) env('COGNITIA_EMBEDDING_RETRY_DELAY_MS', 2000),

    'chunk_size' => (int) env('COGNITIA_CHUNK_SIZE', 1200),

    'chunk_overlap' => (int) env('COGNITIA_CHUNK_OVERLAP', 200),

    // Chunks shorter than this are discarded (prevents tiny fragments from
    // whitespace-heavy PDFs producing useless embedding vectors).
    'min_chunk_size' => (int) env('COGNITIA_MIN_CHUNK_SIZE', 100),

    'retrieval_limit' => (int) env('COGNITIA_RETRIEVAL_LIMIT', 8),

    'max_upload_size_kb' => (int) env('COGNITIA_MAX_UPLOAD_KB', 20480),

    'allowed_mime_types' => [
        'application/pdf',
    ],

    /*
    | Process PDFs immediately in the web request (no queue worker).
    | Defaults to true in local; set false in production and run queue:work.
    */
    'process_documents_sync' => env(
        'COGNITIA_PROCESS_DOCUMENTS_SYNC',
        env('APP_ENV', 'production') === 'local',
    ),

];
