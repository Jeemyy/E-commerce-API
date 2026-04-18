<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $auth) {}

    public function register(RegisterRequest $request)
    {
        $result = $this->auth->register($request->validated());
        return $this->success([
            'user'  => new UserResource($result['user']),
            'token' => $result['token'],
        ], 'Registered successfully', 201);
    }

    public function login(LoginRequest $request)
    {
        $result = $this->auth->login($request->validated());
        return $this->success([
            'user'  => new UserResource($result['user']),
            'token' => $result['token'],
        ], 'Logged in');
    }

    public function logout(Request $request)
    {
        $this->auth->logout($request->user());
        return $this->success(null, 'Logged out');
    }

    public function me(Request $request)
    {
        return $this->success(new UserResource($request->user()->load('roles')));
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $msg = $this->auth->sendPasswordResetLink($request->email);
        return $this->success(null, $msg);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $msg = $this->auth->resetPassword($request->validated());
        return $this->success(null, $msg);
    }

    public function verifyEmail(Request $request, int $id, string $hash)
    {
        $user = User::findOrFail($id);
        if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            return $this->error('Invalid verification link', 400);
        }
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }
        return $this->success(null, 'Email verified');
    }
}
