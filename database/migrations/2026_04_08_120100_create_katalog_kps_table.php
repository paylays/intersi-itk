<?php

use App\Enums\StatusKatalogKp;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('katalog_kps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kp_case_id')->constrained('kp_cases')->cascadeOnDelete();
            $table->string('status')->default(StatusKatalogKp::PUBLISHED->value);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique('kp_case_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalog_kps');
    }
};
