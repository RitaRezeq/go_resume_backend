<?php

namespace Modules\Core\app\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\app\Models\User;

class NotificationResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $userId = $this->pivot->user_id;
        $user = User::find($userId);
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'user_image' => $user->profile_image ? '/storage/' . $user->profile_image : null,
            'is_read' => $this->is_read,
            'created_at' => $this->created_at,
            'image' => $this->image ? '/storage/' . $this->image : null
        ];
    }

}
