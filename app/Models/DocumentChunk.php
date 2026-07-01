<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Pgvector\Laravel\HasNeighbors;
use Pgvector\Laravel\Vector;

class DocumentChunk extends Model
{
    use HasNeighbors;

    protected $fillable = [
        'document_id',
        'content',
        'chunk_index',
        'embedding',
        'metadata',
    ];

    public function usesPgVector(): bool
    {
        return $this->getConnection()->getDriverName() === 'pgsql';
    }

    protected function casts(): array
    {
        return [
            'embedding' => $this->usesPgVector() ? Vector::class : 'array',
            'metadata' => 'array',
            'chunk_index' => 'integer',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * @return array<float>
     */
    public function embeddingVector(): array
    {
        $embedding = $this->embedding;

        if ($embedding instanceof Vector) {
            return $embedding->toArray();
        }

        return is_array($embedding) ? $embedding : [];
    }
}
