<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900">Enviar um vídeo</h3>
                    <p class="mt-1 text-sm text-gray-600">MP4, WebM ou MOV, até 200 MB.</p>

                    @if (session('status') === 'video-uploaded')
                        <p class="mt-4 font-medium text-sm text-green-600">Vídeo enviado com sucesso!</p>
                    @endif

                    <form method="post" action="{{ route('videos.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                        @csrf

                        <div>
                    <x-input-label for="title" value="Título (opcional)" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" />
                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                </div>

                <div>
                    <x-input-label for="video" value="Vídeo" />
                    <input id="video" name="video" type="file" accept="video/*" required class="mt-1 block w-full text-sm text-gray-700" />
                    <x-input-error class="mt-2" :messages="$errors->get('video')" />
                </div>

                <x-primary-button>Enviar vídeo</x-primary-button>
            </form>
                </div>
            </div>

            {{-- Lista com os vídeos do usuário logado (vem do VideoController@index). --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900">Meus replays</h3>

                    {{-- @forelse é um @foreach com um "plano B": se a lista vier vazia, mostra o @empty. --}}
                    <ul class="mt-4 divide-y divide-gray-200">
                        @forelse ($videos as $video)
                            <li class="py-3">
                                {{-- Título é opcional no upload; sem título, mostramos o nome do arquivo. --}}
                                <p class="font-medium">{{ $video->title ?? $video->original_name }}</p>

                                {{-- created_at já vem como data (Carbon), então dá para formatar no padrão brasileiro. --}}
                                {{-- Number::fileSize transforma bytes (ex.: 1048576) em texto legível (ex.: "1 MB"). --}}
                                <p class="text-sm text-gray-600">
                                    Enviado em {{ $video->created_at->format('d/m/Y H:i') }}
                                    · {{ \Illuminate\Support\Number::fileSize($video->size) }}
                                </p>

                                {{-- O src aponta para a rota videos.show: é o VideoController@show que entrega o arquivo, --}}
                                {{-- e ele só entrega para o dono. preload="metadata" baixa só o começo do arquivo --}}
                                {{-- (duração e primeira imagem), em vez do vídeo inteiro de cada item da lista. --}}
                                {{-- playsinline faz o iPhone tocar dentro da página, sem abrir em tela cheia. --}}
                                <video
                                    src="{{ route('videos.show', $video) }}"
                                    controls
                                    preload="metadata"
                                    playsinline
                                    class="mt-3 w-full max-w-xl rounded-lg bg-black"
                                >
                                    Seu navegador não consegue reproduzir este vídeo.
                                </video>
                            </li>
                        @empty
                            <li class="py-3 text-sm text-gray-600">Você ainda não tem replays. Envie um vídeo acima!</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
