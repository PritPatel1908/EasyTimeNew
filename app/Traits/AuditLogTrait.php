<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

trait AuditLogTrait
{
    /**
     * Get user data for logging
     */
    protected function getUserData($user)
    {
        if (!$user) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => $user->name ?? null,
            'code' => $user->code ?? null,
            'email' => $user->email ?? null,
        ];
    }

    /**
     * Get the real IP address of the system (network IP, not localhost)
     */
    protected function getRealIpAddress(Request $request)
    {
        // First, try to get IP from request headers (for proxies/load balancers)
        $ip = $request->header('X-Forwarded-For');
        if ($ip) {
            $ips = explode(',', $ip);
            $ip = trim($ips[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }

        $ip = $request->header('X-Real-IP');
        if ($ip && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return $ip;
        }

        // Get the actual network IP address (like ipconfig shows)
        $requestIp = $request->ip();
        
        // If it's localhost, try to get the actual network IP
        if ($requestIp === '127.0.0.1' || $requestIp === '::1' || $requestIp === 'localhost') {
            // Try to get server's network IP
            $serverAddr = $_SERVER['SERVER_ADDR'] ?? null;
            if ($serverAddr && $serverAddr !== '127.0.0.1' && $serverAddr !== '::1') {
                return $serverAddr;
            }

            // Get hostname and resolve to IP
            $hostname = gethostname();
            $hostIp = gethostbyname($hostname);
            
            // If we got a valid IP that's not localhost, use it
            if ($hostIp && $hostIp !== $hostname && $hostIp !== '127.0.0.1') {
                return $hostIp;
            }

            // For Windows, try to get IP from ipconfig command
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $output = shell_exec('ipconfig');
                if ($output) {
                    // Extract IPv4 address from ipconfig output
                    if (preg_match('/IPv4 Address[\.\s]+:\s*(\d+\.\d+\.\d+\.\d+)/i', $output, $matches)) {
                        $ip = $matches[1];
                        if ($ip && $ip !== '127.0.0.1') {
                            return $ip;
                        }
                    }
                }
            }

            // For Linux/Mac, try ifconfig or ip command
            if (strtoupper(substr(PHP_OS, 0, 5)) === 'LINUX') {
                $output = shell_exec('hostname -I 2>/dev/null');
                if ($output) {
                    $ips = explode(' ', trim($output));
                    foreach ($ips as $ip) {
                        $ip = trim($ip);
                        if (filter_var($ip, FILTER_VALIDATE_IP) && $ip !== '127.0.0.1') {
                            return $ip;
                        }
                    }
                }
            }
        }

        // Return the request IP if we couldn't find a better one
        return $requestIp;
    }

    /**
     * Log activity
     */
    protected function logActivity($description, $event, $subject, $properties = [])
    {
        ActivityLog::create([
            'log_name' => 'default',
            'description' => $description,
            'event' => $event,
            'subject_type' => get_class($subject),
            'subject_id' => $subject->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => $properties,
        ]);
    }
}


