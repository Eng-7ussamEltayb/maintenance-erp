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
        Schema::create('engineer_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('engineer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('request_scope', ['customer', 'site', 'general'])->default('general');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->string('title', 160);
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->string('status', 32)->default('pending');
            $table->timestamps();

            $table->index(['engineer_id', 'status']);
            $table->index(['request_scope', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('engineer_requests');
    }
};

