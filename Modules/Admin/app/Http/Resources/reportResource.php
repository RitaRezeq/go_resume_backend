<?php

namespace Modules\Admin\app\Http\Resources;

use Illuminate\Http\Request;

class reportResource extends \Illuminate\Http\Resources\Json\JsonResource
{
    public function toArray(Request $request): array
    {

        return [
            'category' => $this->category,
            'description' => $this->description,
            'reported' => $this->reported,
            'reporter' => $this->reporter
        ];
    }
}
