<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->text('original_text');
            $table->text('translated_text')->nullable();
            $table->string('source_lang', 10)->default('en');
            $table->string('target_lang', 10);
            $table->string('voice')->nullable();
            $table->float('pitch')->nullable();
            $table->float('speed')->nullable();
            $table->string('audio_path')->nullable();
            $table->integer('audio_duration')->nullable();
            $table->bigInteger('size_bytes')->nullable();
            $table->enum('status', ['pending', 'processing', 'done', 'failed'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
