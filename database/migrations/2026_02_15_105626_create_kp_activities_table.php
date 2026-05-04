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
        Schema::create('kp_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')->constrained('kp_cases')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('activity_type');
            $table->string('action');
            $table->text('description')->nullable(); 
            $table->json('metadata')->nullable();
            $table->string('status_color')->default('blue');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            $table->index(['kp_case_id', 'created_at']);
            $table->index(['kp_case_id', 'is_read']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kp_activities');
    }
};
