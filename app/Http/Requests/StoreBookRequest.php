<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // return false;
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
            // Новое правило (rules) exists:categories,id. Нужно только тут, т.к. речь идет про внешний ключ
            'category_id' => 'required|integer|exists:categories,id', // Проверит, что категория с таким id вообще существует в базе
            'title' => 'required|min:3|max:255',
            'author' => 'required|min:3|max:255',
            //'image' => 'nullable|min:3|max:255', // это обычный текст
            // 'image' => 'nullable|url|min:3|max:255', // это url
            'image' => [
                'required',
                File::types(['jpg', 'jpeg', 'png']) // Добавим jpeg на всякий случай
                    ->min('50kb') // Пишем строкой с указанием единиц, так понятнее
                    ->max('5mb')  // Давай расширим до 5МБ, ведь Go с легкостью сожмет тяжелый файл!
            ],
            'description' => 'required|min:3|max:65535'
        ];
    }
}
