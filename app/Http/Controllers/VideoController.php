<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVideoRequest;
use Illuminate\Http\RedirectResponse;

class VideoController extends Controller
{
    /**
     * Recebe o vídeo do formulário e salva na conta do usuário logado.
     */
    public function store(StoreVideoRequest $request): RedirectResponse
    {
        $user = $request->user();
        $file = $request->file('video');

        $path = $file->store("videos/{$user->id}");

        $user->videos()->create([
            'title' => $request->validated('title'),
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        return redirect()->route('dashboard')->with('status', 'video-uploaded');
    }
}
