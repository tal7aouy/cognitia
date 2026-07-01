<?php

namespace App\Actions\Documents;

use App\Enums\ProcessingStatus;
use App\Jobs\ProcessDocumentJob;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Saves the uploaded PDF to disk and creates the Document row (status=pending),
 * then dispatches ProcessDocumentJob to run the processing pipeline.
 */
class StoreDocumentAction
{
    public function execute(User $user, UploadedFile $file, ?string $title = null): Document
    {
        return DB::transaction(function () use ($user, $file, $title) {
            $filename = Str::uuid().'.pdf';
            $path = $file->storeAs('documents/'.$user->id, $filename, 'local');

            /** @var non-negative-int $fileSize Size from final storage path (temp wrapper breaks after move). */
            $fileSize = Storage::disk('local')->size($path);

            $document = Document::create([
                'user_id' => $user->id,
                'title' => $title ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'original_filename' => $file->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $file->getMimeType() ?? 'application/pdf',
                'file_size' => $fileSize,
                'processing_status' => ProcessingStatus::Pending,
            ]);

            ProcessDocumentJob::dispatchFor($document);

            return $document;
        });
    }
}
