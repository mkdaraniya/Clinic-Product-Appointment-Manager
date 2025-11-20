<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\PasswordEmailRequest;
use App\Http\Requests\Auth\PasswordResetRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends BaseController
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = $data['role'] ?? 'clinician';

        $user = User::create($data);

        // send verification email
        $user->sendEmailVerificationNotification();

        return $this->successResponse([
            'user' => $user,
            'email_verification_sent' => true,
        ], 'Registered successfully.', 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || !Hash::check($credentials['password'], $user->password)) {
            return $this->errorResponse('Invalid credentials.', [], 401);
        }

        // optional: require email verification
        if (config('auth.allow_unverified') !== true && ! $user->hasVerifiedEmail()) {
            return $this->errorResponse('Email not verified.', [], 403);
        }

        $token = $user->createToken($request->input('device_name', 'api-token'))->plainTextToken;

        return $this->successResponse([
            'user' => $user,
            'token' => $token,
        ], 'Logged in successfully.');
    }

    public function logout(Request $request)
    {
        /** Revoke current token **/
        $request->user()->currentAccessToken()->delete();

        return $this->successResponse(null, 'Logged out successfully.');
    }

    public function sendResetLink(PasswordEmailRequest $request)
    {
        $status = Password::sendResetLink($request->only('email'));
        if ($status === Password::RESET_LINK_SENT) {
            return $this->successResponse(null, 'Password reset link sent.');
        }
        return $this->errorResponse('Failed to send password reset link.', ['status' => $status], 500);
    }

    // Reset password
    public function resetPassword(PasswordResetRequest $request)
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return $this->successResponse(null, 'Password reset successful.');
        }

        return $this->errorResponse('Failed to reset password.', ['status' => $status], 500);
    }
}
