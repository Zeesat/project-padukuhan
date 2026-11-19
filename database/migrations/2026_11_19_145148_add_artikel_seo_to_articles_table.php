<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('artikel_seo')->nullable()->unique()->after('title');
        });

        $usedSlugs = [];
        $articles = DB::table('articles')->orderBy('id_article')->get(['id_article', 'title']);

        foreach ($articles as $article) {
            $baseSlug = Str::slug((string) $article->title);
            if ($baseSlug === '') {
                $baseSlug = 'artikel-'.$article->id_article;
            }

            $slug = $baseSlug;
            $suffix = 2;
            while (in_array($slug, $usedSlugs, true)) {
                $slug = $baseSlug.'-'.$suffix;
                $suffix++;
            }
            $usedSlugs[] = $slug;

            DB::table('articles')
                ->where('id_article', $article->id_article)
                ->update(['artikel_seo' => $slug]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropUnique(['artikel_seo']);
            $table->dropColumn('artikel_seo');
        });
    }
};
