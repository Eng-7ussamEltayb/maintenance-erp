<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('storage_quotas', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('default')->unique();
            $table->unsignedBigInteger('total_bytes')->default(50 * 1024 * 1024 * 1024);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('storage_quotas')->insert([
            'name' => 'default',
            'total_bytes' => 50 * 1024 * 1024 * 1024,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('storage_quotas');
    }
};
