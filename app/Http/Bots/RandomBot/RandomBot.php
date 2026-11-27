<?php

namespace App\Http\Bots\RandomBot;

use App\Http\Bots\RandomBot\src\Texts;
use App\Http\Controllers\AudioController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\DailyActionController;
use App\Http\Controllers\LoggerController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\RatePicController;
use App\Http\Controllers\RouletteController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Reps\ChatRep;
use App\Http\Reps\DailyActionRep;
use App\Http\Reps\PostBlacklistRep;
use App\Http\Reps\SubscriberRep;
use App\Http\Reps\UserRep;
use App\Jobs\RandomBotSendContentHandler;
use App\Models\TelegraphBot;
use Exception;
use Illuminate\Support\Facades\Http;

class RandomBot
{
    public const string BOT_NAME = 'RandomBot';

    protected TelegraphBot $bot;

    protected PhotoController $photoController;

    protected VideoController $videoController;

    protected PaymentController $paymentController;

    protected LoggerController $loggerController;

    protected UserController $userController;

    protected AudioController $audioController;

    protected UploadController $uploadController;

    protected DailyActionController $dailyActionController;

    protected RouletteController $rouletteController;

    protected SubscriberRep $subscriberRep;

    protected ChatRep $chatRep;

    protected UserRep $userRep;

    protected DailyActionRep $dailyActionRep;

    protected RatePicController $ratePicController;

    protected ModerationController $moderationController;

    protected ?string $languageCode;

    public function __construct(TelegraphBot $bot)
    {
        $this->subscriberRep = new SubscriberRep;
        $this->chatRep = new ChatRep;
        $this->dailyActionRep = new DailyActionRep;
        $this->dailyActionController = new DailyActionController($this->dailyActionRep);
        $this->bot = $bot;
        $this->paymentController = new PaymentController($this->bot, $this->dailyActionController);
        $this->userController = new UserController;
        $this->moderationController = new ModerationController;
    }

    public function handler(array $request): void
    {
        if (isset($request['message'])) {
            RandomBotSendContentHandler::dispatch($this->bot, json_encode($request['message']));
        } elseif (isset($request['pre_checkout_query'])) {
            $this->handlePreCheckoutQuery($request['pre_checkout_query']);
        } elseif (isset($request['callback_query'])) {
            $this->handleCallbackQuery($request['callback_query']);
        }
    }

    public function handlePreCheckoutQuery(array $preCheckoutQuery)
    {
        $this->paymentController->answerPreCheckoutQuery($preCheckoutQuery['id']);
    }

    public function handleCallbackQuery(array $callbackQuery)
    {
        $data = json_decode($callbackQuery['data'], true);
        try {
            switch ($data['type']) {
                case 1:
                    $chat = $this->chatRep->getChat($callbackQuery['from']['id'], $this->bot->id);
                    PostBlacklistRep::banPost($data['fileId'], $chat->chat_id);
                    Http::post(sprintf(BaseController::URL.'answerCallbackQuery', $this->bot->token), [
                        'callback_query_id' => $callbackQuery['id'],
                        'text' => Texts::POST_HAS_BEEN_BLOCKED[$this->languageCode ?? Texts::EN],
                        'show_alert' => false,
                    ]);
                    break;
                case 2:
                    switch ($data['modeType']) {
                        case 1:
                            $postId = $this->moderationController->approve((int) $data['fileId']);
                            Http::post(sprintf(BaseController::URL.'answerCallbackQuery', $this->bot->token), [
                                'callback_query_id' => $callbackQuery['id'],
                                'text' => sprintf('Одобрен пост %s', $postId),
                                'show_alert' => false,
                            ]);
                            $this->moderationController->deleteModeratedPost(
                                $callbackQuery['message']['chat']['id'],
                                $callbackQuery['message']['message_id'],
                                $this->bot
                            );
                            break;
                        case 2:
                            $postId = $this->moderationController->reject((int) $data['fileId']);
                            Http::post(sprintf(BaseController::URL.'answerCallbackQuery', $this->bot->token), [
                                'callback_query_id' => $callbackQuery['id'],
                                'text' => sprintf('Удален пост %s', $postId),
                                'show_alert' => false,
                            ]);
                            $this->moderationController->deleteModeratedPost(
                                $callbackQuery['message']['chat']['id'],
                                $callbackQuery['message']['message_id'],
                                $this->bot
                            );
                            break;
                    }
                    break;
                case 3:
                    $userId = $data['userId'];
                    $this->userController->blockUser($userId);
                    Http::post(sprintf(BaseController::URL.'answerCallbackQuery', $this->bot->token), [
                        'callback_query_id' => $callbackQuery['id'],
                        'text' => sprintf('Забанен пользователь %s', $userId),
                        'show_alert' => false,
                    ]);
                    break;
            }
        } catch (Exception $e) {
            file_put_contents('randomBot_callback_query_error.json', sprintf('%s - %s', $e->getCode(), $e->getMessage()));
        }
    }
}
