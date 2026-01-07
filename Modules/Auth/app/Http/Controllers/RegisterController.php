<?php

namespace Modules\Auth\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Modules\Applicant\app\Models\Applicant;
use Modules\Auth\app\Http\Requests\VerifyAndRegisterRequest;
use Modules\Auth\app\Http\Resources\UserResource;
use Modules\Auth\app\Models\MobileVerification;
use Modules\Auth\app\Models\User;
use Modules\Company\app\Models\Company;
use Modules\Core\app\Actions\CreateNotificationAction;
use Modules\Core\app\Http\Controllers\FirebaseNotificationController;

class RegisterController extends Controller
{

    use RegistersUsers;


//    //Has no use currently
//    public function register(Request $request): JsonResponse
//    {
//        $this->validator($request->all())->validate();
//        return response()->json("User Needs Verification", true, null);
//    }

    public function verifyAndRegister(VerifyAndRegisterRequest $request): JsonResponse
    {
        $storedVerificationCode = MobileVerification::where('mobile', $request->mobile)->first();
        if ($storedVerificationCode["verification_code"] == $request->verification_code) {
            $data = $request->validated();
            $data['password'] = Hash::make($data['password']);
            $is_company = $data['is_company'];
            unset($data['is_company']);
            $user = User::create($data);
            if ($is_company) {
                Company::create(['user_id' => $user->id]);
            } else {
                Applicant::create(['user_id' => $user->id]);
            }
            $this->guard()->login($user);
            $accessToken = $user->createToken('authToken')->accessToken;
            $notification = [
                'title' => [
                    'en' => "Hey There!",
                    'ar' => "مرحبا بك!"
                ],
                "body" => [
                    'en' => "Welcome to go resume platform! we are happy to add you to big family",
                    'ar' => "مرحباً بك في منصة استئناف العمل! نحن سعداء بإضافتك إلى عائلتنا"
                ],
            ];
            $res = FirebaseNotificationController::send($notification, $user);
            if ($res) {
                CreateNotificationAction::execute($notification, $user->id);
            }
            $user->sms_verified_at = now();
            $user->save();
            return apiAuthResponse("user created successfully", $accessToken, new UserResource($user), 201);
        }
        return apiResponse("SMS verification failed", null, 403);
    }

}
