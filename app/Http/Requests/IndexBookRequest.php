<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Описываем строгие правила для GET-параметров
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // per_page должен быть целым числом, минимум 1, максимум 100
            'per_page'    => ['sometimes', 'integer', 'min:1', 'max:100'],
            
            // category_id должен быть целым числом и обязательно существовать в таблице categories
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            
            // search и author — это просто необязательные строки
            'search'      => ['sometimes', 'string', 'max:255'],
            'author'      => ['sometimes', 'string', 'max:255'],
        ];
    }
}
