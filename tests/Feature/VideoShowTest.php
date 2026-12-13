<?php

use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;

// Funções do plugin pest-plugin-laravel (em vez de $this->...), para o
// VS Code (Intelephense) não sublinhar de vermelho. Ver VideoUploadTest.
use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('entrega o vídeo para o dono', function () {
    $disk = Storage::fake('local');
    $user = User::factory()->create();
    $video = Video::factory()->for($user)->create(['mime_type' => 'video/mp4']);

    // A factory só inventa um caminho; aqui criamos de fato um arquivo nesse caminho.
    $disk->put($video->path, 'conteudo-do-video');

    $response = actingAs($user)->get(route('videos.show', $video));

    $response->assertOk()->assertHeader('Content-Type', 'video/mp4');

    // streamedContent() lê o arquivo que foi entregue, para conferir que é o certo.
    expect($response->streamedContent())->toBe('conteudo-do-video');
});

test('responde 404 quando outro usuário tenta assistir', function () {
    $disk = Storage::fake('local');
    $video = Video::factory()->create();
    $disk->put($video->path, 'conteudo-do-video');

    // Um usuário diferente do dono do vídeo.
    $intruso = User::factory()->create();

    $response = actingAs($intruso)->get(route('videos.show', $video));

    $response->assertNotFound();
});

test('manda o visitante para o login', function () {
    $video = Video::factory()->create();

    $response = get(route('videos.show', $video));

    $response->assertRedirect(route('login'));
});

test('responde 404 quando o arquivo não existe mais no disco', function () {
    Storage::fake('local');
    $user = User::factory()->create();

    // Registro no banco, mas sem arquivo no disco (não chamamos $disk->put).
    $video = Video::factory()->for($user)->create();

    $response = actingAs($user)->get(route('videos.show', $video));

    $response->assertNotFound();
});
