<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DealFollowUpService;

class SendDealFollowUps extends Command
{
    protected $signature = 'followups:send';
    protected $description = 'Enviar follow ups automáticos dos negócios';

    public function handle(): int
    {
        app(DealFollowUpService::class)->sendDueFollowUps();
        return Command::SUCCESS;
    }
}
