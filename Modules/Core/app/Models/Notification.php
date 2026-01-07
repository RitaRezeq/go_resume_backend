<?php

namespace Modules\Core\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Modules\Auth\app\Models\User;
use Spatie\Translatable\HasTranslations;

class Notification extends Model implements HasMedia
{
    use InteractsWithMedia, HasTranslations;

    public $fillable = [
        'title',
        'body',
        'image',
        'is_read'
    ];
    public $translatable = [
        'title',
        'body'
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_notifications');
    }

}
