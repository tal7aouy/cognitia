<?php

namespace App\Console\Commands;

use App\Support\AiProviders;
use Illuminate\Console\Command;

class CognitiaAiCheckCommand extends Command
{
    protected $signature = 'cognitia:ai-check';

    protected $description = 'Show which Cognitia AI API keys are configured';

    public function handle(): int
    {
        $this->info('Cognitia AI key status');
        $this->newLine();

        foreach (AiProviders::keyStatus() as $provider => $row) {
            $icon = $row['configured'] ? '<fg=green>✓</>' : '<fg=red>✗</>';
            $this->line(" {$icon} {$row['env']} — {$row['label']} ({$row['status']})");
        }

        $this->newLine();
        $this->line('Chat provider: '.config('cognitia.chat_provider', 'anthropic'));
        $this->line('Embedding provider: '.config('cognitia.embedding_provider', '(auto)'));

        if (! AiProviders::hasApiKey('gemini') && ! AiProviders::hasApiKey('openai')) {
            $this->newLine();
            $this->warn('PDF upload requires GEMINI_API_KEY or OPENAI_API_KEY (Claude alone is not enough).');
            $this->line('Free Gemini key: https://aistudio.google.com/apikey');
        }

        return self::SUCCESS;
    }
}
