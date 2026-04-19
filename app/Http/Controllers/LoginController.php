<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Contracts\LoginServiceInterface;

class LoginController extends Controller
{
    public function __construct(
        private LoginServiceInterface $service
    ) {}

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $result = $this->service->login($credentials);

        if ($result['error']) {
            return response()->json([
                'message' => $result['message']
            ], 401);
        }

        return response()->json([
            'error'=>$result['error'],
            'user' => $result['user'],
            'token' => $result['token'],
        ]);
    }
}
