<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVideoRequest;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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

    /**
     * Entrega o arquivo do vídeo, mas só para o dono.
     */
    public function show(Request $request, Video $video): BinaryFileResponse
    {
        // Quem não é o dono recebe 404 (e não 403): assim nem revelamos
        // que existe um vídeo com esse id.
        abort_if($video->user_id !== $request->user()->id, 404);

        // Se o arquivo sumiu do disco, respondemos 404 em vez de dar erro 500.
        abort_unless(Storage::exists($video->path), 404);

        // response()->file() aceita "pedaços" do arquivo (requisições Range).
        // É isso que permite avançar e voltar no player, e o Safari do iPhone exige isso.
        // O Content-Type vem do banco, que guardamos no upload.
        return response()->file(Storage::path($video->path), [
            'Content-Type' => $video->mime_type,
        ]);
    }
}
