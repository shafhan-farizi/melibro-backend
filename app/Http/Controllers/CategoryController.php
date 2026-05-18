<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $categories = Category::all();

            if ($categories->isEmpty()) {
                return $this->successResponse('Data kategori masih kosong.', []);
            }

            return $this->successResponse('Data kategori berhasil diambil.', $categories);
        } catch (\Throwable $th) {
            Log::error('Error pada CategoryController@index: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        try {
            $category = Category::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description ?? null
            ]);

            return $this->successResponse('Kategori baru berhasil ditambah.', $category);
        } catch (\Throwable $th) {
            Log::error('Error pada CategoryController@store: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $category = Category::find($id);

            if (!$category) {
                return $this->errorResponse('Kategori tidak ditemukan.', 404);
            }

            return $this->successResponse('Kategori berhasil diambil.', $category);
        } catch (\Throwable $th) {
            Log::error('Error pada CategoryController@show: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        try {
            $category = Category::find($id);
            if (!$category) {
                return $this->errorResponse('Kategori tidak ditemukan.', 404);
            }

            $category->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description ?? null
            ]);

            return $this->successResponse('Kategori berhasil diperbarui.', $category);
        } catch (\Throwable $th) {
            Log::error('Error pada CategoryController@update: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $category = Category::find($id);

            if (!$category) {
                return $this->errorResponse('Kategori tidak ditemukan.', 404);
            }

            $category->delete();

            return $this->successResponse('Kategori berhasil dihapus.');
        } catch (\Throwable $th) {
            Log::error('Error pada CategoryController@destroy: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }
}
