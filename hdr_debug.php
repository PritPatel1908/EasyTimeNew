<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('/half-day-rules', 'GET');

// Simulate authenticated user
$user = App\Models\User::first();
if ($user) {
    $guard = $app['auth']->guard();
    $guard->setUser($user);
    $request->setUserResolver(function () use ($user) {
        return $user;
    });
    $session = $app['session']->driver();
    $session->start();
    $request->setLaravelSession($session);
    $session->put('login_web_'.sha1(get_class($guard)), $user->getAuthIdentifier());
}

$response = $kernel->handle($request);
echo "Status: ".$response->getStatusCode()."\n";
echo $response->getContent();
$kernel->terminate($request, $response);
