<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(20);
        return response()->json([
            'status' => true,
            'message' => 'Lista de usuários',
            'data' => $users
        ], 200);
    }

    public function store(UserStoreRequest $request)
    {
        $data = $request->only(['nome','email','documento','endereco','telefone','password','role']);
        $user = User::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Usuário criado',
            'data' => $user
        ], 201);
    }

    public function show(int|string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status'=>false,'message'=>'Not Found','data'=>null],404);
        }

        $auth = Auth::user();
        if (!$auth instanceof User) {
            return response()->json(['status'=>false,'message'=>'Unauthorized','data'=>null],401);
        }

        if ($auth->role !== 'admin' && $auth->id !== $user->id) {
            return response()->json(['status'=>false,'message'=>'Forbidden','data'=>null],403);
        }

        return response()->json(['status'=>true,'message'=>'Usuário encontrado','data'=>$user],200);
    }

    public function update(UserUpdateRequest $request, int|string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status'=>false,'message'=>'Not Found','data'=>null],404);
        }

        $auth = Auth::user();
        if (!$auth instanceof User) {
            return response()->json(['status'=>false,'message'=>'Unauthorized','data'=>null],401);
        }

        if ($auth->role !== 'admin' && $auth->id !== $user->id) {
            return response()->json(['status'=>false,'message'=>'Forbidden','data'=>null],403);
        }

        $data = $request->only(['nome','email','documento','endereco','telefone','password','role']);

        if ($auth->role !== 'admin' && array_key_exists('role', $data)) {
            unset($data['role']);
        }

        if (array_key_exists('password', $data) && is_null($data['password'])) {
            unset($data['password']);
        }

        $user->fill($data);
        $user->save();

        return response()->json(['status'=>true,'message'=>'Usuário atualizado','data'=>$user],200);
    }

    public function destroy(int|string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['status'=>false,'message'=>'Not Found','data'=>null],404);
        }

        $auth = Auth::user();
        if (!$auth instanceof User) {
            return response()->json(['status'=>false,'message'=>'Unauthorized','data'=>null],401);
        }

        if ($auth->role !== 'admin') {
            return response()->json(['status'=>false,'message'=>'Forbidden','data'=>null],403);
        }

        $user->delete();
        return response()->json(['status'=>true,'message'=>'Usuário removido','data'=>null],204);
    }
}
