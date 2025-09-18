<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShortUrlRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'original_url' => 'required|url|max:2000',
            'title' => 'nullable|string|max:255',
            'expires_at' => 'nullable|date',
        ];
    }
}
