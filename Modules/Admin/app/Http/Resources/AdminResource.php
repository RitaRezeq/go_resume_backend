<?php

namespace Modules\Admin\app\Http\Resources;

use Illuminate\Http\Request;

class AdminResource extends \Illuminate\Http\Resources\Json\JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
        ];
    }
}
