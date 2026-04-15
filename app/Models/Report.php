<?php

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
	use Auditable;
    protected $fillable = [
        'type',
        'title',
        'description',
        'data',
        'status',
        'created_by',
    ];

    protected $casts = [
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public const TYPES = [
        'disbursed_vehicles' => 'تقرير المركبات المصروفة',
        'licensed_insured_vehicles' => 'تقرير المركبات المرخصة والمؤمنة',
        'maintenance' => 'تقرير عن الصيانة',
        'spare_parts' => 'تقرير عن قطع الغيار',
        'drivers' => 'تقرير عن السائقين',
        'accidents' => 'تقرير عن الحوادث',
        'scrapped_vehicles' => 'تقرير عن المركبات المخردة',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
