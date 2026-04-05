<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AutomationService;

class RunAutomations extends Command
{
    protected $signature = 'automations:run';
    protected $description = 'Executar regras de automação de negócios sem atividade';

    public function handle(): int
    {
        app(AutomationService::class)->run();
        return Command::SUCCESS;
    }
}
