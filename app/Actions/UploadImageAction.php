<?php

namespace App\Actions;

class UploadImageAction
{
    public static function execute($image, $path_name)
    {
        return $image->store($path_name, 'public');
    }
}
