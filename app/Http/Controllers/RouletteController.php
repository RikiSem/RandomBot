<?php

namespace App\Http\Controllers;

use App\Http\Reps\SubscriberRep;
use App\Models\Roulette;
use App\Models\TelegraphChat;
use App\Models\User;
use Exception;

class RouletteController extends Controller
{
    private PhotoController $photoController;

    private VideoController $videoController;

    private AudioController $audioController;

    private SubscriberRep $subscriberRep;

    private LoggerController $loggerController;

    protected const JACKPOT_NUM = 1200;

    public function __construct(
        PhotoController $photoController,
        VideoController $videoController,
        AudioController $audioController,
        SubscriberRep $subscriberRep,
        LoggerController $loggerController
    ) {
        $this->photoController = $photoController;
        $this->videoController = $videoController;
        $this->audioController = $audioController;
        $this->subscriberRep = $subscriberRep;
        $this->loggerController = $loggerController;
    }

    public function sendRouletteInvoice(TelegraphChat $chat, int $count)
    {
        $chat->invoice(Roulette::TITLE)
            ->description(sprintf(Roulette::DESCRIPTION, $count))
            ->currency(Roulette::CURRENCY)
            ->payload(sprintf('%s_%s', Roulette::PAYLOAD, $count))
            ->addItem(
                Roulette::CURRENCY,
                Roulette::PRICE * $count
            )
            ->send();
    }

    public function sendRoulettePackInvoice($chat)
    {
        $this->sendRouletteInvoice($chat, 1);

        $chat->invoice(Roulette::TITLE)
            ->description(sprintf(Roulette::DESCRIPTION_PACK, 10, 100))
            ->currency(Roulette::CURRENCY)
            ->payload(Roulette::PAYLOAD_X10)
            ->addItem(
                Roulette::CURRENCY,
                Roulette::PRICE_X10
            )
            ->send();
        $chat->invoice(Roulette::TITLE)
            ->description(sprintf(Roulette::DESCRIPTION_PACK, 20, 250))
            ->currency(Roulette::CURRENCY)
            ->payload(Roulette::PAYLOAD_X20)
            ->addItem(
                Roulette::CURRENCY,
                Roulette::PRICE_X20
            )
            ->send();
        $chat->invoice(Roulette::TITLE)
            ->description(sprintf(Roulette::DESCRIPTION_PACK, 50, 1000))
            ->currency(Roulette::CURRENCY)
            ->payload(Roulette::PAYLOAD_X50)
            ->addItem(
                Roulette::CURRENCY,
                Roulette::PRICE_X50
            )
            ->send();
    }

    public function send(TelegraphChat $chat, string $languageCode, bool $protected = true)
    {
        try {
            $resultNum = rand(-1200, 1200);
            if ($resultNum >= -1200 && $resultNum < 300) {
                $this->photoController->send(
                    $chat,
                    $protected,
                    $languageCode
                );
                $this->loggerController->log(
                    sprintf('Пользователь @%s(%s) крутанул рулетку и ему выпало фото', $chat->name, $chat->chat_id)
                );
            } elseif ($resultNum >= 300 && $resultNum < 600) {
                $this->videoController->send(
                    $chat,
                    $protected,
                    $languageCode
                );
                $this->loggerController->log(
                    sprintf('Пользователь @%s(%s) крутанул рулетку и ему выпало видео', $chat->name, $chat->chat_id)
                );
            } elseif ($resultNum >= 600 && $resultNum < 900) {
                $this->videoController->sendNote(
                    $chat,
                    $protected,
                    $languageCode
                );
                $this->loggerController->log(
                    sprintf('Пользователь @%s(%s) крутанул рулетку и ему выпал кружок', $chat->name, $chat->chat_id)
                );
            } elseif ($resultNum >= 900 && $resultNum < 1200) {
                $this->audioController->send(
                    $chat,
                    $protected,
                    $languageCode
                );
                $this->loggerController->log(
                    sprintf('Пользователь @%s(%s) крутанул рулетку и ему выпало аудио', $chat->name, $chat->chat_id)
                );
            } elseif ($resultNum === self::JACKPOT_NUM) {
                $chat
                    ->html("Победа!\nВы выиграли джекпот в виде бесплатной месячной подписки")
                    ->send();
                $this->subscriberRep->setSubscription($chat->chat_id);
                $this->loggerController->log(
                    sprintf('Пользователь @%s(%s) крутанул рулетку и выиграл джекпот', $chat->name, $chat->chat_id)
                );
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function setAttempts(User $user, int $attemptsCount)
    {
        $params = $user->getUserParams();
        $params[Roulette::PARAMS_KEY] = $params[Roulette::PARAMS_KEY] + $attemptsCount;
        $user->setUserParams($params);
    }

    public function getUserAttempts(User $user): int
    {
        return (int) $user->getUserParams()[Roulette::PARAMS_KEY];
    }

    public function userHasAttempts(User $user): bool
    {
        return (int) $user->getUserParams()[Roulette::PARAMS_KEY] > 0;
    }

    public function decreaseRouletteAttempts(User $user)
    {
        $params = $user->getUserParams();
        $params[Roulette::PARAMS_KEY] = (int) $params[Roulette::PARAMS_KEY] - 1;
        $user->setUserParams($params);
    }
}
