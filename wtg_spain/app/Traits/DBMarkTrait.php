<?php

namespace App\Traits;

use App\Models\User;
use Carbon\Carbon;

/**
 * @property Carbon $created_at
 * @property int $created_by
 * @property Carbon $updated_at
 * @property int $updated_by
 *
 * @property User user_created
 * @property User user_updated
 */
trait DBMarkTrait
{
    public static function bootDBMarkTrait(): void
    {
        static::creating(function ($model) {
            /** @var DBMarkTrait $model */
            if (!$model->created_at) {
                $model->created_at = Carbon::now();
            }
        });

        static::updating(function ($model) {
            /** @var DBMarkTrait $model */
            $model->updated_at = Carbon::now();
        });
    }

    public function initializeDBMarkTrait(): void
    {
        $this->casts['created_at'] = 'datetime';
        $this->casts['updated_at'] = 'datetime';
        $this->hidden[] = 'user_created';
        $this->hidden[] = 'user_updated';
    }
}
