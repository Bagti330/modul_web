<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // GET /api/media (Public)
    public function index(Request $request): JsonResponse
    {
        $query = Media::with('users');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $media = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar media berhasil diambil.',
            'data' => MediaResource::collection($media)->resolve(),
        ], 200);
    }

    // POST /api/creator-studio/media (Creator Only)
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan ke Creator Studio.',
            'data' => new MediaResource($media),
        ], 201);
    }

    // GET /api/media/{media} (Public)
    public function show(string $media): JsonResponse
    {
        $item = Media::with('users')->findOrFail($media);

        return response()->json([
            'success' => true,
            'message' => 'Detail media berhasil diambil.',
            'data' => new MediaResource($item),
        ], 200);
    }

    // PUT/PATCH /api/creator-studio/media/{media} (Creator Only)
    public function update(UpdateMediaRequest $request, string $media): JsonResponse
    {
        $item = Media::findOrFail($media);
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($item->thumbnail) {
                Storage::disk('public')->delete($item->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $item->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil diperbarui.',
            'data' => new MediaResource($item->fresh()),
        ], 200);
    }

    // DELETE /api/creator-studio/media/{media} (Creator Only)
    public function destroy(string $media): JsonResponse
    {
        $item = Media::findOrFail($media);

        if ($item->thumbnail) {
            Storage::disk('public')->delete($item->thumbnail);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus.',
        ], 200);
    }
}
