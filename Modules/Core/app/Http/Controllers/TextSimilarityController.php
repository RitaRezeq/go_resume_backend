<?php

namespace Modules\Core\app\Http\Controllers;

use Illuminate\Routing\Controller;

class TextSimilarityController extends Controller
{
    public static function findSimilarity($text1, $text2)
    {
        $api_url = 'http://91.144.20.79:64176/similarity/';

        $headers = [
            'Content-Type: application/json'
        ];
        $payload = json_encode([
            'text1' => $text1,
            'text2' => $text2,
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $res = curl_exec($ch);
        curl_close($ch);
        return json_decode($res)->similarity;
    }

}
