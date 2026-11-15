<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlaylistRequest;
use App\Http\Requests\UpdatePlaylistRequest;
use App\Http\Resources\PlaylistResource;
use App\Models\Playlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class PlaylistController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $playlists = Playlist::with(['user', 'songs.artist', 'songs.album'])
            ->withCount('songs')
            ->when($request->query('trashed'), fn ($query) => $query->onlyTrashed())
            ->when($request->query('search'), fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->orderByDesc('is_system')
            ->orderBy('id')
            ->paginate(15);

        return PlaylistResource::collection($playlists);
    }

    public function show(int $id): JsonResponse
    {
        $playlist = Playlist::with(['user', 'songs.artist', 'songs.album'])
            ->withCount('songs')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PlaylistResource($playlist),
        ]);
    }

    public function store(StorePlaylistRequest $request): JsonResponse
    {
        $data = $request->validated();
        $songIds = $data['song_ids'] ?? [];
        unset($data['song_ids']);

        if ($request->hasFile('cover')) {
            $data['cover_url'] = Storage::disk('public')->putFile('covers', $request->file('cover'));
        }

        unset($data['cover']);
        $data['user_id'] = $request->user()->id;

        $playlist = Playlist::create($data);

        foreach (array_values($songIds) as $posicao => $songId) {
            $playlist->songs()->attach($songId, ['position' => $posicao + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Playlist criada com sucesso!',
            'data' => new PlaylistResource($this->carregar($playlist)),
        ], 201);
    }

    public function update(UpdatePlaylistRequest $request, int $id): JsonResponse
    {
        $playlist = Playlist::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover_url'] = Storage::disk('public')->putFile('covers', $request->file('cover'));
        }

        unset($data['cover']);
        $playlist->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Playlist atualizada com sucesso!',
            'data' => new PlaylistResource($this->carregar($playlist)),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Playlist::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Playlist movida para a lixeira virtual.',
        ]);
    }

    public function restore(int $id): JsonResponse
    {
        $playlist = Playlist::onlyTrashed()->findOrFail($id);
        $playlist->restore();

        return response()->json([
            'success' => true,
            'message' => 'Playlist restaurada com sucesso!',
            'data' => new PlaylistResource($this->carregar($playlist)),
        ]);
    }

    public function forceDelete(int $id): JsonResponse
    {
        Playlist::withTrashed()->findOrFail($id)->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Playlist excluída permanentemente.',
        ]);
    }

    public function addSong(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'song_id' => ['required', 'integer', 'exists:songs,id'],
        ]);

        $playlist = Playlist::findOrFail($id);
        $proximaPosicao = ($playlist->songs()->max('position') ?? 0) + 1;

        $playlist->songs()->syncWithoutDetaching([
            $request->input('song_id') => ['position' => $proximaPosicao],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Música adicionada à playlist!',
            'data' => new PlaylistResource($this->carregar($playlist)),
        ]);
    }

    public function removeSong(int $id, int $songId): JsonResponse
    {
        $playlist = Playlist::findOrFail($id);
        $playlist->songs()->detach($songId);

        return response()->json([
            'success' => true,
            'message' => 'Música removida da playlist.',
            'data' => new PlaylistResource($this->carregar($playlist)),
        ]);
    }

    private function carregar(Playlist $playlist): Playlist
    {
        return $playlist->fresh()->load(['user', 'songs.artist', 'songs.album'])->loadCount('songs');
    }
}
