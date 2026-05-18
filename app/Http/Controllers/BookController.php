<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BookController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        try {
            $books = Book::with(['category', 'author'])->latest()->get();

            if ($books->isEmpty()) {
                return $this->successResponse('Data buku masih kosong.', []);
            }

            return $this->successResponse('Data buku berhasil diambil.', $books);
        } catch (\Throwable $th) {
            Log::error('Error pada BookController@index: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'nullable|integer|exists:categories,id',
            'author_id' => 'nullable|integer|exists:authors,id',
            'title' => 'required|string|max:255',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        try {
            $imageName = null;

            if ($request->hasFile('image')) {
                $file = $request->file('image');

                $imageName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();

                $file->storeAs('books', $imageName, ['disk' => 'public']);
            }

            $book = Book::create([
                'category_id' => $request->category_id,
                'author_id' => $request->author_id,
                'title' => $request->title,
                'price' => $request->price,
                'stock' => $request->stock,
                'description' => $request->description ?? null,
                'image' => $imageName,
            ]);

            $book->load(['category', 'author']);

            return $this->successResponse('Buku baru berhasil ditambah.', $book);
        } catch (\Throwable $th) {
            Log::error('Error pada BookController@store: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $book = Book::with(['category', 'author'])->find($id);

            if (!$book) {
                return $this->errorResponse('Buku tidak ditemukan.', 404);
            }

            return $this->successResponse('Buku berhasil diambil.', $book);
        } catch (\Throwable $th) {
            Log::error('Error pada BookController@show: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|integer|exists:categories,id',
            'author_id' => 'required|integer|exists:authors,id',
            'title' => 'required|string|max:255',
            'price' => 'required|integer',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        DB::beginTransaction();

        try {
            $book = Book::find($id);
            if (!$book) {
                DB::rollBack();
                return $this->errorResponse('Buku tidak ditemukan.', 404);
            }

            $imageName = $book->image;
            $oldImageToDelete = null;

            if ($request->hasFile('image')) {
                $file = $request->file('image');

                $imageName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();

                $file->storeAs('books', $imageName, ['disk' => 'public']);

                if($book->image) {
                    $oldImageToDelete = $book->image;
                }
            }

            $book->update([
                'category_id' => $request->category_id,
                'author_id' => $request->author_id,
                'title' => $request->title,
                'price' => $request->price,
                'stock' => $request->stock,
                'description' => $request->description ?? null,
                'image' => $imageName,
            ]);

            DB::commit();

            if($oldImageToDelete) {
                Storage::disk('public')->delete('books/' . $oldImageToDelete);
            }

            $book->load(['category', 'author']);

            return $this->successResponse('Buku berhasil diperbarui.', $book);
        } catch (\Throwable $th) {
            DB::rollBack();

            if($request->hasFile('image') && isset($imageName) && isset($book) && $imageName !== $book->image) {
                Storage::disk('public')->delete('books/' . $imageName);
            }

            Log::error('Error pada BookController@update: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $book = Book::find($id);

            if (!$book) {
                return $this->errorResponse('Buku tidak ditemukan.', 404);
            }

            if($book->image) {
                Storage::disk('public')->delete('books/' . $book->image);
            }

            $book->delete();

            return $this->successResponse('Buku berhasil dihapus.');
        } catch (\Throwable $th) {
            Log::error('Error pada BookController@destroy: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }
}
