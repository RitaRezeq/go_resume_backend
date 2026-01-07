<?php

namespace Modules\Company\Actions;

use App\Actions\UpdateImageAction;

class CompanyUpdateAction
{

    public static function execute($user,$data): void
    {
        $company = $user->company;
        if (isset($data['cover_image']))
            $data['cover_image'] = UpdateImageAction::execute($data, 'cover_image', $user->cover_image, 'company/cover_images');

        if (isset($data['profile_image']))
            $data['profile_image'] = UpdateImageAction::execute($data, 'profile_image', $user->profile_image, 'company/profile_images');
        $user->update(array_filter($data));
        $company->update(array_filter($data));
    }
}
