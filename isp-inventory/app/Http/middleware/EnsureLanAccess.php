<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class EnsureLanAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! filter_var(env('LAN_ACCESS_ENABLED', true), FILTER_VALIDATE_BOOL)) {
            return $next($request);
        }

        $ip = $request->ip() ?? '';

        $defaultCidrs = [
            '127.0.0.1',
            '::1',
            '10.0.0.0/8',
            '172.16.0.0/12',
            '192.168.0.0/16',
        ];

        $customCidrs = array_filter(array_map(
            'trim',
            explode(',', (string) env('LAN_ALLOWED_CIDRS', ''))
        ));

        $allowedRanges = array_values(array_unique(array_merge($defaultCidrs, $customCidrs)));

        if (! IpUtils::checkIp($ip, $allowedRanges)) {
            abort(403, 'Akses portal teknisi hanya diizinkan melalui jaringan lokal (LAN/WiFi) perusahaan.');
        }

        return $next($request);
    }
}
