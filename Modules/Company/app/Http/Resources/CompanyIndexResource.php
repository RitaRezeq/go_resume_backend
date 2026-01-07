<?php

namespace Modules\Company\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyIndexResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $this->user;
        return [
            'id' => $this->id,
            'full_name' => $user->full_name,
            'location' => $this->location,
            'profile_image' => $user->profile_image,
        ];
    }
}
