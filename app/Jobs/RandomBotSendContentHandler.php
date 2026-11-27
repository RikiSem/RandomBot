<?php

namespace App\Jobs;

use App\Http\Bots\RandomBot\src\Workers\MainWorker;
use App\Models\TelegraphBot;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class RandomBotSendContentHandler implements ShouldQueue
{
    use Queueable;

    public MainWorker $mainWorker;
    public function __construct(
        public TelegraphBot $bot,
        public string $message
    ){
        $this->mainWorker = new MainWorker($this->bot);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('start');
            $data = json_decode($this->message, true);
            $this->mainWorker->handleMessage($data);
            Log::info('end');
        } catch (Exception $e) {
            file_put_contents('RandomBotSendContentHandler_error.txt', sprintf('%s --- %s --- %s', $e->getMessage(), $e->getFile(), $e->getLine()));
        }
    }

}
