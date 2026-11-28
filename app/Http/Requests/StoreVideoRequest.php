<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVideoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'video' => [
                'required',
                'file',
                'mimetypes:video/mp4,video/webm,video/quicktime',
                'max:204800',
            ],
            'title' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Mensagens de erro em português.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'video.required' => 'Escolha um vídeo para enviar.',
            'video.file' => 'O envio do vídeo falhou. Tente novamente',
            'video.mimetypes' => 'O arquivo precisa ser um vídeo MP4, WebM ou MOV.',
            'video.max' => 'O vídeo pode ter no máximo 200 MB.',
            'title.max' => 'O título pode ter no máximo 255 caracteres.',
        ];
    }
}
