<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasPublicId
{
    public static function bootHasPublicId(): void
    {
        static::creating(function ($model) {
            $model->public_id = Str::uuid()->toString();
        });
    }
}
