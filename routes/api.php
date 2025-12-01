<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PunchLogController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', function (Request $request) {
    $user = User::where('code', $request->user_code)
        ->where('allow_phone_login', true)
        ->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'User not found or phone login not allowed'], 404);
    }

    return response()->json(['message' => 'Login successful']);
});
