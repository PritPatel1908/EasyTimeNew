<?php

namespace App\Http\Middleware;

use App\Filament\Pages\ChangePassword;
use App\Models\PasswordPolicy;
use Carbon\Carbon;
use Closure;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordNotExpired
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->route()->getName() == ChangePassword::getRouteName()) {
            return $next($request);
        }
        // dd(auth()->user());
        if (auth()->user() == null) {
            redirect( Filament::getLoginUrl());
        }
        if (auth()->user()->id == 1) {
            return $next($request);
        }

        $changed_date = Carbon::parse(auth()->user()->password_changed_at);

        if ($changed_date == null) {
            Notification::make()
                ->title('Please change your password')
                ->body('You have not changed your password yet. Please first change your password.')
                ->danger()
                ->send();
            return redirect()->route(ChangePassword::getRouteName());
        }

        $password_policy = auth()->user()->password_policy;
        if ($password_policy == null) {
            $password_policy = PasswordPolicy::first();
            auth()->user()->password_policy()->associate($password_policy);
            auth()->user()->save();
        }

        if ($changed_date->addDays($password_policy->password_expiry_days)->lt(now())) {
            Notification::make()
                ->title('Your password has expired')
                ->body('Your password has expired. Please change your password.')
                ->danger()
                ->send();
            return redirect()->route(ChangePassword::getRouteName());
        }
        return $next($request);
    }
}
