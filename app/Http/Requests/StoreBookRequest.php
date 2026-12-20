<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is limited by the 'staff' middleware
    }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'year'        => 'nullable|integer|min:1000|max:' . date('Y'),
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string|max:2000',
            'cover'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
