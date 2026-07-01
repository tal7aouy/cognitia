<?php

namespace App\Services\Documents;

use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser;
use RuntimeException;

/**
 * Reads text out of an uploaded PDF via smalot/pdfparser and normalizes whitespace.
 */
class PdfExtractionService
{
    public function __construct(
        protected Parser $parser,
    ) {}

    public function extract(string $path): string
    {
        $absolutePath = Storage::disk('local')->path($path);

        if (! is_readable($absolutePath)) {
            throw new RuntimeException("Unable to read PDF at [{$path}].");
        }

        $pdf = $this->parser->parseFile($absolutePath);
        $text = trim($pdf->getText());

        if ($text === '') {
            throw new RuntimeException('No extractable text was found in this PDF.');
        }

        return preg_replace("/\n{3,}/", "\n\n", $text) ?? $text;
    }
}
