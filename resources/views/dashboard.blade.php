<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
        </div>
    </div>
</x-app-layout>
