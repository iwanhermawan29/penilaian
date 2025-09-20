<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('performance_ratings', function (Blueprint $table) {
            $table->boolean('approve_direktur')
                ->default(false)
                ->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('performance_ratings', function (Blueprint $table) {
            $table->dropColumn('approve_direktur');
        });
    }
};
