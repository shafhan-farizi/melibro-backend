<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponse;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    use ApiResponse;

    public function me(): JsonResponse
    {
        try {
            // Ambil data user yang sedang login saat ini
            $user = Auth::user();

            return $this->successResponse('Data profil berhasil diambil.', $user);
        } catch (\Throwable $th) {
            return $this->errorResponse('Gagal memproses data profil.', 500);
        }
    }

    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:2'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal!', 422, $validator->errors());
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => 'user',
                'password' => Hash::make($request->password),
            ]);

            return $this->successResponse('Register berhasil!', $user, 201);
        } catch (\Throwable $th) {
            Log::error('Error pada AuthController@register: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal!', 422, $validator->errors());
            }
            
            try {
                /** @var \App\Models\User $user */
                $user = User::where('email', $request->email)->first();
                
                if (!$user || !Hash::check($request->password, $user->password)) {
                Log::error($request->all());
                return $this->errorResponse('Email atau password salah!', 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return $this->successResponse('Login berhasil!', [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ]);
        } catch (\Throwable $th) {
            Log::error('Error pada AuthController@login: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }
}
