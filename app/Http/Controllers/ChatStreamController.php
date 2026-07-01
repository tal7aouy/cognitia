<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendChatMessageRequest;
use App\Models\Conversation;
use App\Services\Ai\ChatService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatStreamController extends Controller
{
    public function __invoke(
        SendChatMessageRequest $request,
        Conversation $conversation,
        ChatService $chat,
    ): StreamedResponse {
        $this->authorize('view', $conversation);

        if ($conversation->document_id && ! $conversation->document?->isReady()) {
            abort(422, 'Document is still processing. Please wait until it is ready.');
        }

        return $chat
            ->streamReply($conversation, $request->user(), $request->validated('message'))
            ->toResponse($request);
    }
}
