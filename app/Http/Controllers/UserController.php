<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        try {
            $users = User::whereNot('role', 'admin')->get();

            if ($users->isEmpty()) {
                return $this->successResponse('Belum ada data pelanggan yang terdaftar.', []);
            }

            return $this->successResponse('Daftar data pelanggan berhasil diambil.', $users);
        } catch (\Throwable $th) {
            Log::error('Error pada UserController@index: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function toggleSuspension(string $id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'new_status' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        try {
            $user = User::find($id);

            if (!$user) {
                return $this->errorResponse('User tidak ditemukan.', 404);
            }

            $user->update([
                'is_suspended' => $request->new_status
            ]);

            return $this->successResponse('Status akun user berhasil diperbarui.', $user);
        } catch (\Throwable $th) {
            Log::error('Error pada UserController@changeRole: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }
}
