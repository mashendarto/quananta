<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A browsable image library that is not tied to one content record.
 *
 * Until now every upload belonged to a blog post, case study, or team member,
 * so the same logo or office photo had to be uploaded again for each use and
 * there was nowhere to look for an image that already exists. Each row is one
 * file in the `library` collection; content fields keep storing the public URL
 * they picked.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('alt')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};
