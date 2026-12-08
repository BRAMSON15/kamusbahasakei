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
        Schema::create('katas', function (Blueprint $table) {
            $table->id();
            $table->string('kata');
            $table->string('slug')->unique();
            $table->string('pelafalan')->nullable();
            $table->text('arti');
            $table->text('contoh')->nullable();
            $table->text('sinonim')->nullable();
            $table->text('antonim')->nullable();
            $table->text('etimologi')->nullable();
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->integer('views')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'views']);
            $table->index('slug');
            $table->index('kategori_id');
            $table->fullText(['kata', 'arti', 'sinonim']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('katas');
    }
};