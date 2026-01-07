<?php

namespace Modules\Core\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Google_Client;
use Modules\Auth\app\Models\User;

class FirebaseNotificationController extends controller
{

    public static function send($notification, User $user): bool|string
    {

        $credentials_filepath = base_path("\Modules\Core\ServiceAccount\admin-sdk.json");;
        $client = new Google_Client();
        $client->setAuthConfig($credentials_filepath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $api_url = 'https://fcm.googleapis.com/v1/projects/go-resume-30a5c/messages:send';
        $client->refreshTokenWithAssertion();
        $token = $client->getAccessToken();
        $access_token = $token['access_token'];
        $headers = [
            "Authorization: Bearer $access_token",
            'Content-Type: application/json'
        ];

        $data['notification'] = $notification;

        $data['token'] = $user->fcm_token;

        $payload['message'] = $data;
        $payload = json_encode($payload);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $res = curl_exec($ch);
        curl_close($ch);
        return $res;
    }


}
