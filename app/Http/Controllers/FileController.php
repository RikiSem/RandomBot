<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Redis;

class FileController extends Controller
{
    public const FILE_TYPES = [
        'photo',
        'video',
        'video_note',
        'audio',
    ];

    public const REDIS_KEY = 'approved_posts';

    public const REDIS_TMP_FILE_URLS_KEY = 'file_tmp_urls';

    public const REDIS_TMP_FILE_URLS_LIVETIME = 3600;

    public function __construct(
        public TgApiController $tgApiController,
        public CacheController $cacheController,
    ) {}

    public function getFromCache(?string $fileId = null): string|null
    {
        $result = null;
        $cachedData = Cache::get(self::REDIS_TMP_FILE_URLS_KEY);
        if ($cachedData !== null) {
            switch ($fileId) {
                case null:
                    $result = $cachedData[array_rand($cachedData)];
                    break;
                default:
                    foreach ($cachedData as $data) {
                        if ($fileId === $data['id']) {
                            $result = $data['url'];
                            break;
                        }
                    }
                    break;
            }
        }

        return $result;
    }

    public function saveToCache(string $fileId, string $fileUrl): void
    {
        $cachedData = Cache::get(self::REDIS_TMP_FILE_URLS_KEY);
        if ($cachedData === null) {
            $data[] = [
                'id' => $fileId,
                'url' => $fileUrl,
            ];
            Cache::set(self::REDIS_TMP_FILE_URLS_KEY, $data, self::REDIS_TMP_FILE_URLS_LIVETIME);
        } else {
            $cachedData[] = [
                'id' => $fileId,
                'url' => $fileUrl,
            ];
            Cache::set(self::REDIS_TMP_FILE_URLS_KEY, $cachedData, self::REDIS_TMP_FILE_URLS_LIVETIME);
        }
    }

    public function getRandomFileLink(): array|string
    {
        try {
            $type = self::FILE_TYPES[array_rand(self::FILE_TYPES, 1)];

            return [
                'type' => $type,
                'link' => $this->getFileLink($type),
            ];
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function getFileLink(string $fileType): array|string
    {
        try {
            $file = $this->getFile($fileType);
            $fileId = $file['file_id'];
            $data = $this->tgApiController->getFile($fileId);
            $url = sprintf('https://api.telegram.org/file/bot%s/%s', $data['bot_token'], $data['response_data']['result']['file_path']);
            $downloadLink = $this->getShortLink($data['response_data']['result']['file_path']);
            $result = [
                'id' => $file['id'],
                'author_id' => $file['user_id'],
                'url' => $url,
                'download_url' => $downloadLink,
            ];


            return $result;
        } catch (\Exception $e) {
            throw new \Exception('Что-то пошло нет так. Попробуй снова нажать кнопку.');
        }
    }

    public function getFile(string $fileType): array
    {
        $key = array_rand(json_decode(Redis::get(self::REDIS_KEY), true)[$fileType], 1);

        return json_decode(Redis::get(self::REDIS_KEY), true)[$fileType][$key];
    }

    public function getShortLink(string $fileId): string
    {
        return env('APP_URL') . '/files/' . Crypt::encryptString($fileId);
    }
}
