<?php

namespace App\Filament\Resources\NotificationResource\Pages;

use App\Filament\Resources\NotificationResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Actions;
use Modules\Auth\app\Models\User;
use Modules\Core\app\Http\Controllers\FirebaseNotificationController;
use Modules\Core\app\Models\Notification;
use Modules\Core\app\Models\UserNotification;

class CreateNotification extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;

    protected static string $resource = NotificationResource::class;

    protected function afterCreate(): void
    {
        $notification = Notification::find($this->record->getKey());
        $user = UserNotification::where(['notification_id' => $notification->id])->first();
        $user = User::find($user)->first();

        if ($user->locale == 'en') {
            $push_notification = [
                "title" => $notification['title']['en'],
                "body" => $notification['body']['en'],
            ];
        } else {
            $push_notification = [
                "title" => $notification['title']['ar'],
                "body" => $notification['body']['ar'],
            ];
        }
        FirebaseNotificationController::send($push_notification, $user);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
        ];
    }
}
