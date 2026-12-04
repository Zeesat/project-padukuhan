<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('padukuhan', function (Blueprint $table): void {
            $table->string('nama_padukuhan')->default('Padukuhan Mancokuto')->after('id_padukuhan');
            $table->text('ringkasan')->nullable()->after('nama_padukuhan');
            $table->text('sejarah')->nullable()->after('ringkasan');
            $table->string('alamat_sekretariat')->nullable()->after('sejarah');
            $table->string('jam_layanan')->nullable()->after('alamat_sekretariat');
            $table->string('email_kontak')->nullable()->after('jam_layanan');
            $table->string('telepon_kontak')->nullable()->after('email_kontak');
            $table->json('struktur_pengurus')->nullable()->after('jumlah_warga');
            $table->json('rincian_rt')->nullable()->after('struktur_pengurus');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('notify_login_email')->default(true)->after('avatar');
            $table->boolean('notify_report_email')->default(true)->after('notify_login_email');
            $table->boolean('notify_survey_email')->default(true)->after('notify_report_email');
            $table->boolean('notify_community_email')->default(false)->after('notify_survey_email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'notify_login_email',
                'notify_report_email',
                'notify_survey_email',
                'notify_community_email',
            ]);
        });

        Schema::table('padukuhan', function (Blueprint $table): void {
            $table->dropColumn([
                'nama_padukuhan',
                'ringkasan',
                'sejarah',
                'alamat_sekretariat',
                'jam_layanan',
                'email_kontak',
                'telepon_kontak',
                'struktur_pengurus',
                'rincian_rt',
            ]);
        });
    }
};
