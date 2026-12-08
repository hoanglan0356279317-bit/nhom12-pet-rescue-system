<?php

namespace App\Models\Concerns;

trait HasCode
{
    // Model khai báo tiền tố: protected static string $codePrefix = 'DN';
    protected static function bootHasCode(): void
    {
        static::created(function ($model) {
            $model->forceFill([
                'code' => static::$codePrefix . str_pad($model->id, 4, '0', STR_PAD_LEFT),
            ])->saveQuietly();
        });
    }
}