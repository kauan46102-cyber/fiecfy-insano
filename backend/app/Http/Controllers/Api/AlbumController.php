<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAlbumRequest;
use App\Http\Requests\UpdateAlbumRequest;
use App\Http\Resources\AlbumResource;
use App\Models\Album;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $albums = Album::with(['artist', 'songs'])
            ->withCount('songs')
            ->when($request->query('search'), fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($request->query('category'), fn ($query, $category) => $query->where('category', $category))
            ->latest('release_date')
            ->paginate(15);

        return AlbumResource::collection($albums);
    }

    public function show(int $id): JsonResponse
    {
        $album = Album::with(['artist', 'songs.artist', 'songs.album'])
            ->withCount('songs')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new AlbumResource($album),
        ]);
    }

    public function store(StoreAlbumRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover_url'] = Storage::disk('public')->putFile('covers', $request->file('cover'));
        }

        unset($data['cover']);
        $album = Album::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Álbum cadastrado com sucesso!',
            'data' => new AlbumResource($album->load(['artist', 'songs'])->loadCount('songs')),
        ], 201);
    }

    public function update(UpdateAlbumRequest $request, int $id): JsonResponse
    {
        $album = Album::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover_url'] = Storage::disk('public')->putFile('covers', $request->file('cover'));
        }

        unset($data['cover']);
        $album->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Álbum atualizado com sucesso!',
            'data' => new AlbumResource($album->fresh()->load(['artist', 'songs'])->loadCount('songs')),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $album = Album::findOrFail($id);
        $album->delete();

        return response()->json([
            'success' => true,
            'message' => 'Álbum removido com sucesso (SoftDelete).',
        ]);
    }
}
