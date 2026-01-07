<?php

namespace Modules\Applicant\Actions;


use App\Actions\UpdateImageAction;

class ApplicantUpdateAction
{

    public static function execute($applicant, $user, $data): void
    {
        if (isset($data['cover_image']))
            $data['cover_image'] = UpdateImageAction::execute($data, 'cover_image', $user->cover_image, 'applicant/cover_images');

        if (isset($data['profile_image']))
            $data['profile_image'] = UpdateImageAction::execute($data, 'profile_image', $user->profile_image, 'applicant/profile_images');

        if (isset($data['skills'], $data)) {
            $applicant->skills()->sync($data['skills']);
            unset($data['skills']);
        }
        $user->update(array_filter($data));
        $applicant->update(array_filter($data));
    }
}
