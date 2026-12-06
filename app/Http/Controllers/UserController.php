<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\UserResource;
use App\Http\Resources\MediaResource;

class UserController extends Controller
{
    // GET /api/users/{user}/collection
    public function collection(string $user): JsonResponse
    {
        $item = User::with('media')->findOrFail($user);

        return response()->json([
            'success' => true,
            'message' => 'Koleksi media pengguna berhasil diambil.',
            'data' => [
                'user' => new UserResource($item),
                'collection' => MediaResource::collection(
                    $item->media
                )->resolve(),
            ],
        ], 200);
    }

    // POST /api/users/{user}/collection
    public function addToCollection(
        Request $request,
        string $user
    ): JsonResponse {
        $validated = $request->validate([
            'media_id' => 'required|integer|exists:media,id',
        ]);

        $item = User::findOrFail($user);
        $mediaId = $validated['media_id'];

        // Cek apakah media sudah ada di koleksi
        $alreadyExists = $item->media()
            ->where('media.id', $mediaId)
            ->exists();

        if ($alreadyExists) {
            return response()->json([
                'success' => false,
                'message' => 'Media sudah ada di dalam koleksi pengguna.',
            ], 409);
        }

        $item->media()->attach($mediaId);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan ke koleksi.',
        ], 201);
    }

    // DELETE /api/users/{user}/collection/{media}
    public function removeFromCollection(
        string $user,
        string $media
    ): JsonResponse {
        $item = User::findOrFail($user);
        $mediaItem = Media::findOrFail($media);

        $exists = $item->media()
            ->where('media.id', $mediaItem->id)
            ->exists();

        if (!$exists) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan di koleksi pengguna.',
            ], 404);
        }

        $item->media()->detach($mediaItem->id);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus dari koleksi.',
        ], 200);
    }
}
