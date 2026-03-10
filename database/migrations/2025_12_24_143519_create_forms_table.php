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
        Schema::create('forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Dados Básicos
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('pendente');
            $table->string('share_token', 25)->unique();

            // O "Cérebro" do formulário (JSON)
            // Aqui salvamos: ordem, tipo, label, opções, placeholder, cores, obrigatoriedade, etc.
            $table->json('questions')->nullable();

            // Configurações de Notificação (Colunas separadas)
            $table->boolean('notify_email')->default(false);
            $table->boolean('notify_each_response')->default(false);
            $table->boolean('notify_daily')->default(false);
            $table->boolean('notify_weekly')->default(false);

            // Limites e Regras
            $table->integer('max_responses')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->text('closed_message')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forms');
    }
};
