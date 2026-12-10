<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pages need a visible summary above the body.
 *
 * The approved legal and generic templates put a one or two sentence ringkasan
 * between the title and the first section. Meta description is an SEO field
 * with a different job and a different length, so the summary gets its own
 * translatable column, the same way blog posts already have one.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->text('excerpt')->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('excerpt');
        });
    }
};
