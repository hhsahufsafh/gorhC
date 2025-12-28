<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductValidation extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'isexist' => 'string',

            'imageURL' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'price' => 'required|string|min:0',
        ];


    }
    public function messages()
    {
        return [
            'title.required' => 'عنوان محصول الزامی است.',
            'title.string' => 'عنوان باید رشته باشد.',
            'price.required' => 'قیمت محصول الزامی است.',
            'price.integer' => 'قیمت باید عدد صحیح باشد.',
            'price.min' => 'قیمت نمی‌تواند منفی باشد.',
        ];
    }
}



