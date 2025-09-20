<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;  // ← import DB façade

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g. HRD, Direktur
            $table->timestamps();
        });

        // seeding awal
        DB::table('roles')->insert([
            ['name' => 'HRD',       'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Direktur',  'created_at' => now(), 'updated_at' => now()],
        ]);
    }
};
