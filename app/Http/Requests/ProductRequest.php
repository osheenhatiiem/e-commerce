<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    {
        return [
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'category_id' => ['required','exists:categories,id'],
            'stock' => ['nullable','integer','min:0'],
        ];
    }
}
