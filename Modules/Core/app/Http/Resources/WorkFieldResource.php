<?php

namespace Modules\Core\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkFieldResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $locale = auth()->user() ? auth()->user()->locale : 'en';
        return [
            'id' => $this->id,
            'name' => $this->getTranslation('name', $locale),
            'icon' => '/storage/' . $this->icon
        ];
    }

}
