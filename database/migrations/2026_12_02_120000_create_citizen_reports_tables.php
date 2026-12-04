<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizen_reports', function (Blueprint $table): void {
            $table->id();
            $table->string('reference_number', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 120);
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->string('status', 32)->default('diterima');
            $table->string('priority', 24)->default('sedang');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'citizen_reports_user_created_idx');
            $table->index(['status', 'category', 'created_at'], 'citizen_reports_queue_idx');
        });

        Schema::create('report_attachments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('citizen_report_id')->constrained('citizen_reports')->cascadeOnDelete();
            $table->string('storage_disk', 32)->default('local');
            $table->string('storage_path');
            $table->string('original_filename');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('citizen_report_id');
        });

        Schema::create('report_updates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('citizen_report_id')->constrained('citizen_reports')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32);
            $table->text('resident_message')->nullable();
            $table->text('internal_note')->nullable();
            $table->timestamps();

            $table->index(['citizen_report_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_updates');
        Schema::dropIfExists('report_attachments');
        Schema::dropIfExists('citizen_reports');
    }
};
