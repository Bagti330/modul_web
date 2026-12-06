<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

public function rules(): array
{
    $mediaId = $this->route('media');

    return [
        'title' => 'sometimes|required|string|max:255|unique:media,title,' . $mediaId,
        'genre' => 'sometimes|required|string|max:255',
        'rating' => 'sometimes|required|numeric|between:0,10',
        'aura' => 'sometimes|required|string|max:255',
        'episodes' => 'sometimes|required|integer|min:1',
        'synopsis' => 'sometimes|required|string',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
    ];
}
}
