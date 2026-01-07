<?php

namespace App\Actions;

use Illuminate\Support\Facades\Storage;

class UpdateImageAction
{
    public static function execute($data, $image_name, $old_image_path, $folder_name, $custom_name = null)
    {
        if (!is_string($data[$image_name])) {
            $image_path = UploadImageAction::execute($data[$image_name], $folder_name);
            if ($custom_name != null) {
                $data[$custom_name] = $image_path;
            } else {
                $data[$image_name] = $image_path;
            }
            if ($old_image_path != null) {
                Storage::disk('public')->delete($old_image_path);
            }
        } else {
            unset($data[$image_name]);
        }
        return $data[$image_name];
    }

}
