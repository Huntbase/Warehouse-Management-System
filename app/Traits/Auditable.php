<?php

namespace App\Traits;

use App\Models\AuditLogUser;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            self::log('created', $model);
        });

        static::updated(function ($model) {
            self::log('updated', $model);
        });

        static::deleted(function ($model) {
            self::log('deleted', $model);
        });
    }

    protected static array $auditHidden = ['password', 'remember_token'];

    protected static function log($action, $model)
    {
        if ($action === 'updated') {
            $changes = Arr::except($model->getDirty(), self::$auditHidden);
            $passwordChanged = $model->isDirty('password');
            if (empty($changes) && !$passwordChanged) return;

            $before = array_intersect_key(Arr::except($model->getOriginal(), self::$auditHidden), $changes);
            $after  = $changes;
            if ($passwordChanged) $after['password'] = '[changed]'; // penanda saja, tanpa nilai

            $after['user_name'] = $model->user_name ?? null;

            $description = json_encode([
                'before' => $before,
                'after'  => $after,
            ]);
        } elseif ($action === 'deleted') {
            $description = json_encode(Arr::except($model->getOriginal(), self::$auditHidden));
        } else {
            $description = json_encode(Arr::except($model->getAttributes(), self::$auditHidden));
        }

        AuditLogUser::create([
            'user_id'    => Auth::user()?->user_id,
            'user_name'  => Auth::user()?->user_name,
            'action'     => $action,
            'entity_type' => class_basename($model),
            'entity_id'   => $model->getKey(),
            // disimpan sebagai teks agar tetap terbaca setelah target dihapus
            'entity_label' => match (class_basename($model)) {
                'Produk' => $model->nama_barang,
                'User'   => $model->user_name,
                default  => null,
            },
            'description' => $description,
        ]);
    }
}
