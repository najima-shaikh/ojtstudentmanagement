<?php

namespace App\Services;

use App\Models\SmsNotification;

class NotificationService
{
    public static function send(int $userId, string $title, string $message, string $type = 'info', ?string $link = null): SmsNotification
    {
        return SmsNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
        ]);
    }
}
