<?php

namespace Modules\Applicant\Policies;

use Illuminate\Support\Facades\Auth;
use Modules\Auth\app\Models\User;

class ApplicantPolicy
{

//    public static function create(): bool
//    {
//        $auth_user = Auth::user();
//        return $auth_user->can('add user');
//    }
//
//    public static function update(User $user): bool
//    {
//        $auth_user = Auth::user();
//        return $user != $auth_user &&  $auth_user->can('add user');
//    }
//
//
//    public static function delete(User $user): bool
//    {
//        $auth_user = Auth::user();
//        return $auth_user->can('delete user') && $user != $auth_user;
//    }

}
