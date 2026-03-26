<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    // 1. Cambia esto a true para que permita usarlo
    public function authorize(): bool
    {
        return true; 
    }

    // 2. Aquí mueves tus reglas de validación
    public function rules(): array
    {
        return [
            'titulo' => 'required|string|min:3|max:255',
            'fecha_vencimiento' => 'required|date|after_or_equal:today',
        ];
    }
}