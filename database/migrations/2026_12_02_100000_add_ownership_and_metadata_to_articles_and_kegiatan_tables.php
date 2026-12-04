<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table): void {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id_article')
                ->constrained('users')
                ->nullOnDelete();

            $table->index(['date_published', 'id_article'], 'articles_published_id_idx');
        });

        Schema::table('kegiatan', function (Blueprint $table): void {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();

            $table->string('slug')
                ->nullable()
                ->unique()
                ->after('nama_kegiatan');

            $table->boolean('is_budget_public')
                ->default(true)
                ->after('anggaran');

            $table->index(['tanggal_kegiatan', 'jenis_kegiatan'], 'kegiatan_date_category_idx');
        });

        // Backfill slugs for any existing kegiatan records
        DB::table('kegiatan')->select('id', 'nama_kegiatan')->orderBy('id')->chunk(100, function ($rows): void {
            foreach ($rows as $row) {
                $base = Str::slug((string) $row->nama_kegiatan) ?: 'kegiatan-'.$row->id;
                $slug = $base;
                $suffix = 2;
                while (DB::table('kegiatan')->where('slug', $slug)->where('id', '!=', $row->id)->exists()) {
                    $slug = $base.'-'.$suffix;
                    $suffix++;
                }
                DB::table('kegiatan')->where('id', $row->id)->update(['slug' => $slug]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('kegiatan', function (Blueprint $table): void {
            $table->dropIndex('kegiatan_date_category_idx');
            $table->dropUnique(['slug']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['slug', 'is_budget_public']);
        });

        Schema::table('articles', function (Blueprint $table): void {
            $table->dropIndex('articles_published_id_idx');
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
