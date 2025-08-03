<?php

namespace Database\Factories;

use App\Models\Artist;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class ArtistFactory extends Factory
{
    protected $model = Artist::class;

    public function definition()
    {
        return [
            'username' => $this->faker->userName(),
            'bio' => $this->faker->word(),
            'profile_image_url' => $this->faker->imageUrl(),
            'followers_count' => $this->faker->randomNumber(),
            'is_featured' => $this->faker->boolean(),
            'featured_start_date' => Carbon::now(),
            'website_url' => $this->faker->url(),
            'social_links' => $this->faker->words(),
            'genres' => $this->faker->word(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
