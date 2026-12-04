<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surveys', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('purpose')->nullable();
            $table->string('organizer')->default('Pengurus Padukuhan Mancokuto');
            $table->string('status', 32)->default('draft');
            $table->string('eligibility_rule', 64)->default('verified_resident');
            $table->boolean('allow_multiple_responses')->default(false);
            $table->string('result_visibility', 32)->default('aggregate_public');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'starts_at', 'ends_at'], 'surveys_status_window_idx');
        });

        Schema::create('survey_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('survey_id')->constrained('surveys')->cascadeOnDelete();
            $table->text('question_text');
            $table->string('type', 32);
            $table->boolean('is_required')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->json('config')->nullable();
            $table->timestamps();

            $table->index(['survey_id', 'display_order']);
        });

        Schema::create('survey_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('survey_question_id')->constrained('survey_questions')->cascadeOnDelete();
            $table->string('option_text');
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();

            $table->index(['survey_question_id', 'display_order']);
        });

        Schema::create('survey_responses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('survey_id')->constrained('surveys')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('single_response_key')->nullable()->unique();
            $table->timestamp('submitted_at');
            $table->json('version_metadata')->nullable();
            $table->timestamps();

            $table->index(['survey_id', 'user_id']);
        });

        Schema::create('survey_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('survey_response_id')->constrained('survey_responses')->cascadeOnDelete();
            $table->foreignId('survey_question_id')->constrained('survey_questions')->cascadeOnDelete();
            $table->json('answer_payload');
            $table->timestamps();

            $table->index(['survey_question_id', 'survey_response_id']);
        });

        Schema::create('survey_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('survey_id')->constrained('surveys')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 64);
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['survey_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_audit_logs');
        Schema::dropIfExists('survey_answers');
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('survey_options');
        Schema::dropIfExists('survey_questions');
        Schema::dropIfExists('surveys');
    }
};
