<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The case-study detail page separates the hero summary from the story:
     * `description` stays the short SEO/summary text, while `summary` and
     * `body` hold the editorial copy. Both are translatable, so the column
     * stores a locale map like the other content fields.
     */
    public function up(): void
    {
        Schema::table('case_studies', function (Blueprint $table) {
            $table->text('summary')->nullable()->after('description');
            $table->mediumText('body')->nullable()->after('summary');
        });
    }

    public function down(): void
    {
        Schema::table('case_studies', function (Blueprint $table) {
            $table->dropColumn(['summary', 'body']);
        });
    }
};
