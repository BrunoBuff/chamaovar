<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVideoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    /**
     * Mostra o dashboard com a lista de vídeos do usuário logado.
     */
    public function index(Request $request): View
    {
        // Buscamos pela relação $user->videos(), e não por Video::all():
        // assim o próprio banco filtra só os vídeos deste usuário.
        // latest() ordena do mais novo para o mais antigo (pelo created_at).
        $videos = $request->user()->videos()->latest()->get();

        return view('dashboard', ['videos' => $videos]);
    }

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
