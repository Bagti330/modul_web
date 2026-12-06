<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

   public function rules(): array
{
    return [
        'title' => 'required|string|max:255|unique:media,title',
        'genre' => 'required|string|max:255',
        'rating' => 'required|numeric|between:0,10',
        'aura' => 'required|string|max:255',
        'episodes' => 'required|integer|min:1',
        'synopsis' => 'required|string',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
    ];
}
}
