<?php

namespace App\Agents\Concerns;

use App\Support\AiProviders;
use Laravel\Ai\Enums\Lab;

trait UsesCognitiaChat
{
    public function provider(): Lab
    {
        return AiProviders::chatLab();
    }

    public function model(): ?string
    {
        return config('cognitia.chat_model');
    }
}
