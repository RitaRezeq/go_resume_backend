<?php

namespace Modules\Core\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Auth\app\Models\User;
use Modules\Core\app\Actions\CreateNotificationAction;
use Modules\Core\app\Http\Resources\NotificationResource;


class NotificationController extends Controller
{
    public function myNotifications(Request $request): JsonResponse
    {
        $notifications = auth()->user()->user_notifications()
            ->orderBy('created_at', 'desc')
            ->paginate($request->items_per_page);


        $response = apiResponse('all Notifications', NotificationResource::collection($notifications));

        $this->markNotificationsAsRead($notifications);

        return $response;
    }

    protected function markNotificationsAsRead($notifications)
    {
        // Use the afterSendingResponse callback to mark as read
        app()->terminating(function () use ($notifications) {
            foreach ($notifications as $notification) {
                $notification->is_read = 1;
                $notification->save();
            }
        });
    }

    public function sendPushNotification(Request $request, User $user): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string'],
            'body' => ['required', 'string']
        ]);

        $notification = [
            "title" => $data['title'],
            "body" => $data['body'],
        ];
        $res = FirebaseNotificationController::send($notification, $user);
        if ($res) {
            $notification = CreateNotificationAction::execute($notification, $user->id);
        }
        return apiResponse('Notification has been Sent', $notification);
    }
}
