<?php

namespace App\Console\Commands;

use App\Services\NotAttendWhatsappService;
use Illuminate\Console\Command;

class SendNotAttendWhatsappAutoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pipeline:send-not-attend-whatsapp {--limit=30 : Maximum candidates to process per run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically send WhatsApp interview reschedule template to candidates in not_attend stage';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limit = (int) $this->option('limit') ?: 30;
        $this->info("Scanning for pending not_attend candidates (limit {$limit})...");

        $result = NotAttendWhatsappService::processPendingAutomated($limit);

        $this->info("Completed: Sent: {$result['sent']}, Message: {$result['message']}");

        return 0;
    }
}
