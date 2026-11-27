<?php

namespace App\Console\Commands;

use App\Http\Reps\PostRep;
use App\Models\Post;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Redis;

class MigrateToRadis extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:migrate-to-radis';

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
        $this->info(sprintf('start command %s', $this->signature));
        $array = [
            PostRep::PHOTO_TYPE => [],
            PostRep::AUDIO_TYPE => [],
            PostRep::VIDEO_TYPE => [],
            PostRep::VIDEO_NOTE_TYPE => [],
        ];
        PostRep::getAllApproved()->chunk(100)->map(function (Collection $postChunk) use (&$array) {
            /** @var Post $post */
            foreach ($postChunk as $post) {
                $this->info($post->id);
                $array[$post->type][] = $post->toArray();
            }
        });
        Redis::set(Post::REDIS_KEY, json_encode($array));
        file_put_contents('migration_to_redis.log', Carbon::now());
        $this->info(sprintf('end command %s', $this->signature));
    }
}
