<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeightSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_weight',
        'non_academic_weight',
        'updated_by',
    ];

    /**
     * Get the admin who made the last update.
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the current/latest weight settings.
     */
    public static function getCurrent(): self
    {
        return self::latest()->first() ?? self::create([
            'academic_weight' => 50,
            'non_academic_weight' => 50,
        ]);
    }
}
