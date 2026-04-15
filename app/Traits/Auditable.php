<?php

namespace App\Traits;

use App\Services\AuditService;
use Illuminate\Database\Eloquent\Model;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function (Model $model) {
            AuditService::log('Create', $model, $model->toArray());
        });

        static::updated(function (Model $model) {
            $changes = $model->getChanges();
            $original = [];
            foreach ($changes as $key => $value) {
                $original[$key] = $model->getOriginal($key);
            }

            AuditService::log('Update', $model, [
                'changes' => $changes,
                'original' => $original,
            ]);
        });

        static::deleted(function (Model $model) {
            AuditService::log('Delete', $model, $model->toArray());
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function (Model $model) {
                AuditService::log('Restore', $model);
            });
        }
    }
}
