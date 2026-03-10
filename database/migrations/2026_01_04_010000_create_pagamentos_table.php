<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pagamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('payment_id')->unique()->nullable(); // external provider id
            $table->string('status')->index(); // ex: pending, approved, failed, cancelled
            $table->decimal('amount', 12, 2)->default(0); // valor pago
            $table->string('currency', 10)->default('BRL');
            $table->string('payment_method')->nullable();
            $table->timestamp('data_pagamento')->nullable(); // date when payment occurred
            $table->timestamp('data_gerado')->nullable(); // date when payment record was generated
            $table->json('external_response')->nullable(); // raw provider response
            $table->string('recurrence_id')->nullable()->comment('Identificador de recorrência (se aplicável)');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pagamentos');
    }
};
