<?php

namespace App\Http\Bots\RandomBot\src;

use App\Models\Subscriber;

class Texts
{
    public const EN = 'en';
    public const RU = 'ru';
    public const PARTNER_PERCENT = 50;

    public const UPLOAD_CONTENT = [
        self::RU => 'Загрузите файл',
        self::EN => 'Upload file'
    ];

    public const WHAT = [
        self::RU => 'Что?',
        self::EN => 'What?'
    ];

    public const YOU_HAVE_SUB = [
        self::RU => 'У вас уже оформлена подписка',
        self::EN => 'You already have a subscription'
    ];

    public const RULES_DESCRIPTION = [
        self::RU => 'За нарушение правил может последовать блокировка',
        self::EN => 'Violating the rules may result in blocking'
    ];

    public const ROULETTE_RULES_DESCRIPTION = [
        self::RU => 'Правила: %s',
        self::EN => 'Rules: %s'
    ];

    public const ROULETTE_ATTEMPTS = [
        self::RU => 'У вас круток: <b>%s</b>',
        self::EN => 'You have attempts: <b>%s</b>'
    ];
    public const UNKNOWN_USER = [
        self::RU => 'Неизвестный',
        self::EN => 'Unknown'
    ];

    public const UPLOADED = [
        self::RU => 'Загружено',
        self::EN => 'Uploaded'
    ];

    public const SUCCESS_SUB = [
        self::RU => 'Поздравляем, подписка активирована на месяц!',
        self::EN => 'Congratulations, your subscription is activated for a month!'
    ];

    public const YOU_ARE_BANNED = [
        self::RU => 'Вы забанены',
        self::EN => 'You are banned'
    ];

    public const POST_HAS_BEEN_BLOCKED = [
        self::RU => 'Пост заблокирован.',
        self::EN => 'The post has been blocked.'
    ];

    public const U_ARE_BLOCKED = [
        self::RU => "Вы заблокированы\n Причина - %s",
        self::EN => "You are blocked\n Reason - %s",
    ];
    public const OK_TEXT = [
        Texts::RU => 'Хорошо',
        Texts::EN => 'Ok'
    ];

    public const SELECT_RATE_TYPE = [
        Texts::RU => 'Выбери оценку',
        Texts::EN => 'Choose rate'
    ];

    public const LONG_RATE_SUCC_PAYMENT = [
        Texts::RU => 'Отлично, теперь снова выберите подробную оценку и отправьте фото',
        Texts::EN => 'Great, now select the detailed rating again and send the photo'
    ];

    public const RULES = [
        self::RU => [
            '1 - Не загружать рекламу',
            '2 - Не загружать клоны одного и того же фото/видео',
            '3 - Не загружать ЦП'
        ],
        self::EN => [
            '1 - dont load ads',
            '2 - dont load similar content',
            '3 - dont load CP'
        ]
    ];

    public const END_SHOW_LIMIT = [
        self::RU => "Лимит бесплатных фото на сегодня исчерпан 🔥\nРазблокируй видео, кружки, голосовые и безлимит за 250 ⭐️/месяц!",
        self::EN => "Daily free photo limit reached 🔥\nUnlock videos, video messages, voice messages & unlimited for 250 ⭐️/month!",
    ];

    public const END_LOAD_LIMIT = [
        self::RU => "Лимит бесплатной загрузки контента на сегодня исчерпан 🔥\nРазблокируй безлимитные загрузки + видео/кружки/голосовые за 250 ⭐️/месяц!",
        self::EN => "Daily free content upload limit reached 🔥\nUnlock unlimited uploads + videos/video messages/voice messages for 250 ⭐️/month!",
    ];

    public const SUB_END = [
        self::RU => 'У вас не оформлена подписка или она истекла',
        self::EN => 'You do not have a subscription or it has expired',
    ];

    public const TERMS = [
        self::RU => "Используя данный бот, вы автоматически соглашаетесь в положениями пользовательского соглашения.\nТекст пользовательского соглашения доступен ниже.\nhttps://docs.google.com/document/d/1TNsyVFcinzruBtW_MRIB9seAoTHsUyLjKTUWjX02bRg/edit?usp=sharing",
        self::EN => "By using this bot, you automatically agree to the terms of the user agreement.\nThe text of the user agreement is available below.\nhttps://docs.google.com/document/d/1TNsyVFcinzruBtW_MRIB9seAoTHsUyLjKTUWjX02bRg/edit?usp=sharing",
    ];
    public const ROULETTE_RULES = [
        self::RU => 'У вас есть возможность получить из рулетки то, что доступно только по подписке на бота. Это может быть как фото, так и видео, кружок или голосовое. Также, можно выиграть бесплатную подписку на месяц, удачи)',
        self::EN => 'You have the chance to win something from the roulette that`s only available with a bot subscription. This could be a photo, a video, a video message or a voice message. You can also win a free month`s subscription. Good luck!',
    ];
    public const NOTIFICATION = [
        self::RU => [
            "Оформи подписку и получишь доступ к сотням <u>видео</u>, <u>аудио</u>, <u>кружкам</u>\nЖми -> /buy",
            "В боте появилась рулетка, где за 50 звезд можно выбить контент, который недоступен без подписки.",
            "Псс, хочешь зарабатывать пассивно? Ты можешь стать участником партнерской программы и получать 50% от трат тех, кто пройдет по твоей ссылке и купит подписку\nДля этого нажми на название бота и выбери `Партнерская программа`",
            "Если ты пользовался ботом, оставь честную оценку и отзыв о своём опыте на MiniTelegram.\nСсылка: https://minitelegram.com/r/oaAvaRwof8k7upUMw4Cg6COi",
            "У бота с рандомным контентом появился бот для общения с рандомными людьми, залетай.\nБот: @RandomniyChatBot",
        ],
        self::EN => [
            "Subscribe and get access to hundreds of <u>videos</u> (including 18+), <u>audio</u>, <u>video message</u>\nClick here -> /buy",
            "The bot now features a roulette where you can win content unavailable without a subscription for 50 stars. It also features a jackpot in the form of a monthly bot subscription.",
            "Psst, want to earn passively? You can join our affiliate program and receive 50% of the sales from anyone who clicks your link and buys a subscription. To do this, click on the bot name and select 'Affiliate Program'.",
            "If you've used the bot, please leave an honest rating and review of your experience on MiniTelegram..\nLink: https://minitelegram.com/r/oaAvaRwof8k7upUMw4Cg6COi"
            ]
    ];

    public const DAILY_STATS = "<b>Статистика за день</b>\n\n<b>Просмотрено картинок:</b> %s,\n<b>Просмотрено видео:</b> %s,\n<b>Просмотрено кружков:</b> %s,\n<b>Прослушано аудио:</b> %s,\n<b>Всего просмотрено:</b> %s,\n\n<b>Загружено фото:</b> %s,\n<b>Загружено видео:</b> %s,\n<b>Загружено кружков:</b> %s,\n<b>Загружено аудио:</b> %s,\n<b>Загружено всего:</b> %s";

    public const NOT_ENOUGH_ROULETTE_ATTEMPTS = [
        self::RU => 'У вас не хватает круток для запуска рулетки. Можете купить либо одну крутку, либо пак из 10/20/50 круток.',
        self::EN => 'You donёt have enough spins to spin the roulette. You can buy either a single spin or a pack of 10/20/50 spins.',
    ];

    public static function greatingText(string $username, string $languageCode): string
    {
        switch ($languageCode) {
            case Texts::RU:
                $result = sprintf("Привет, <strong>%s</strong>", $username);
                break;
            case Texts::EN:
                $result = sprintf("Hi, <strong>%s</strong>", $username);
                break;
        }
        return $result;
    }

    public static function pressBtn(string $btn, string $languageCode)
    {
        switch ($languageCode) {
            case Texts::RU:
                $result = sprintf('Cначала нажми кнопку <strong>%s</strong>', $btn);
                break;
            case Texts::EN:
                $result = sprintf('First press button <strong>%s</strong>', $btn);
                break;
        }
        return $result;
    }

    public static function getSubDescription(string $languageCode)
    {
        switch ($languageCode) {
            case Texts::RU:
                $result = sprintf(Subscriber::DESCRIPTION[$languageCode] . "\nПодписка оформляется на <strong>месяц</strong> и стоит <strong><u>%s</u></strong> Telegram Start", Subscriber::PRICE);
                break;
            case Texts::EN:
                $result = sprintf(Subscriber::DESCRIPTION[$languageCode] . "\nThe subscription is for a <strong>month</strong> and costs <strong><u>%s</u></strong> Telegram Start", Subscriber::PRICE);
                break;
        }

        return $result;
    }
}
