<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rating_competency', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_rating_id')
                ->constrained('performance_ratings')
                ->onDelete('cascade');
            $table->foreignId('competency_id')
                ->constrained('competencies')
                ->onDelete('cascade');
            $table->integer('score');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_competency');
    }
};
