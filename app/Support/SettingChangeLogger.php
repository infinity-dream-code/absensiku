<?php

namespace App\Support;

use App\Models\SettingChangeLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingChangeLogger
{
    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     */
    public static function log(string $category, array $before, array $after, Request $request): ?SettingChangeLog
    {
        $changes = self::diff($before, $after);
        if ($changes === []) {
            return null;
        }

        $ua = (string) $request->userAgent();
        $parsed = self::parseUserAgent($ua);
        $user = Auth::user();

        return SettingChangeLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'category' => $category,
            'action' => 'update',
            'before' => $before,
            'after' => $after,
            'changes' => $changes,
            'ip_address' => $request->ip(),
            'user_agent' => $ua !== '' ? $ua : null,
            'device' => $parsed['device'],
            'browser' => $parsed['browser'],
            'platform' => $parsed['platform'],
            'client_latitude' => $request->filled('client_latitude') ? (float) $request->input('client_latitude') : null,
            'client_longitude' => $request->filled('client_longitude') ? (float) $request->input('client_longitude') : null,
            'request_url' => $request->fullUrl(),
            'request_method' => $request->method(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     * @return array<string, array{from:mixed,to:mixed}>
     */
    public static function diff(array $before, array $after): array
    {
        $changes = [];
        $keys = array_unique(array_merge(array_keys($before), array_keys($after)));

        foreach ($keys as $key) {
            $from = $before[$key] ?? null;
            $to = $after[$key] ?? null;

            $fromNorm = self::normalize($from);
            $toNorm = self::normalize($to);

            if ($fromNorm === $toNorm) {
                continue;
            }

            $changes[$key] = [
                'from' => $fromNorm,
                'to' => $toNorm,
            ];
        }

        return $changes;
    }

    private static function normalize(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return is_float($value + 0) ? (float) $value : (int) $value;
        }

        return is_string($value) ? trim($value) : $value;
    }

    /**
     * @return array{device:?string,browser:?string,platform:?string}
     */
    public static function parseUserAgent(string $ua): array
    {
        if ($ua === '') {
            return ['device' => null, 'browser' => null, 'platform' => null];
        }

        $device = 'Desktop';
        if (preg_match('/iPhone/i', $ua)) {
            $device = 'iPhone';
        } elseif (preg_match('/iPad/i', $ua)) {
            $device = 'iPad';
        } elseif (preg_match('/Android/i', $ua)) {
            $device = preg_match('/Mobile/i', $ua) ? 'Android Phone' : 'Android Tablet';
        } elseif (preg_match('/Mobile|Opera Mini|IEMobile/i', $ua)) {
            $device = 'Mobile';
        }

        $browser = 'Unknown';
        if (preg_match('/Edg\/([\d.]+)/i', $ua, $m)) {
            $browser = 'Edge ' . $m[1];
        } elseif (preg_match('/OPR\/([\d.]+)/i', $ua, $m)) {
            $browser = 'Opera ' . $m[1];
        } elseif (preg_match('/Chrome\/([\d.]+)/i', $ua, $m) && !preg_match('/Edg\//i', $ua)) {
            $browser = 'Chrome ' . $m[1];
        } elseif (preg_match('/Firefox\/([\d.]+)/i', $ua, $m)) {
            $browser = 'Firefox ' . $m[1];
        } elseif (preg_match('/Safari\/([\d.]+)/i', $ua, $m) && preg_match('/Version\/([\d.]+)/i', $ua, $v)) {
            $browser = 'Safari ' . $v[1];
        } elseif (preg_match('/MSIE\s([\d.]+)/i', $ua, $m) || preg_match('/Trident.*rv:([\d.]+)/i', $ua, $m)) {
            $browser = 'IE ' . $m[1];
        }

        $platform = 'Unknown';
        if (preg_match('/Windows NT 10/i', $ua)) {
            $platform = 'Windows 10/11';
        } elseif (preg_match('/Windows NT/i', $ua)) {
            $platform = 'Windows';
        } elseif (preg_match('/Mac OS X ([0-9_]+)/i', $ua, $m)) {
            $platform = 'macOS ' . str_replace('_', '.', $m[1]);
        } elseif (preg_match('/Android ([0-9.]+)/i', $ua, $m)) {
            $platform = 'Android ' . $m[1];
        } elseif (preg_match('/iPhone OS ([0-9_]+)/i', $ua, $m)) {
            $platform = 'iOS ' . str_replace('_', '.', $m[1]);
        } elseif (preg_match('/Linux/i', $ua)) {
            $platform = 'Linux';
        }

        return [
            'device' => $device,
            'browser' => $browser,
            'platform' => $platform,
        ];
    }
}
