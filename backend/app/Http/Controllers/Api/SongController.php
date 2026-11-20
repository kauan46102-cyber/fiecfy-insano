<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSongRequest;
use App\Http\Requests\UpdateSongRequest;
use App\Http\Resources\SongResource;
use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->query('search');

        $songs = Song::with(['artist', 'album'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhereHas('artist', fn ($artist) => $artist->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->query('category'), fn ($query, $category) => $query->where('category', $category))
            ->when($request->query('artist_id'), fn ($query, $id) => $query->where('artist_id', $id))
            ->when($request->query('album_id'), fn ($query, $id) => $query->where('album_id', $id))
            ->latest('id')
            ->paginate(15);

        return SongResource::collection($songs);
    }

    public function show(int $id): JsonResponse
    {
        $song = Song::with(['artist', 'album'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new SongResource($song),
        ]);
    }

    public function audio(int $id)
    {
        $song = Song::findOrFail($id);
        $caminho = storage_path('app/public/'.$song->audio_url);

        abort_unless(is_file($caminho), 404, 'Arquivo de áudio não encontrado.');

        return response()->file($caminho);
    }

    public function store(StoreSongRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('audio')) {
            $data['audio_url'] = Storage::disk('public')->putFile('songs', $request->file('audio'));
        }

        if ($request->hasFile('cover')) {
            $data['cover_url'] = Storage::disk('public')->putFile('covers', $request->file('cover'));
        } elseif (empty($data['cover_url'])) {
            $data['cover_url'] = Album::find($data['album_id'])?->cover_url;
        }

        $data['released_at'] = $data['released_at'] ?? now()->toDateString();
        unset($data['audio'], $data['cover']);

        $song = Song::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Música cadastrada com sucesso!',
            'data' => new SongResource($song->load(['artist', 'album'])),
        ], 201);
    }

    public function update(UpdateSongRequest $request, int $id): JsonResponse
    {
        $song = Song::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('audio')) {
            $data['audio_url'] = Storage::disk('public')->putFile('songs', $request->file('audio'));
        }

        if ($request->hasFile('cover')) {
            $data['cover_url'] = Storage::disk('public')->putFile('covers', $request->file('cover'));
        }

        unset($data['audio'], $data['cover']);
        $song->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Música atualizada com sucesso!',
            'data' => new SongResource($song->fresh()->load(['artist', 'album'])),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Song::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Música removida com sucesso.',
        ]);
    }
}
