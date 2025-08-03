<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->text('bio')->nullable();
            $table->string('profile_image_url')->nullable();
            $table->unsignedInteger('followers_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('featured_start_date')->nullable();
            $table->string('website_url')->nullable();
            $table->json('social_links')->nullable();
            $table->string('genres')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('username');
            $table->index('is_featured');
        });
    }

    public function down()
    {
        Schema::dropIfExists('artists');
    }
};
