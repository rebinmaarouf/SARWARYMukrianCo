<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait HasAudit
{
    /**
     * Sensitive attributes that must NEVER be recorded in forensic audit logs.
     */
    private static array $auditRedactedFields = [
        'password',
        'remember_token',
        'two_factor_code',
        'two_factor_expires_at',
        'two_factor_secret',
    ];

    protected static function sanitizeAuditPayload(?array $data): ?array
    {
        if ($data === null) {
            return null;
        }
        foreach (self::$auditRedactedFields as $field) {
            unset($data[$field]);
        }
        return $data;
    }

    public static function bootHasAudit()
    {
        static::created(function ($model) {
            $model->logActivity('created', null, self::sanitizeAuditPayload($model->getAttributes()));
        });

        static::updated(function ($model) {
            $before = self::sanitizeAuditPayload(array_intersect_key($model->getOriginal(), $model->getDirty()));
            $after = self::sanitizeAuditPayload($model->getDirty());
            
            // Don't log if only timestamps or redacted auth tokens changed
            unset($before['updated_at'], $after['updated_at']);
            
            if (is_array($after) && count($after) > 0) {
                $model->logActivity('updated', $before, $after);
            }
        });

        static::deleted(function ($model) {
            $action = method_exists($model, 'isForceDeleting') && $model->isForceDeleting() ? 'permanently_deleted' : 'deleted';
            $model->logActivity($action, self::sanitizeAuditPayload($model->getAttributes()), null);
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function ($model) {
                $model->logActivity('restored', null, self::sanitizeAuditPayload($model->getAttributes()));
            });
        }
    }

    protected function logActivity($action, $before, $after)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => get_class($this),
            'model_id' => $this->id,
            'before' => $before,
            'after' => $after,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
