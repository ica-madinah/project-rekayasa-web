<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // TAMPIL USERS
    public function index()
    {
        $users = User::all();

        return response()->json([
            'message' => 'Data users berhasil ditampilkan',
            'data' => $users
        ]);
    }

    // INSERT DATA
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'phone' => 'nullable',
            'address' => 'nullable',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => $request->role
        ]);

        return response()->json([
            'message' => 'Data user berhasil ditambahkan',
            'data' => $user
        ], 201);
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'sometimes|required|min:8',
            'phone' => 'nullable',
            'address' => 'nullable',
            'role' => 'sometimes|required'
        ]);

        $data = $request->only([
            'name', 'email', 'phone', 'address', 'role'
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Data user berhasil diupdate',
            'data' => $user
        ]);
    }

    // DELETE DATA
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'message' => 'Data user berhasil dihapus'
        ]);
    }
}