<?php

namespace App\Support;

class VectorMath
{
    /**
     * Cosine distance (0 = identical, 2 = opposite). Matches pgvector cosine distance scale.
     *
     * @param  array<float>  $a
     * @param  array<float>  $b
     */
    public static function cosineDistance(array $a, array $b): float
    {
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        $length = min(count($a), count($b));

        for ($i = 0; $i < $length; $i++) {
            $dot += $a[$i] * $b[$i];
            $normA += $a[$i] * $a[$i];
            $normB += $b[$i] * $b[$i];
        }

        if ($normA == 0.0 || $normB == 0.0) {
            return 1.0;
        }

        return 1.0 - ($dot / (sqrt($normA) * sqrt($normB)));
    }
}
