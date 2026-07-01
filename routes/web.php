<?php

use App\Http\Controllers\ChatStreamController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Chat\Index as ChatIndex;
use App\Livewire\Chat\Show as ChatShow;
use App\Livewire\Dashboard;
use App\Livewire\Documents\Show as DocumentShow;
use App\Livewire\Documents\Upload as DocumentUpload;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/documents/upload', DocumentUpload::class)->name('documents.upload');
    Route::get('/documents/{document}', DocumentShow::class)->name('documents.show');

    Route::get('/chat', ChatIndex::class)->name('chat.index');
    Route::get('/chat/new', function (\App\Services\Ai\ChatService $chat) {
        $conversation = $chat->startConversation(auth()->user());

        return redirect()->route('chat.show', $conversation);
    })->name('chat.new');
    Route::get('/chat/{conversation}', ChatShow::class)->name('chat.show');

    Route::post('/chat/{conversation}/stream', ChatStreamController::class)
        ->middleware('throttle:ai-chat')
        ->name('chat.stream');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
