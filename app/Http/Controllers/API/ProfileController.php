<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserUpdateRequest;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'status' => true,
            'message' => 'Perfil autenticado',
            'data' => $request->user()
        ], 200);
    }

    public function update(UserUpdateRequest $request)
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
                'data' => null
            ], 401);
        }

        $data = $request->only(['nome','email','documento','endereco','telefone','password','role']);

        if ($user->role !== 'admin' && array_key_exists('role', $data)) {
            unset($data['role']);
        }

        if (array_key_exists('password', $data) && is_null($data['password'])) {
            unset($data['password']);
        }

        $user->fill($data);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Perfil atualizado',
            'data' => $user
        ], 200);
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
                'data' => null
            ], 401);
        }

        $user->active = false;
        $user->password_reset_code = null;
        $user->password_reset_expires_at = null;
        $user->tokens()->delete();
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Perfil desativado',
            'data' => null
        ], 200);
    }
}
