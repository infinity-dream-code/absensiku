<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingChangeLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name',
        'category',
        'action',
        'before',
        'after',
        'changes',
        'ip_address',
        'user_agent',
        'device',
        'browser',
        'platform',
        'client_latitude',
        'client_longitude',
        'request_url',
        'request_method',
    ];

    protected $casts = [
        'before' => 'array',
        'after' => 'array',
        'changes' => 'array',
        'client_latitude' => 'float',
        'client_longitude' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'waktu' => 'Pengaturan Jam',
            'lokasi' => 'Lokasi Kantor',
            default => ucfirst((string) $this->category),
        };
    }

    public function changesSummary(): string
    {
        $changes = $this->changes ?? [];
        if ($changes === []) {
            return '-';
        }

        $parts = [];
        foreach ($changes as $field => $diff) {
            $from = $diff['from'] ?? '-';
            $to = $diff['to'] ?? '-';
            $parts[] = $field . ': ' . $from . ' → ' . $to;
        }

        return implode('; ', $parts);
    }
}
