<?php

use App\Support\Translations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Widen title columns to text to accommodate JSON translation maps
        Schema::table('pages', function (Blueprint $table) {
            $table->text('title')->change();
        });

        Schema::table('services', function (Blueprint $table) {
            $table->text('title')->change();
        });

        Schema::table('case_studies', function (Blueprint $table) {
            $table->text('title')->change();
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->text('title')->change();
        });

        // 2. Wrap existing legacy values into JSON translations maps
        foreach (DB::table('pages')->get() as $row) {
            DB::table('pages')->where('id', $row->id)->update([
                'title' => Translations::wrap($row->title),
                'meta_title' => Translations::wrap($row->meta_title),
                'meta_description' => Translations::wrap($row->meta_description),
                'content_blocks' => Translations::wrap($row->content_blocks),
            ]);
        }

        foreach (DB::table('services')->get() as $row) {
            DB::table('services')->where('id', $row->id)->update([
                'title' => Translations::wrap($row->title),
                'short_description' => Translations::wrap($row->short_description),
                'full_content' => Translations::wrap($row->full_content),
                'meta_title' => Translations::wrap($row->meta_title),
                'meta_description' => Translations::wrap($row->meta_description),
            ]);
        }

        foreach (DB::table('team_members')->get() as $row) {
            DB::table('team_members')->where('id', $row->id)->update([
                'role' => Translations::wrap($row->role),
                'bio' => Translations::wrap($row->bio),
            ]);
        }

        foreach (DB::table('case_studies')->get() as $row) {
            DB::table('case_studies')->where('id', $row->id)->update([
                'title' => Translations::wrap($row->title),
                'description' => Translations::wrap($row->description),
                'results' => Translations::wrap($row->results),
                'meta_title' => Translations::wrap($row->meta_title),
                'meta_description' => Translations::wrap($row->meta_description),
            ]);
        }

        foreach (DB::table('blog_posts')->get() as $row) {
            DB::table('blog_posts')->where('id', $row->id)->update([
                'title' => Translations::wrap($row->title),
                'excerpt' => Translations::wrap($row->excerpt),
                'content' => Translations::wrap($row->content),
                'meta_title' => Translations::wrap($row->meta_title),
                'meta_description' => Translations::wrap($row->meta_description),
            ]);
        }
    }

    public function down(): void
    {
        // Reverting not required for translatable upgrade migration
    }
};
