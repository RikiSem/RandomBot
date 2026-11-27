<?php

namespace App\Http\Bots\RandomBot\src;

use DefStudio\Telegraph\Keyboard\ReplyButton;
use DefStudio\Telegraph\Keyboard\ReplyKeyboard;

class Replybtns
{
    public const START_COMMAND = '/start';

    public const BUY_COMMAND = '/buy';

    public const RULES_COMMAND = '/rules';

    public const TERMS_COMMAND = '/terms';

    public const RANDOM_FOTO_TEXT = [
        Texts::RU => 'Случайное фото',
        Texts::EN => 'Random photo',
    ];

    public const RANDOM_VIDEO_TEXT = [
        Texts::RU => 'Случайное видео',
        Texts::EN => 'Random video',
    ];

    public const RANDOM_AUDIO_TEXT = [
        Texts::RU => 'Случайное аудио',
        Texts::EN => 'Random audio',
    ];

    public const RANDOM_VIDEO_NOTE_TEXT = [
        Texts::RU => 'Случайный кружок',
        Texts::EN => 'Random video message',
    ];

    public const LOAD_FOTO_TEXT = [
        Texts::RU => 'Загрузить фото',
        Texts::EN => 'Upload photo',
    ];

    public const LOAD_VIDEO_TEXT = [
        Texts::RU => 'Загрузить видео',
        Texts::EN => 'Upload video',
    ];

    public const LOAD_AUDIO_TEXT = [
        Texts::RU => 'Загрузить аудио',
        Texts::EN => 'Upload audio',
    ];

    public const ROULETTE_POST_TEXT = [
        Texts::RU => 'Крутить рулетку',
        Texts::EN => 'Run roulette',
    ];

    public const LOAD_VIDEO_NOTE_TEXT = [
        Texts::RU => 'Загрузить кружок',
        Texts::EN => 'Upload video message',
    ];

    public const BUY_PREM_TEXT = [
        Texts::RU => 'Полный доступ',
        Texts::EN => 'Full access',
    ];

    public const BAN_USER_TEXT = 'Заблокировать юзера';

    public const BAN_POST_TEXT = [
        Texts::RU => 'Заблокировать пост',
        Texts::EN => 'Block post',
    ];

    public const UNBAN_USER_TEXT = [
        Texts::RU => 'Разбан',
        Texts::EN => 'Unban',
    ];

    public const RATE_PIC_TEXT = [
        Texts::RU => 'Оценка фото от ИИ-девушки😈',
        Texts::EN => 'Rate pic by AI-women😈',
    ];

    public const SHORT_RATE_TEXT = [
        Texts::RU => 'Короткая оценка',
        Texts::EN => 'Short rate',
    ];

    public const LONG_RATE_TEXT = [
        Texts::RU => 'Подробная оценка',
        Texts::EN => 'Detailed rate',
    ];

    public const BACK_TEXT = [
        Texts::RU => 'Главная',
        Texts::EN => 'Main',
    ];

    public const MODERATION_APPROVE_TEXT = [
        Texts::RU => 'Одобрить',
        Texts::EN => 'Approve',
    ];

    public const MODERATION_REJECT_TEXT = [
        Texts::RU => 'Отклонить',
        Texts::EN => 'Reject',
    ];

    public const MODERATION_BAN_TEXT = [
        Texts::RU => 'Забанить юзера',
        Texts::EN => 'Ban user',
    ];

    public const USER_STATISTIC = 'Статистика за день';

    public const TEST_TEXT = 'Тест';

    public static function defaultBtns(string $languageCode): ReplyKeyboard
    {
        return ReplyKeyboard::make()->row([
            ReplyButton::make(self::RANDOM_FOTO_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_FOTO_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::LOAD_VIDEO_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_VIDEO_NOTE_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_AUDIO_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::BUY_PREM_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::ROULETTE_POST_TEXT[$languageCode]),
        ])->resize();
    }

    public static function premiumBtns($languageCode): ReplyKeyboard
    {
        return ReplyKeyboard::make()->row([
            ReplyButton::make(self::RANDOM_FOTO_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_FOTO_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::RANDOM_VIDEO_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_VIDEO_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::RANDOM_VIDEO_NOTE_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_VIDEO_NOTE_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::RANDOM_AUDIO_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_AUDIO_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::ROULETTE_POST_TEXT[$languageCode]),
        ])->resize();
    }

    public static function selectRateBtns($languageCode): ReplyKeyboard
    {
        return ReplyKeyboard::make()->row([
            ReplyButton::make(self::SHORT_RATE_TEXT[$languageCode]),
            ReplyButton::make(self::LONG_RATE_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::BACK_TEXT[$languageCode]),
        ])->resize();
    }

    public static function adminBtns($languageCode): ReplyKeyboard
    {
        return ReplyKeyboard::make()->row([
            ReplyButton::make(self::RANDOM_FOTO_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_FOTO_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::RANDOM_VIDEO_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_VIDEO_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::RANDOM_VIDEO_NOTE_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_VIDEO_NOTE_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::RANDOM_AUDIO_TEXT[$languageCode]),
            ReplyButton::make(self::LOAD_AUDIO_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::ROULETTE_POST_TEXT[$languageCode]),
            ReplyButton::make(self::RATE_PIC_TEXT[$languageCode]),
        ])->row([
            ReplyButton::make(self::BAN_USER_TEXT),
        ])->row([
            ReplyButton::make(self::TEST_TEXT)->webApp(
                'https://t.me/RandomniyChatBot'
            ),
        ])->resize();
    }

    public static function unBanBtns($languageCode): ReplyKeyboard
    {
        return ReplyKeyboard::make()
            ->row([
                ReplyButton::make(self::UNBAN_USER_TEXT[$languageCode]),
            ])
            ->resize();
    }

    public static function postInlineBtns(int $postId, $languageCode): array
    {
        return [
            'inline_keyboard' => [
                [
                    [
                        'text' => self::BAN_POST_TEXT[$languageCode],
                        'callback_data' => json_encode([
                            'type' => 1,
                            'fileId' => $postId,
                        ]),
                    ],
                ],
            ],
        ];
    }

    public static function postInLineModerationBtns(int $postId, $languageCode, $postUserId)
    {
        return [
            'inline_keyboard' => [
                [
                    [
                        'text' => sprintf('Post ID - %s', $postId),
                        'callback_data' => json_encode([
                            'type' => 2,
                            'modeType' => 1,
                            'fileId' => $postId,
                        ]),
                    ],
                ],
                [
                    [
                        'text' => self::MODERATION_APPROVE_TEXT[$languageCode],
                        'callback_data' => json_encode([
                            'type' => 2,
                            'modeType' => 1,
                            'fileId' => $postId,
                        ]),
                    ],
                    [
                        'text' => self::MODERATION_REJECT_TEXT[$languageCode],
                        'callback_data' => json_encode([
                            'type' => 2,
                            'modeType' => 2,
                            'fileId' => $postId,
                        ]),
                    ],
                ],
                [
                    [
                        'text' => self::MODERATION_BAN_TEXT[$languageCode],
                        'callback_data' => json_encode([
                            'type' => 3,
                            'userId' => $postUserId,
                        ]),
                    ],

                ],
            ],
        ];
    }
}
