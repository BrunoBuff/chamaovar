<?php

use App\Models\User;
use App\Models\Video;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

// Usamos as funções do plugin pest-plugin-laravel em vez de $this->actingAs(),
// $this->post() etc. Funcionam igual, mas o VS Code (Intelephense) entende o
// tipo delas e para de sublinhar de vermelho como "Undefined method".
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\post;

test('salva o vídeo no storage privado e na conta do usuário logado', function () {
    // Guardamos o disco falso numa variável: assim o editor sabe que ele tem assertExists().
    $disk = Storage::fake('local');
    $user = User::factory()->create();
    $file = UploadedFile::fake()->create('lance.mp4', 100, 'video/mp4');

    $response = actingAs($user)->post('/videos', [
        'title' => 'Gol de bicicleta',
        'video' => $file,
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('status', 'video-uploaded');

    $video = Video::sole();
    expect($video->user_id)->toBe($user->id);
    expect($video->title)->toBe('Gol de bicicleta');
    expect($video->original_name)->toBe('lance.mp4');
    $disk->assertExists($video->path);
});

test('manda o visitante para o login sem salvar nada', function () {
    Storage::fake('local');

    $response = post('/videos', [
        'video' => UploadedFile::fake()->create('lance.mp4', 100, 'video/mp4'),
    ]);

    $response->assertRedirect(route('login'));
    assertDatabaseCount('videos', 0);
});

test('recusa o envio sem arquivo', function () {
    Storage::fake('local');
    $user = User::factory()->create();

    $response = actingAs($user)->post('/videos', ['title' => 'Sem vídeo']);

    $response->assertSessionHasErrors(['video' => 'Escolha um vídeo para enviar.']);
    assertDatabaseCount('videos', 0);
});

test('recusa arquivo que não é vídeo', function () {
    Storage::fake('local');
    $user = User::factory()->create();

    $response = actingAs($user)->post('/videos', [
        'video' => UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf'),
    ]);

    $response->assertSessionHasErrors(['video' => 'O arquivo precisa ser um vídeo MP4, WebM ou MOV.']);
    assertDatabaseCount('videos', 0);
});
