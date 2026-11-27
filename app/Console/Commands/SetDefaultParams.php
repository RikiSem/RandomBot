<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetDefaultParams extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:set-default-params';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('start');
        User::all()->each(function (User $user) {
            if ($user->params === NULL) {
                $user->setUserParams(User::PARAMS_DEFAULT);
            }
        });
        $this->info('end');
    }
}
