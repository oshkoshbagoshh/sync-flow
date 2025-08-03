<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArtistRequest extends FormRequest
{
    public function rules()
    {
        return [
            'username' => ['required'],
            'bio' => ['nullable'],
            'profile_image_url' => ['nullable'],
            'followers_count' => ['required', 'integer'],
            'is_featured' => ['boolean'],
            'featured_start_date' => ['nullable', 'date'],
            'website_url' => ['nullable'],
            'social_links' => ['nullable'],
            'genres' => ['nullable'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
