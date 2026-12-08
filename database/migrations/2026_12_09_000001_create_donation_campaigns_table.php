<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->nullable()->unique();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedBigInteger('target_amount')->nullable();   // null = không giới hạn
            $table->unsignedBigInteger('raised_amount')->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('status', 20)->default('dang_chay');        // dang_chay | da_dong
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_campaigns');
    }
};