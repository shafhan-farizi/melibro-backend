<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Traits\ApiResponse;
use DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    use ApiResponse;

    public function updateStatus(string $id, Request $request): JsonResponse {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:read,replied'
        ]);
    
        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        try {
            $message = Message::find($id);
            $message->update([
                'status' => $request->status
            ]);
            $message->save();
    
            return $this->successResponse('Message status updated successfully!', $message);
        } catch (\Throwable $th) {
            Log::error('Error pada MessageController@updateStatus: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function index(): JsonResponse
    {
        try {
            $messages = Message::latest()->get();

            if ($messages->isEmpty()) {
                return $this->successResponse('Pesan masih kosong.', []);
            }

            return $this->successResponse('Pesan berhasil diambil.', $messages);
        } catch (\Throwable $th) {
            Log::error('Error pada MessageController@index: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        try {
            $message = Message::create([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message,
            ]);

            return $this->successResponse('Pesan baru berhasil ditambah.', $message);
        } catch (\Throwable $th) {
            Log::error('Error pada MessageController@store: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $message = Message::find($id);

            if (!$message) {
                return $this->errorResponse('Pesan tidak ditemukan.', 404);
            }

            $message->update([
                'status' => 'read'
            ]);

            return $this->successResponse('Pesan berhasil diambil.', $message);
        } catch (\Throwable $th) {
            Log::error('Error pada MessageController@show: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        };
    }

    public function destroy(string $id)
    {
        try {
            $message = Message::find($id);

            if (!$message) {
                return $this->errorResponse('Pesan tidak ditemukan.', 404);
            }

            $message->delete();

            return $this->successResponse('Pesan berhasil dihapus.');
        } catch (\Throwable $th) {
            Log::error('Error pada MessageController@destroy: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }
}
