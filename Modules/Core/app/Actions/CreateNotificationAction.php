<?php

namespace Modules\Core\app\Actions;

use Modules\Core\app\Models\Notification;
use Modules\Core\app\Models\UserNotification;

class CreateNotificationAction
{
    public static function execute($notification_body, $user_id)
    {
        $notification = Notification::create($notification_body);
        UserNotification::create([
            'notification_id' => $notification->id,
            'user_id' => $user_id
        ]);
        return $notification;
    }
}
