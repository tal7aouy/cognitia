<?php

namespace App\Services\Documents;

/**
 * Splits extracted text into ~1200-char chunks with 200-char overlap,
 * breaking on sentence boundaries to keep chunks readable.
 */
class TextChunkingService
{
    /**
     * @return string[]
     */
    public function chunk(string $text): array
    {
        $chunkSize = config('cognitia.chunk_size');
        $overlap = config('cognitia.chunk_overlap');
        $minChunkSize = (int) config('cognitia.min_chunk_size', 100);

        $normalized = $this->normalize($text);

        if ($normalized === '') {
            return [];
        }

        if (mb_strlen($normalized) <= $chunkSize) {
            return [$normalized];
        }

        $chunks = [];
        $start = 0;
        $length = mb_strlen($normalized);
        $minStep = (int) max($chunkSize * 0.25, 1);

        while ($start < $length) {
            $end = min($start + $chunkSize, $length);
            $slice = mb_substr($normalized, $start, $end - $start);

            if ($end < $length) {
                $breakpoint = $this->findBreakpoint($slice, $chunkSize);

                if ($breakpoint !== false) {
                    $slice = mb_substr($slice, 0, $breakpoint + 1);
                    $end = $start + mb_strlen($slice);
                }
            }

            $chunk = trim($slice);

            if ($chunk !== '' && mb_strlen($chunk) >= $minChunkSize) {
                $chunks[] = $chunk;
            }

            // Always advance by at least minStep to avoid infinite loops
            // and prevent producing many tiny overlapping fragments.
            $start = max($end - $overlap, $start + $minStep);
        }

        return array_values($chunks);
    }

    /**
     * Normalize text: ensure valid UTF-8, collapse all whitespace to single spaces.
     */
    protected function normalize(string $text): string
    {
        // Ensure valid UTF-8 — PDFs often contain invalid byte sequences.
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');

        // Collapse all whitespace (including newlines, tabs, form feeds) to single spaces.
        $normalized = preg_replace('/\s+/u', ' ', trim($text));

        if ($normalized === null) {
            // Fallback for edge cases where the /u modifier still fails.
            $normalized = preg_replace('/\s+/', ' ', trim($text)) ?? trim($text);
        }

        return trim($normalized);
    }

    /**
     * Find the best sentence boundary in the slice.
     * Returns the position after the boundary, or false if none found past the midpoint.
     */
    protected function findBreakpoint(string $slice, int $chunkSize): int|false
    {
        $half = (int) ($chunkSize * 0.5);

        $breakpoint = max(
            mb_strrpos($slice, '. '),
            mb_strrpos($slice, "?\n"),
            mb_strrpos($slice, "!\n"),
            mb_strrpos($slice, '.'),
            mb_strrpos($slice, '?'),
            mb_strrpos($slice, '!'),
            mb_strrpos($slice, ', '),
            mb_strrpos($slice, ' '),
        );

        if ($breakpoint === false || $breakpoint <= $half) {
            return false;
        }

        return $breakpoint;
    }
}
