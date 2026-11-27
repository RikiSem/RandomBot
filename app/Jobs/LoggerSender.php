<?php

namespace App\Jobs;

use App\Http\Controllers\LoggerController;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LoggerSender implements ShouldQueue
{
    use Queueable;

    protected LoggerController $loggerController;
    public function __construct(public string $message)
    {
        $this->loggerController = new LoggerController;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->loggerController->log($this->message);
    }
}
