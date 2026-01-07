<?php

namespace Modules\Auth\app\Http\Controllers;


use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Modules\Auth\app\Models\MobileVerification;

class SMSVerificationController extends Controller
{
    use RegistersUsers;

    public function verify(Request $request): JsonResponse
    {

        $verification_code = rand(1000, 9999);
        $gsm = $request->mobile;
        $record = MobileVerification::where('mobile', $gsm)->first();
        if ($record) {
            $record->update([
                'verification_code' => $verification_code,
            ]);
        } else {
            MobileVerification::create([
                'mobile' => $gsm,
                'verification_code' => $verification_code,
            ]);
        }

        if (Str::startsWith($gsm, "0")) {
            $gsm = "963" . substr($gsm, 1);
        } elseif (Str::startsWith($gsm, "+963")) {
            $gsm = "963" . substr($gsm, 4);
        }
        $message = "\"Your verification code is: $verification_code\"";

        $url = "https://services.mtnsyr.com:7443/general/MTNSERVICES/ConcatenatedSender.aspx?User=ppa277&Pass=dnat121717&From=Road Ride&Gsm=$gsm&Msg=$message&Lang=1";
        $response = Http::post($url);

        return apiResponse($message);
    }


}
