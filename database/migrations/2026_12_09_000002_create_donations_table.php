<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->nullable()->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('campaign_id')->nullable()
                  ->constrained('donation_campaigns')->nullOnDelete();
            $table->string('donor_name', 100);
            $table->boolean('is_anonymous')->default(false);
            $table->unsignedBigInteger('amount');
            $table->string('message', 200)->nullable();
            $table->string('txn_ref', 50)->unique();                   // vnp_TxnRef
            $table->string('vnpay_transaction_no', 50)->nullable();
            $table->string('vnpay_response_code', 10)->nullable();
            $table->string('bank_code', 20)->nullable();
            // dang_cho | thanh_cong | that_bai | het_han | loi_doi_soat
            $table->string('status', 20)->default('dang_cho');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};