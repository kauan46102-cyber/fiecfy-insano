<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,mp3,wav,ogg,m4a', 'max:25600'],
            'folder' => ['nullable', 'in:covers,songs,avatars'],
        ]);

        $folder = $request->input('folder', 'covers');
        $path = Storage::disk('public')->putFile($folder, $request->file('file'));

        return response()->json([
            'success' => true,
            'message' => 'Arquivo enviado com sucesso via Storage!',
            'path' => $path,
            'url' => asset('storage/'.$path),
        ], 201);
    }
}
