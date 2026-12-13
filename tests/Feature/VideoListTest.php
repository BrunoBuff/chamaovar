<?php

use App\Models\User;
use App\Models\Video;

// Funções do plugin pest-plugin-laravel (em vez de $this->...), para o
// VS Code (Intelephense) não sublinhar de vermelho. Ver VideoUploadTest.
use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

test('mostra no dashboard só os vídeos do usuário logado', function () {
    $user = User::factory()->create();
    Video::factory()->for($user)->create(['title' => 'Meu gol de falta']);
    Video::factory()->create(['title' => 'Gol de outra pessoa']);

    $response = actingAs($user)->get(route('dashboard'));

    // Este é o teste mais importante: o vídeo de outro usuário NÃO pode aparecer.
    $response
        ->assertOk()
        ->assertSee('Meu gol de falta')
        ->assertDontSee('Gol de outra pessoa');
});

test('lista os vídeos do mais novo para o mais antigo', function () {
    $user = User::factory()->create();
    Video::factory()->for($user)->create(['title' => 'Lance antigo', 'created_at' => now()->subDay()]);
    Video::factory()->for($user)->create(['title' => 'Lance novo', 'created_at' => now()]);

    $response = actingAs($user)->get(route('dashboard'));

    $response->assertOk()->assertSeeInOrder(['Lance novo', 'Lance antigo']);
});

test('mostra o nome do arquivo quando o vídeo não tem título', function () {
    $user = User::factory()->create();
    Video::factory()->for($user)->create(['title' => null, 'original_name' => 'lance.mp4']);

    $response = actingAs($user)->get(route('dashboard'));

    $response->assertOk()->assertSee('lance.mp4');
});

test('avisa quando o usuário ainda não tem vídeos', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->get(route('dashboard'));

    $response->assertOk()->assertSee('Você ainda não tem replays.');
});

test('manda o visitante para o login', function () {
    $response = get(route('dashboard'));

    $response->assertRedirect(route('login'));
});

test('mostra um player apontando para a rota que entrega o vídeo', function () {
    $user = User::factory()->create();
    $video = Video::factory()->for($user)->create();

    $response = actingAs($user)->get(route('dashboard'));

    // O src do <video> precisa ser a rota videos.show, que confere o dono.
    $response->assertOk()->assertSee(route('videos.show', $video));
});
