<?php

namespace Modules\Auth\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\RefreshTokenRepository;
use Laravel\Passport\TokenRepository;
use Modules\Auth\app\Http\Requests\LoginRequest;
use Modules\Auth\app\Http\Resources\UserResource;
use Modules\Auth\app\Models\User;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('mobile', $request->mobile)->first();
        if (!$user->fcm_token || ($request->has('fcm_token' )&& $user->fcm_token != $request->fcm_token)) {
            $user->update([
                'fcm_token' => $request->fcm_token
            ]);
        }
        if (!$this->authenticated($request, $user)) {
            return apiResponse("the password you entered is wrong", null, 422);
        }
        $token = $user->createToken('token')->accessToken;
        return apiAuthResponse('You have logged in successfully', $token, new UserResource($user));
    }


    public function logout(Request $request): JsonResponse
    {
        $tokenId = $request->user()->token()->id;
        app(TokenRepository::class)->revokeAccessToken($tokenId);
        app(RefreshTokenRepository::class)->revokeRefreshTokensByAccessTokenId($tokenId);

        return apiResponse('You have logged out successfully');

    }

    public function getUserByToken(): JsonResponse
    {
        return apiResponse('user info', new UserResource(auth()->user()));
    }

    protected function authenticated(Request $request, $user): bool
    {
        return Hash::check($request->password, $user->password);
    }
}
