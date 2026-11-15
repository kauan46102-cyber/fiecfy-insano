<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArtistRequest;
use App\Http\Requests\UpdateArtistRequest;
use App\Http\Resources\ArtistResource;
use App\Models\Artist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class ArtistController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $artists = Artist::with('albums')
            ->withCount(['albums', 'songs'])
            ->when($request->query('search'), fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->when($request->query('genre'), fn ($query, $genre) => $query->where('genre', 'like', "%{$genre}%"))
            ->orderByDesc('monthly_listeners')
            ->paginate(15);

        return ArtistResource::collection($artists);
    }

    public function show(int $id): JsonResponse
    {
        $artist = Artist::with(['albums.songs', 'songs.album'])
            ->withCount(['albums', 'songs'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ArtistResource($artist),
        ]);
    }

    public function store(StoreArtistRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $data['avatar_url'] = Storage::disk('public')->putFile('covers', $request->file('avatar'));
        }

        unset($data['avatar']);
        $artist = Artist::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Artista cadastrado com sucesso!',
            'data' => new ArtistResource($artist->loadCount(['albums', 'songs'])),
        ], 201);
    }

    public function update(UpdateArtistRequest $request, int $id): JsonResponse
    {
        $artist = Artist::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('avatar')) {
            $data['avatar_url'] = Storage::disk('public')->putFile('covers', $request->file('avatar'));
        }

        unset($data['avatar']);
        $artist->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Artista atualizado com sucesso!',
            'data' => new ArtistResource($artist->fresh()->loadCount(['albums', 'songs'])),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $artist = Artist::findOrFail($id);
        $artist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Artista movido para a lixeira com sucesso.',
        ]);
    }
}
