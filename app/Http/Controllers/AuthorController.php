<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $authors = Author::with('books')->withCount('books as total_books')->get();

            if ($authors->isEmpty()) {
                return $this->successResponse('Data author masih kosong.', []);
            }

            return $this->successResponse('Data author berhasil diambil.', $authors->toArray());
        } catch (\Throwable $th) {
            Log::error('Error pada AuthorController@index: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:authors,name',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        try {
            $photoName = null;

            // cek apakah ada upload file
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');

                $photoName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();

                $file->storeAs('authors', $photoName, ['disk' => 'public']);
            }

            $author = Author::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'bio' => $request->bio ?? null,
                'photo' => $photoName,
            ]);

            return $this->successResponse('Author baru berhasil ditambah.', $author);
        } catch (\Throwable $th) {
            Log::error('Error pada AuthorController@store: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $author = Author::find($id);

            if (!$author) {
                return $this->errorResponse('Author tidak ditemukan.', 404);
            }

            return $this->successResponse('Author berhasil diambil.', $author);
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
            'name' => 'required|string|max:255|unique:authors,name,' . $id,
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('Validasi gagal.', 422, $validator->errors());
        }

        DB::beginTransaction();

        try {
            $author = Author::find($id);
            if (!$author) {
                DB::rollBack();
                return $this->errorResponse('Author tidak ditemukan.', 404);
            }

            $photoName = $author->photo;
            $oldPhotoToDelete = null;

            // cek apakah ada upload file
            if ($request->hasFile('photo')) {

                $file = $request->file('photo');

                $photoName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();

                $file->storeAs('authors', $photoName, ['disk' => 'public']);

                // ambil nilai poto lama
                if ($author->photo) {
                    $oldPhotoToDelete = $author->photo;
                }
            }

            $author->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'bio' => $request->bio ?? null,
                'photo' => $photoName,
            ]);

            DB::commit();

            // hapus terlebih dahulu photo lama jika ada
            if ($oldPhotoToDelete) {
                Storage::disk('public')->delete('authors/' . $oldPhotoToDelete);
            }

            return $this->successResponse('Author berhasil diperbarui.', $author);
        } catch (\Throwable $th) {
            DB::rollBack();

            if ($request->hasFile('photo') && isset($photoName) && isset($author) && $photoName !== $author->photo) {
                Storage::disk('public')->delete('authors/' . $photoName);
            }

            Log::error('Error pada AuthorController@update: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $author = Author::find($id);

            if (!$author) {
                return $this->errorResponse('Author tidak ditemukan.', 404);
            }

            if ($author->photo) {
                Storage::disk('public')->delete('authors/' . $author->photo);
            }

            $author->delete();

            return $this->successResponse('Author berhasil dihapus.');
        } catch (\Throwable $th) {
            Log::error('Error pada AuthorController@destroy: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            return $this->errorResponse('Terjadi kesalahan pada server', 500);
        }
    }
}
