<?php

namespace App\Http\Controllers;

use App\Http\Reps\BotRep;
use App\Http\Reps\ChatRep;
use App\Http\Reps\UserRep;
use App\Jobs\LoggerSender;
use App\Models\Roulette;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ApiController extends Controller
{
    public function __construct(
        public ResponseController $responseController,
    ){}

    public function verify(Request $request, BotRep $botRep)
    {
        /*parse_str($request['data'], $data);
        $hash = $data['hash'];
        unset($data['hash']);
        unset($data['signature']);

        $dataCheckString = implode("\n", array_map(
            fn ($key, $value) => "$key=$value",
            array_keys($data),
            $data
        ));
        $secretKey = hash_hmac('sha256', $botRep->getBotByName(BotRep::BOT_NAME)->token, 'WebAppData', true);
        $calculatedHash = hash_hmac('sha256', $dataCheckString, $secretKey);

        $result = hash_equals($hash, $calculatedHash);*/
        $result = true;

        return response()->json([
            'OK' => $result,
        ])->send();
    }

    public function getRandom(Request $request, FileController $fileController, UserRep $userRep, LoggerController $loggerController)
    {
        try {
            $user = $userRep->getUser($request->userTelegramId);
            $params = $user->getUserParams();
            if ($params[Roulette::PARAMS_KEY] - 1 < 0) {
                throw new \Exception('Слишком мало круток, необходимо пополнить', 401);
            }
            $params[Roulette::PARAMS_KEY] = $params[Roulette::PARAMS_KEY] - 1;
            $user->setUserParams($params);
            $result = [];
            $file = $fileController->getRandomFileLink();
            $result['result'] = $this->responseController->makeRouletteResponse($file, $user);
            LoggerSender::dispatch(
                sprintf('Пользователь @%s(%s) смотрит случайный контент с id %s', $user->username, $user->telegram_id, $file['link']['id']),
            );

            return response()->json($result)->send();
        } catch (\Exception $e) {
            return response(sprintf('Упс - %s', $e->getMessage()), $e->getCode() ?? 400)->send();
        }
    }

    public function getContent(Request $request, FileController $fileController, UserRep $userRep, LoggerController $loggerController): Response|JsonResponse|ResponseFactory
    {
        try {
            $user = $userRep->getUser($request->userTelegramId);
            $result = [];
            $contentData = $fileController->getFileLink($request->contentType);
            $result['result'] = $this->responseController->makeContentResponse(
                $contentData,
                $userRep->getUser($contentData['author_id'])
            );
            LoggerSender::dispatch(
                sprintf('Пользователь @%s(%s) смотрит контент типа: %s(%s)', $user->username, $user->telegram_id, $request->contentType, $contentData['id'])
            );

            return response()->json($result)->send();
        } catch (\Exception $e) {
            return response(sprintf('Упс - %s', $e->getMessage()), 400)->send();
        }
    }

    public function getUser(Request $request, UserRep $userRep): Response|JsonResponse|ResponseFactory
    {
        $user = $userRep->firstOrCreate((int) $request->userId, $request->username ?? 'UnknownUser');
        $response = $this->responseController->makeUserResponse($user);

        return response()->json($response)->send();
    }

    public function sendInvoice(Request $request, RouletteController $rouletteController, PaymentController $paymentController, ChatRep $chatRep, BotRep $botRep)
    {
        try {
            $chat = $chatRep->firstOrCreate(
                $request->userId,
                $request->username,
                $botRep->getBotByName(BotRep::BOT_NAME)->id
            );
            switch ($request->invoiceType) {
                case 'roulette':
                    $rouletteController->sendRouletteInvoice($chat, $request->rouletteCount);
                    break;
                case 'subscribe':
                    $paymentController->sendSubInvoice($chat);
                    break;
            }
            return response()->json('OK')->send();
        } catch (\Exception $e) {
            return response(sprintf('Упс - %s', $e->getMessage()), 400)->send();
        }
    }
}
