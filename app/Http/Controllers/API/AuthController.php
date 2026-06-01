<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyCodeRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->only(['nome', 'email', 'documento', 'endereco', 'telefone', 'role']);
        $data['password'] = $request->input('senha');
        $user = User::create($data);
        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Falha ao registrar usuário',
                'data' => null
            ], 500);
        }

        $token = $user->createToken('api-token', ['*'])->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Usuário registrado com sucesso',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $credentials = ['email' => $request->input('email'), 'password' => $request->input('senha')];

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'status' => false,
                'message' => 'Credenciais inválidas',
                'data' => null
            ], 401);
        }

        $user = Auth::user();
        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Credenciais inválidas',
                'data' => null
            ], 401);
        }

        if (!$user->active) {
            return response()->json([
                'status' => false,
                'message' => 'Conta desativada',
                'data' => null
            ], 403);
        }

        $token = $user->createToken('api-token', ['*'])->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login bem-sucedido',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ], 200);
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Logout realizado',
            'data' => null
        ], 200);
    }

    public function me(Request $request)
    {
        return response()->json([
            'status' => true,
            'message' => 'Usuário autenticado',
            'data' => $request->user()
        ], 200);
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $user = User::where('email', $request->input('email'))->first();

        if (!$user || !$user->active) {
            return response()->json([
                'status' => true,
                'message' => 'Se o e-mail existir, um código foi gerado',
                'data' => null,
            ], 200);
        }

        $code = (string) random_int(100000, 999999);
        $user->password_reset_code = $code;
        $user->password_reset_expires_at = now()->addMinutes(10);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Código de recuperação gerado',
            'data' => [
                'email' => $user->email,
                'codigo' => $code,
                'expires_in_minutes' => 10,
            ],
        ], 200);
    }

    public function verifyCode(VerifyCodeRequest $request)
    {
        $user = User::where('email', $request->input('email'))->first();

        if (!$user || !$user->active) {
            return response()->json([
                'status' => false,
                'message' => 'Código inválido',
                'data' => null,
            ], 422);
        }

        $codigo = $request->input('codigo');
        $codeIsValid = $user->password_reset_code === $codigo;
        $codeIsNotExpired = $user->password_reset_expires_at && $user->password_reset_expires_at->isFuture();

        if (!$codeIsValid || !$codeIsNotExpired) {
            return response()->json([
                'status' => false,
                'message' => 'Código inválido ou expirado',
                'data' => null,
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Código válido',
            'data' => null,
        ], 200);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $user = User::where('email', $request->input('email'))->first();

        if (!$user || !$user->active) {
            return response()->json([
                'status' => false,
                'message' => 'Código inválido ou expirado',
                'data' => null,
            ], 422);
        }

        $codigo = $request->input('codigo');
        $codeIsValid = $user->password_reset_code === $codigo;
        $codeIsNotExpired = $user->password_reset_expires_at && $user->password_reset_expires_at->isFuture();

        if (!$codeIsValid || !$codeIsNotExpired) {
            return response()->json([
                'status' => false,
                'message' => 'Código inválido ou expirado',
                'data' => null,
            ], 422);
        }

        $user->password = $request->input('senha');
        $user->password_reset_code = null;
        $user->password_reset_expires_at = null;
        $user->tokens()->delete();
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Senha redefinida com sucesso',
            'data' => null,
        ], 200);
    }
}
