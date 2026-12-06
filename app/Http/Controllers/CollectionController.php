<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CollectionController extends Controller
{
    // Menambahkan media ke koleksi pengguna
    public function store(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        $user = User::findOrFail($id);

        $media = Media::findOrFail($validated['media_id']);

        // Cek apakah media sudah ada di koleksi
        if ($user->media()->where('media.id', $media->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Media sudah ada di koleksi pengguna.',
            ], 409);
        }

        $user->media()->attach($media->id);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan ke koleksi.',
            'data' => [
                'user_id' => $user->id,
                'media_id' => $media->id,
                'title' => $media->title,
            ],
        ], 201);
    }

    // Menampilkan koleksi pengguna
    public function index(string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $collection = $user->media()->get();

        return response()->json([
            'success' => true,
            'message' => 'Koleksi pengguna berhasil diambil.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
            ],
            'data' => $collection,
        ], 200);
    }

    // Menghapus media dari koleksi pengguna
    public function destroy(string $id, string $media): JsonResponse
    {
        $user = User::findOrFail($id);

        $mediaData = Media::findOrFail($media);

        if (!$user->media()->where('media.id', $mediaData->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan dalam koleksi pengguna.',
            ], 404);
        }

        $user->media()->detach($mediaData->id);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus dari koleksi.',
        ], 200);
    }
}
