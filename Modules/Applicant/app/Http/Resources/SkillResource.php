<?php

namespace Modules\Applicant\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $locale = auth()->user() ? auth()->user()->locale : 'en';
        return [
            'id' => $this->id,
            'name' => $this->getTranslation('name', $locale),
            'type' => $this->getTranslation('type', $locale),
            'icon' => $this->icon ? url('storage/' . $this->icon) : null,
            'work_field_id' => $this->work_field_id,
        ];
    }
}
