<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\ActivityLog;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(LoginRequest $request)
    {
        // Request is already validated by LoginRequest

        // Check for too many login attempts
        $this->ensureIsNotRateLimited($request);

        // Attempt to authenticate the user
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember_me');

        // Try to find user by email or username/code
        $user = User::where('email', $credentials['email'])
            ->orWhere('code', $credentials['email'])
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            // Increment login attempts
            RateLimiter::hit($this->throttleKey($request));

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // Check if user is locked
        if ($user->is_locked) {
            throw ValidationException::withMessages([
                'email' => 'Your account has been locked. Please contact administrator.',
            ]);
        }

        // Check if user is inactive
        if ($user->is_inactive) {
            throw ValidationException::withMessages([
                'email' => 'Your account is inactive. Please contact administrator.',
            ]);
        }

        // Clear login attempts on successful login
        RateLimiter::clear($this->throttleKey($request));

        // Update last login time
        $user->update([
            'last_login_at' => now(),
            'last_active_at' => now()
        ]);

        // Log the user in
        Auth::login($user, $remember);

        // Regenerate session ID for security
        $request->session()->regenerate();

        // Log login activity
        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'User logged in',
            'event' => 'login',
            'subject_type' => get_class($user),
            'subject_id' => $user->id,
            'causer_type' => get_class($user),
            'causer_id' => $user->id,
            'properties' => [
                'ip_address' => $this->getRealIpAddress($request),
                'user_agent' => $request->userAgent(),
                'remember_me' => $remember,
            ],
        ]);

        return redirect()->intended('/dashboard');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        // Get user before logout
        $user = Auth::user();

        // Log logout activity before logging out
        if ($user) {
            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'User logged out',
                'event' => 'logout',
                'subject_type' => get_class($user),
                'subject_id' => $user->id,
                'causer_type' => get_class($user),
                'causer_id' => $user->id,
                'properties' => [
                    'ip_address' => $this->getRealIpAddress($request),
                    'user_agent' => $request->userAgent(),
                ],
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Ensure the login request is not rate limited.
     */
    protected function ensureIsNotRateLimited(Request $request)
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    protected function throttleKey(Request $request)
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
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
}
