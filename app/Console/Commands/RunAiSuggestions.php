<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\AiSuggestionService;

class RunAiSuggestions extends Command
{
    protected $signature = 'ai:suggestions';
    protected $description = 'Generate AI suggestions for deals';

    public function handle(AiSuggestionService $service): int
    {
        $users = User::all();
        foreach ($users as $user) {
            $service->generateDailyForUser($user);
        }

        $this->info('AI suggestions generated.');
        return 0;
    }
}
