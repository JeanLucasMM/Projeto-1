<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('character_diaries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('character_id')->constrained('characters')->cascadeOnDelete();
            $table->string('title', 160);
            $table->string('kind', 20)->default('personal'); // personal | campaign
            $table->timestamps();
            $table->index(['character_id', 'kind']);
        });

        Schema::create('character_diary_pages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('character_diary_id')->constrained('character_diaries')->cascadeOnDelete();
            $table->string('page_key', 120);
            $table->string('title', 255);
            $table->longText('content')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedBigInteger('revision')->default(0);
            $table->timestamps();
            $table->index(['character_diary_id', 'sort_order']);
        });

        Schema::create('character_campaign_diaries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('character_id')->constrained('characters')->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained('campaigns')->cascadeOnDelete();
            $table->foreignId('character_diary_id')->constrained('character_diaries')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['character_id', 'campaign_id'], 'character_campaign_diaries_unique');
        });

        Schema::create('character_diary_imports', function (Blueprint $table): void {
            $table->id();
            // Intentionally no foreign key: the audit trail survives future legacy-table cleanup.
            $table->unsignedBigInteger('legacy_party_note_id')->unique();
            $table->foreignId('character_diary_id')->nullable()
                ->constrained('character_diaries')->nullOnDelete();
            $table->string('source_sha256', 64);
            $table->unsignedInteger('page_count');
            $table->string('status', 20)->default('imported');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Rollback drops ONLY the newly introduced tables. Existing Party notes stay untouched.
        Schema::dropIfExists('character_diary_imports');
        Schema::dropIfExists('character_campaign_diaries');
        Schema::dropIfExists('character_diary_pages');
        Schema::dropIfExists('character_diaries');
    }
};
