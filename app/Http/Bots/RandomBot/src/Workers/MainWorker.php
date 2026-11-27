<?php

namespace App\Http\Bots\RandomBot\src\Workers;

use App\Http\Bots\RandomBot\src\Replybtns;
use App\Http\Bots\RandomBot\src\Texts;
use App\Http\Controllers\AudioController;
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
use App\Http\Reps\PostRep;
use App\Http\Reps\SubscriberRep;
use App\Http\Reps\UserRep;
use App\Models\Blacklist;
use App\Models\DailyActions;
use App\Models\Roulette;
use App\Models\Subscriber;
use App\Models\TelegraphBot;
use App\Models\TelegraphChat;
use App\Models\User;
use Exception;

class MainWorker
{
    public SubscriberRep $subscriberRep;

    public ChatRep $chatRep;

    public UserRep $userRep;

    public DailyActionRep $dailyActionRep;

    public DailyActionController $dailyActionController;

    public TelegraphBot $bot;

    public PhotoController $photoController;

    public VideoController $videoController;

    public AudioController $audioController;

    public PaymentController $paymentController;

    public LoggerController $loggerController;

    public RouletteController $rouletteController;

    public UserController $userController;

    public UploadController $uploadController;

    public RatePicController $ratePicController;

    public ModerationController $moderationController;

    public string $languageCode;

    public function __construct(TelegraphBot $bot)
    {
        $this->subscriberRep = new SubscriberRep;
        $this->chatRep = new ChatRep;
        $this->userRep = new UserRep;
        $this->dailyActionRep = new DailyActionRep;

        $this->dailyActionController = new DailyActionController($this->dailyActionRep);

        $this->bot = $bot;
        $this->photoController = new PhotoController($this->bot, $this->dailyActionController);
        $this->videoController = new VideoController($this->bot, $this->dailyActionController);
        $this->audioController = new AudioController($this->bot, $this->dailyActionController);
        $this->paymentController = new PaymentController($this->bot, $this->dailyActionController);
        $this->loggerController = new LoggerController;
        $this->rouletteController = new RouletteController(
            $this->photoController,
            $this->videoController,
            $this->audioController,
            $this->subscriberRep,
            $this->loggerController
        );
        $this->userController = new UserController;
        $this->uploadController = new UploadController;

        $this->ratePicController = new RatePicController;
        $this->moderationController = new ModerationController;
    }

    public function handleMessage(array $message)
    {
        try {
            $this->languageCode = $message['from']['language_code'] ?? Texts::EN;
            // $this->languageCode = Texts::EN;
            if (! in_array($this->languageCode, [Texts::RU, Texts::EN], true)) {
                $this->languageCode = Texts::EN;
            }

            $chatId = $message['chat']['id'];
            $messageText = $message['text'] ?? '';
            $username = $message['chat']['username'] ?? Texts::UNKNOWN_USER[$this->languageCode];

            $chat = $this->chatRep->firstOrCreate($chatId, $username, $this->bot->id);
            $user = $this->userRep->firstOrCreate($chatId, $username);

            if (isset($message['text'])) {
                $user->blockLoadAllEntities();
            }

            $defaultBtns = Replybtns::defaultBtns($this->languageCode);

            $sub = $this->subscriberRep->getSubscriptionByUserId($user->id);
            $subIsActive = $this->subscriberRep->userCanUsePaymentContent($sub);
            $showNotification = rand(1, 10) > 4;
            $showAdds = rand(1, 10) > 5;
            $inBan = $this->userController->isBlocked($chat->chat_id);

            $userTotalCountPicShow = $this->dailyActionController->getDailyShowPic($user->id);
            $userTotalCountLoadPic = $this->dailyActionController->getDailyLoadPic($user->id);

            if ($user->is_admin || $subIsActive) {
                $defaultBtns = Replybtns::premiumBtns($this->languageCode);
                if ($user->is_admin) {
                    $defaultBtns = Replybtns::adminBtns($this->languageCode);
                }
                $showNotification = false;
                $showAdds = false;
            }

            if ($inBan !== null && $messageText !== Replybtns::UNBAN_USER_TEXT) {
                $chat
                    ->html(sprintf(Texts::U_ARE_BLOCKED[$this->languageCode], $inBan->reason))
                    ->replyKeyboard(Replybtns::unBanBtns($this->languageCode))
                    ->send();
            } else {
                try {
                    switch ($messageText) {
                        case Replybtns::START_COMMAND:
                            $chat
                                ->html(Texts::greatingText($username, $this->languageCode))
                                ->replyKeyboard($defaultBtns)
                                ->send();
                            break;
                        case Replybtns::RANDOM_FOTO_TEXT[$this->languageCode]:
                            if ($showNotification && ! $subIsActive) {
                                $this->sendNotification($chat);
                            }
                            /* if ($userTotalCountPicShow < DailyActions::ACTION_SHOW_PIC_LIMIT || $subIsActive || $user->is_admin) { */
                            $this->photoController->send($chat, ! $subIsActive, $this->languageCode);
                            $this
                                ->loggerController
                                ->log(sprintf('Пользователь @%s(%s) смотрит фото', $user->username, $user->telegram_id));
                            $this->dailyActionController->setAction(DailyActions::ACTION_SHOW_PIC, $user);
                            /*} else {
                                $chat
                                    ->html(Texts::END_SHOW_LIMIT[$this->languageCode])
                                    ->replyKeyboard($defaultBtns)
                                    ->send();
                            }*/
                            break;
                        case Replybtns::RANDOM_VIDEO_TEXT[$this->languageCode]:
                            if ($subIsActive || $user->is_admin) {
                                $this->videoController->send($chat, ! $subIsActive, $this->languageCode);
                                $this
                                    ->loggerController
                                    ->log(sprintf('Пользователь @%s(%s) смотрит видео', $user->username, $user->telegram_id));
                                $this->dailyActionController->setAction(DailyActions::ACTION_SHOW_VIDEO, $user);
                            } else {
                                throw new Exception(Texts::SUB_END[$this->languageCode]);
                            }
                            break;
                        case Replybtns::RANDOM_AUDIO_TEXT[$this->languageCode]:
                            if ($subIsActive || $user->is_admin) {
                                $this->audioController->send($chat, ! $subIsActive, $this->languageCode);
                                $this
                                    ->loggerController
                                    ->log(sprintf('Пользователь @%s(%s) слушает аудио', $user->username, $user->telegram_id));
                                $this->dailyActionController->setAction(DailyActions::ACTION_SHOW_AUDIO, $user);
                            } else {
                                throw new Exception(Texts::SUB_END[$this->languageCode]);
                            }
                            break;
                        case Replybtns::RANDOM_VIDEO_NOTE_TEXT[$this->languageCode]:
                            if ($subIsActive || $user->is_admin) {
                                $this->videoController->sendNote($chat, ! $subIsActive, $this->languageCode);
                                $this
                                    ->loggerController
                                    ->log(sprintf('Пользователь @%s(%s) смотрит кружок', $user->username, $user->telegram_id));
                                $this->dailyActionController->setAction(DailyActions::ACTION_SHOW_VIDEO_NOTE, $user);
                            } else {
                                throw new Exception(Texts::SUB_END[$this->languageCode]);
                            }
                            break;
                        case Replybtns::LOAD_VIDEO_NOTE_TEXT[$this->languageCode]:
                            /* if ($user->is_admin) { */
                            $chat
                                ->html(Texts::UPLOAD_CONTENT[$this->languageCode])
                                ->send();
                            $user->can_send_video_note = true;
                            $user->update();
                            /*} else {
                                throw new Exception(Texts::SUB_END[$this->languageCode]);
                            }*/
                            break;
                        case Replybtns::LOAD_AUDIO_TEXT[$this->languageCode]:
                            $chat
                                ->html(Texts::UPLOAD_CONTENT[$this->languageCode])
                                ->send();
                            $user->can_send_audio = true;
                            $user->update();
                            break;
                        case Replybtns::LOAD_FOTO_TEXT[$this->languageCode]:
                            if ($userTotalCountLoadPic < DailyActions::ACTION_LOAD_PIC_LIMIT || $subIsActive || $user->is_admin) {
                                $chat
                                    ->html(Texts::UPLOAD_CONTENT[$this->languageCode])
                                    ->send();
                                $user->unblockLoadPhoto();
                            } else {
                                throw new Exception(Texts::END_LOAD_LIMIT[$this->languageCode]);
                            }
                            break;
                        case Replybtns::LOAD_VIDEO_TEXT[$this->languageCode]:
                            /* if ($user->is_admin) { */
                            $chat
                                ->html(Texts::UPLOAD_CONTENT[$this->languageCode])
                                ->send();
                            $user->can_send_video = true;
                            $user->update();
                            /*} else {
                                throw new Exception(Texts::SUB_END[$this->languageCode]);
                            }*/
                            break;
                        case Replybtns::UNBAN_USER_TEXT[$this->languageCode]:
                            $chat->invoice(Blacklist::TITLE)
                                ->description(Blacklist::DESCRIPTION)
                                ->currency(Blacklist::CURRENCY)
                                ->payload(Blacklist::PAYLOAD)
                                ->addItem(
                                    Blacklist::CURRENCY,
                                    Blacklist::PRICE
                                )
                                ->send();
                            break;
                        case Replybtns::BUY_COMMAND:
                        case Replybtns::BUY_PREM_TEXT[$this->languageCode]:
                            if ($subIsActive || $user->is_admin) {
                                $chat
                                    ->message(Texts::YOU_HAVE_SUB[$this->languageCode])
                                    ->send();
                            } else {
                                $chat
                                    ->html(Texts::getSubDescription($this->languageCode))
                                    ->send();
                                $chat->invoice(Subscriber::TITLE)
                                    ->description(Subscriber::DESCRIPTION[$this->languageCode])
                                    ->currency(Subscriber::CURRENCY)
                                    ->payload(Subscriber::PAYLOAD)
                                    ->addItem(
                                        Subscriber::CURRENCY,
                                        Subscriber::PRICE
                                    )
                                    ->send();
                            }
                            break;
                        case Replybtns::RATE_PIC_TEXT[$this->languageCode]:
                            $chat
                                ->html(Texts::SELECT_RATE_TYPE[$this->languageCode])
                                ->replyKeyboard(Replybtns::selectRateBtns($this->languageCode))
                                ->send();
                            break;
                        case Replybtns::LONG_RATE_TEXT[$this->languageCode]:
                            if ($user->canSendPicForLongRate()) {
                                $chat
                                    ->html(Texts::UPLOAD_CONTENT[$this->languageCode])
                                    ->replyKeyboard($defaultBtns)
                                    ->send();
                            } else {
                                $this->ratePicController->sendLongRateInvoice($chat);
                            }
                            break;
                        case Replybtns::SHORT_RATE_TEXT[$this->languageCode]:
                            $chat
                                ->html(Texts::UPLOAD_CONTENT[$this->languageCode])
                                ->replyKeyboard($defaultBtns)
                                ->send();
                            $user->unblockLoadPicForRate();
                            break;
                        case Replybtns::BACK_TEXT[$this->languageCode]:
                            $chat
                                ->html(Texts::OK_TEXT[$this->languageCode])
                                ->replyKeyboard($defaultBtns)
                                ->send();
                            break;
                        case Replybtns::BAN_USER_TEXT:
                            if ($user->is_admin) {
                                $chat
                                    ->message('Введи id юзера')
                                    ->send();
                                $user->on_post_ban = true;
                                $user->update();
                            }
                            break;
                        case Replybtns::RULES_COMMAND:
                            $chat
                                ->message(Texts::RULES_DESCRIPTION[$this->languageCode])
                                ->send();
                            $chat->message(implode("\n", Texts::RULES[$this->languageCode]))
                                ->send();
                            break;
                        case Replybtns::TERMS_COMMAND:
                            $chat
                                ->html(Texts::TERMS[$this->languageCode])
                                ->send();
                            break;
                        case Replybtns::ROULETTE_POST_TEXT[$this->languageCode]:
                            if (! $user->is_admin) {
                                $chat
                                    ->html(sprintf(Texts::ROULETTE_RULES_DESCRIPTION[$this->languageCode], Texts::ROULETTE_RULES[$this->languageCode]))
                                    ->send();
                                $attempts = $this->rouletteController->getUserAttempts($user);
                                $chat
                                    ->html(sprintf(Texts::ROULETTE_ATTEMPTS[$this->languageCode], $attempts))
                                    ->send();
                                if ($attempts <= 0) {
                                    $chat
                                        ->html(Texts::NOT_ENOUGH_ROULETTE_ATTEMPTS[$this->languageCode])
                                        ->send();
                                    $this->rouletteController->sendRoulettePackInvoice($chat);
                                } else {
                                    try {
                                        $this->rouletteController->send(chat: $chat, languageCode: $this->languageCode);
                                        $this->rouletteController->decreaseRouletteAttempts($user);
                                    } catch (Exception $e) {
                                        throw new Exception($e->getMessage());
                                    }
                                }
                            } else {
                                $chat
                                    ->html(sprintf(Texts::ROULETTE_RULES_DESCRIPTION[$this->languageCode], Texts::ROULETTE_RULES[$this->languageCode]))
                                    ->send();
                                $this
                                    ->rouletteController
                                    ->send(chat: $chat, languageCode: $this->languageCode);

                            }
                            break;
                        case Replybtns::USER_STATISTIC:
                            $stat = $this->dailyActionController->getDailyStatistic($user->id);
                            $chat->html(
                                sprintf(
                                    Texts::DAILY_STATS,
                                    $stat['showPic'],
                                    $stat['showVideo'],
                                    $stat['showVideoNote'],
                                    $stat['showAudio'],
                                    $stat['totalShow'],
                                    $stat['loadPic'],
                                    $stat['loadVideo'],
                                    $stat['loadVideoNote'],
                                    $stat['loadAudio'],
                                    $stat['totalLoad'],
                                )
                            )
                                ->send();
                            break;
                        case Replybtns::TEST_TEXT:
                            break;
                        default:
                            try {
                                if (isset($message['text'])) {
                                    if ($user->canBanPost()) {
                                        $this->userController->blockUser($message['text']);
                                        $user->blockPostBan();
                                        $chat
                                            ->message(message: 'Юзер заблокирован')
                                            ->replyKeyboard($defaultBtns)
                                            ->send();
                                    } else {
                                        $chat
                                            ->message(Texts::WHAT[$this->languageCode])
                                            ->replyKeyboard($defaultBtns)
                                            ->send();
                                    }
                                }
                                if (isset($message['successful_payment'])) {
                                    $this->successfulPayment($message['successful_payment'], $chat, $user);
                                }
                                if (isset($message['photo'])) {
                                    if ($user->canLoadPhoto()) {
                                        try {
                                            $this->loadPhoto($message['photo'][0], $chat->chat_id);
                                            //$user->blockLoadPhoto();
                                            $chat
                                                ->message(Texts::UPLOADED[$this->languageCode])
                                                ->send();
                                            $this
                                                ->loggerController
                                                ->log(sprintf('Пользователь @%s(%s) загрузил фото', $user->username, $user->telegram_id));
                                            $this->dailyActionController->setAction(DailyActions::ACTION_LOAD_PIC, $user);
                                        } catch (Exception $e) {
                                            $this
                                                ->loggerController
                                                ->log($e->getMessage());
                                            $chat
                                                ->html($e->getMessage())
                                                ->replyKeyboard($defaultBtns)
                                                ->send();
                                            throw new Exception($e->getMessage());
                                        }
                                    } elseif ($user->canLoadPicForRate()) {
                                        try {
                                            $user->blockLoadPicForRate();
                                            $scoreResult = $this->ratePicController->getRatePic($message['photo'][0]['file_id'], $this->languageCode);
                                            $chat
                                                ->html($scoreResult)
                                                ->replyKeyboard($defaultBtns)
                                                ->send();

                                        } catch (Exception $e) {
                                            $this
                                                ->loggerController
                                                ->log($e->getMessage());
                                            $chat
                                                ->html($e->getMessage())
                                                ->replyKeyboard($defaultBtns)
                                                ->send();
                                            throw new Exception($e->getMessage());
                                        }
                                    } elseif ($user->canSendPicForLongRate()) {
                                        try {
                                            $user->blockSendPicForLongRate();
                                            $scoreResult = $this->ratePicController->getRatePic($message['photo'][0]['file_id'], $this->languageCode, RatePicController::LONG);
                                            $chat
                                                ->html($scoreResult)
                                                ->replyKeyboard($defaultBtns)
                                                ->send();

                                        } catch (Exception $e) {
                                            $this
                                                ->loggerController
                                                ->log($e->getMessage());
                                            $chat
                                                ->html($e->getMessage())
                                                ->replyKeyboard($defaultBtns)
                                                ->send();
                                            throw new Exception($e->getMessage());
                                        }
                                    } else {
                                        $chat
                                            ->html(Texts::pressBtn(Replybtns::LOAD_FOTO_TEXT[$this->languageCode], $this->languageCode))
                                            ->replyKeyboard($defaultBtns)
                                            ->send();
                                        throw new Exception(Texts::pressBtn(Replybtns::LOAD_FOTO_TEXT[$this->languageCode], $this->languageCode), 228);
                                    }
                                }
                                if (isset($message['video'])) {
                                    if ($user->canLoadVideo()) {
                                        try {
                                            $this->loadVideo($message['video'], $chat->chat_id);
                                            //$user->blockLoadVideo();
                                            $chat
                                                ->message(Texts::UPLOADED[$this->languageCode])
                                                ->send();
                                            $this
                                                ->loggerController
                                                ->log(sprintf('Пользователь @%s(%s) загрузил видео', $user->username, $user->telegram_id));
                                            $this->dailyActionController->setAction(DailyActions::ACTION_LOAD_VIDEO, $user);
                                        } catch (Exception $e) {
                                            $this
                                                ->loggerController
                                                ->log($e->getMessage());
                                        }
                                    } else {
                                        $chat
                                            ->html(Texts::pressBtn(Replybtns::LOAD_VIDEO_TEXT[$this->languageCode], $this->languageCode))
                                            ->replyKeyboard($defaultBtns)
                                            ->send();
                                        throw new Exception(Texts::pressBtn(Replybtns::LOAD_VIDEO_TEXT[$this->languageCode], $this->languageCode), 228);
                                    }
                                }
                                if (isset($message['video_note'])) {
                                    if ($user->canLoadVideoNote()) {
                                        try {
                                            $this->loadVideoNote($message['video_note'], $chat->chat_id);
                                            //$user->blockLoadVideoNote();
                                            $chat
                                                ->message(Texts::UPLOADED[$this->languageCode])
                                                ->send();
                                            $this
                                                ->loggerController
                                                ->log(sprintf('Пользователь @%s(%s) загрузил кружок', $user->username, $user->telegram_id));
                                            $this->dailyActionController->setAction(DailyActions::ACTION_LOAD_VIDEO_NOTE, $user);
                                        } catch (Exception $e) {
                                            $this
                                                ->loggerController
                                                ->log($e->getMessage());
                                        }
                                    } else {
                                        $chat
                                            ->html(Texts::pressBtn(Replybtns::LOAD_VIDEO_NOTE_TEXT[$this->languageCode], $this->languageCode))
                                            ->replyKeyboard($defaultBtns)
                                            ->send();
                                        throw new Exception(Texts::pressBtn(Replybtns::LOAD_VIDEO_NOTE_TEXT[$this->languageCode], $this->languageCode), 228);
                                    }
                                }
                                if (isset($message['audio'])) {
                                    if ($user->canLoadAudio()) {
                                        try {
                                            $this->loadAudio($message['audio'], $chat->chat_id);
                                            //$user->blockLoadAudio();
                                            $chat
                                                ->message(Texts::UPLOADED[$this->languageCode])
                                                ->send();
                                            $this
                                                ->loggerController
                                                ->log(sprintf('Пользователь @%s(%s) загрузил аудио', $user->username, $user->telegram_id));
                                            $this->dailyActionController->setAction(DailyActions::ACTION_LOAD_AUDIO, $user);
                                        } catch (Exception $e) {
                                            $this
                                                ->loggerController
                                                ->log($e->getMessage());
                                        }
                                    } else {
                                        $chat
                                            ->html(Texts::pressBtn(Replybtns::LOAD_AUDIO_TEXT[$this->languageCode], $this->languageCode))
                                            ->replyKeyboard($defaultBtns)
                                            ->send();
                                        throw new Exception(Texts::pressBtn(Replybtns::LOAD_AUDIO_TEXT[$this->languageCode], $this->languageCode), 228);
                                    }
                                }
                                if (isset($message['voice'])) {
                                    if ($user->canLoadAudio()) {
                                        try {
                                            $this->loadAudio($message['voice'], $chat->chat_id);
                                            //$user->blockLoadAudio();
                                            $chat
                                                ->message(Texts::UPLOADED[$this->languageCode])
                                                ->send();
                                            $this
                                                ->loggerController
                                                ->log(sprintf('Пользователь @%s(%s) загрузил голосовое', $user->username, $user->telegram_id));
                                            $this->dailyActionController->setAction(DailyActions::ACTION_LOAD_AUDIO, $user);
                                        } catch (Exception $e) {
                                            $this
                                                ->loggerController
                                                ->log($e->getMessage());
                                        }
                                    } else {
                                        $chat
                                            ->html(Texts::pressBtn(Replybtns::LOAD_AUDIO_TEXT[$this->languageCode], $this->languageCode))
                                            ->replyKeyboard($defaultBtns)
                                            ->send();
                                        throw new Exception(Texts::pressBtn(Replybtns::LOAD_AUDIO_TEXT[$this->languageCode], $this->languageCode), 228);
                                    }
                                }
                            } catch (Exception $exception) {
                                if ($exception->getCode() == 228) {
                                    $chat
                                        ->html($exception->getMessage())
                                        ->replyKeyboard($defaultBtns)
                                        ->send();
                                }
                                throw new Exception($exception->getMessage());
                            }
                            break;
                    }
                } catch (Exception $e) {
                    throw new Exception($e);
                }
            }
        } catch (Exception) {
            file_put_contents('randomBot_error.json', sprintf('%s - %s - line %s - %s', $e->getCode(), $e->getMessage(), $e->getLine(), $e->getTraceAsString()));
        }
    }

    public function loadAudio(array $audio, int $chatId)
    {
        $this->audioController->save($audio['file_id'], $chatId, PostRep::AUDIO_TYPE);
    }

    public function loadVideoNote(array $note, int $chatId)
    {
        $this->videoController->save($note['file_id'], $chatId, PostRep::VIDEO_NOTE_TYPE);
    }

    public function loadVideo(array $video, int $chatId)
    {
        $this->videoController->save($video['file_id'], $chatId, PostRep::VIDEO_TYPE);
    }

    public function loadPhoto(array $photo, int $chatId)
    {
        $this->photoController->save($photo['file_id'], $chatId, PostRep::PHOTO_TYPE);
    }

    public function sendNotification(TelegraphChat $chat)
    {
        $chat
            ->html(sprintf("❗❗❗\n%s\n❗❗❗", Texts::NOTIFICATION[$this->languageCode][array_rand(Texts::NOTIFICATION[$this->languageCode])]))
            ->send();
    }

    public function successfulPayment(array $payment, TelegraphChat $chat, User $user)
    {
        $type = $payment['invoice_payload'];
        if ($type !== 'sub' || $type !== 'ban') {
            $type = explode('_', $payment['invoice_payload']);
        }
        switch ($type[0]) {
            case Subscriber::PAYLOAD:
                $this->subscriberRep->setSubscription($user->id);
                $chat
                    ->message(Texts::SUCCESS_SUB[$this->languageCode])
                    ->replyKeyboard(Replybtns::premiumBtns($this->languageCode))
                    ->send();
                $this
                    ->loggerController
                    ->log(sprintf('Пользователь @%s(%s) оформил подписку', $user->username, $user->telegram_id));
                break;
            case Blacklist::PAYLOAD:
                $this->userController->unBlockUser($chat->chat_id);
                $chat
                    ->message(Texts::YOU_ARE_BANNED[$this->languageCode])
                    ->send();
                break;
            case Roulette::PAYLOAD:
                $countRoulette = $type[1];
                $this
                    ->rouletteController
                    ->setAttempts($user, $countRoulette);
                break;
            case RatePicController::INVOICE_PAYLOAD:
                $chat
                    ->html(Texts::LONG_RATE_SUCC_PAYMENT[$this->languageCode])
                    ->send();
                $user->unblockSendPicForLongRate();
                break;
        }
    }
}
