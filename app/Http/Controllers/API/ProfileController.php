<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user instanceof User) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized',
                'data' => null
            ], 401);
        }

        // Dados que podem ser atualizados
        $data = $request->only(['nome', 'email', 'endereco', 'telefone']);

        // Se uma nova senha foi enviada
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        // Upload da foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');

            // Validação simples
            if (!$foto->isValid()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Arquivo inválido',
                ], 422);
            }

            // Gera nome único e salva
            $nomeArquivo = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $caminho = $foto->storeAs('fotos_perfil', $nomeArquivo, 'public');
            $data['foto'] = '/storage/' . $caminho;

            // Remove foto antiga se existir
            if ($user->foto && Storage::disk('public')->exists(str_replace('/storage/', '', $user->foto))) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $user->foto));
            }
        }

        $user->fill($data);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Perfil atualizado com sucesso',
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
