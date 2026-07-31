<?php

use App\Http\Controllers\Api\TicketSoporteApiController;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = Usuario::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['Las credenciales son incorrectas.'],
        ]);
    }

    return response()->json([
        'token' => $user->createToken('api-token')->plainTextToken,
        'role' => $user->role
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tickets', [TicketSoporteApiController::class, 'index']);
    Route::patch('/tickets/{ticket}/estado', [TicketSoporteApiController::class, 'updateEstado']);
});
