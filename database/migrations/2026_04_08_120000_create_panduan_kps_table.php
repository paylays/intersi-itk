<?php

use App\Enums\StatusPanduanKp;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panduan_kps', function (Blueprint $table) {
            $table->id();
            $table->string('judul')->unique();
            $table->string('file_path')->nullable();
            $table->string('status')->default(StatusPanduanKp::DRAFT->value);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panduan_kps');
    }
};
