<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class QrSession extends Model
{
    protected $fillable = [
        'token',
        'machine_id',
        'is_used',
        'expires_at',
        'metadata',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'metadata' => 'array',
        'is_used' => 'boolean',
    ];

    public static function generate(string $machineId = null, int $expireMinutes = 10)
    {
        return self::create([
            'token' => Str::random(48),
            'machine_id' => $machineId,
            'expires_at' => Carbon::now()->addMinutes($expireMinutes),
        ]);
    }

    public function isValid(): bool
    {
        return !$this->is_used && (!$this->expires_at || $this->expires_at->isFuture());
    }

    public function markUsed(): void
    {
        $this->update(['is_used' => true]);
    }
}
