<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictByStaticIP
{
    // Add your allowed IPs here
    protected $allowedIps = [
        '182.77.51.56',  // Replace with your static IP
        '49.36.239.27',
        '223.181.42.151',
        '117.98.26.108',
        '106.205.62.255',
        '106.67.188.198',
    ];

    public function handle(Request $request, Closure $next)
    {
        $clientIp = $request->ip();

        // Optional debug: log or dump the IP
        // \Log::info('Client IP: ' . $clientIp);

        if (!in_array($clientIp, $this->allowedIps)) {
            abort(403, 'Unauthorized access – your IP (' . $clientIp . ') is not allowed.');
        }

        return $next($request);
    }
}
