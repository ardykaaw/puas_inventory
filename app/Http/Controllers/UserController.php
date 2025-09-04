<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Gudang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('gudang')->get();
        $gudangs = Gudang::all();
        return view('dashboard.admin.user', compact('users', 'gudangs'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:karyawan,bos',
            'gudang_id' => 'nullable|exists:gudangs,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ];

            // Jika role karyawan, wajib ada gudang_id
            if ($request->role === 'karyawan') {
                if (!$request->gudang_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gudang wajib dipilih untuk karyawan'
                    ], 422);
                }
                $userData['gudang_id'] = $request->gudang_id;
            }

            $user = User::create($userData);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil ditambahkan',
                'data' => $user->load('gudang')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role' => 'required|in:karyawan,bos',
            'gudang_id' => 'nullable|exists:gudangs,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::findOrFail($id);
            
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
            ];

            // Update password jika diisi
            if ($request->password) {
                $userData['password'] = Hash::make($request->password);
            }

            // Jika role karyawan, wajib ada gudang_id
            if ($request->role === 'karyawan') {
                if (!$request->gudang_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gudang wajib dipilih untuk karyawan'
                    ], 422);
                }
                $userData['gudang_id'] = $request->gudang_id;
            } else {
                $userData['gudang_id'] = null;
            }

            $user->update($userData);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diupdate',
                'data' => $user->load('gudang')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Cek apakah user adalah admin terakhir
            if ($user->role === 'bos' && User::where('role', 'bos')->count() <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus admin terakhir'
                ], 400);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = User::with('gudang')->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data user: ' . $e->getMessage()
            ], 500);
        }
    }
}
