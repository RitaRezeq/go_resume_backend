<?php

namespace Modules\Auth\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Auth\app\Http\Resources\UserResource;

class UserController extends Controller
{
    public function changeLocale(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();
        $request = $request->validate(['locale' => 'required|in:en,ar']);
        $user->update(['locale' => $request['locale']]);
        return apiResponse('user details', new  UserResource($user));

    }
}
