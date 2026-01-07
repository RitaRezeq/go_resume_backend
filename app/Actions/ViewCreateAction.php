<?php

namespace App\Actions;


use Modules\Core\app\Models\View;

class ViewCreateAction
{
    public static function execute($viewer_id, $viewed_id)
    {
        return View::firstOrCreate([
            'viewer_id' => $viewer_id,
            'viewed_id' => $viewed_id,
        ]);
    }
}
